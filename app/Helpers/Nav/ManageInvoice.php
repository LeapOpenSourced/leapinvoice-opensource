<?php

namespace App\Helpers\Nav;

use RuntimeException;

trait ManageInvoice
{
    use NavBase;

    protected function manageInvoice(
        string $baseUrl,
        string $login,
        string $password,
        string $taxNumber,
        string $signatureKey,
        string $exchangeTokenDecoded,
        string $invoiceDataBase64,
        string $operation
    ): array {
        $requestId = 'RID'.(string) round(microtime(true) * 1000);
        $ts = gmdate('Y-m-d\TH:i:s\Z');
        $tsMasked = substr(preg_replace('/\D/', '', $ts), 0, 14);

        $passwordHash = strtoupper(hash('sha512', $password));
        // CREATE MODIFY OR STORNO
        $invoiceOperation = $operation;
        $index = 1;
        // requestSignature for manageInvoice:
        // partialAuth = requestId + tsMasked + signatureKey
        // indexHash = SHA3-512(invoiceOperation + invoiceDataBase64) uppercase
        // requestSignature = SHA3-512(partialAuth + indexHash) uppercase
        $partialAuth = $requestId.$tsMasked.$signatureKey;
        $invoiceDataBase64 = trim(preg_replace('/\s+/', '', $invoiceDataBase64));
        $indexHash = strtoupper(hash('sha3-512', $invoiceOperation.$invoiceDataBase64));
        $reqSig = strtoupper(hash('sha3-512', $partialAuth.$indexHash));
        $xml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<ManageInvoiceRequest xmlns:common="http://schemas.nav.gov.hu/NTCA/1.0/common"
    xmlns="http://schemas.nav.gov.hu/OSA/3.0/api">
    {HEADER}
    <common:user>
        <common:login>{$login}</common:login>
        <common:passwordHash cryptoType="SHA-512">{$passwordHash}</common:passwordHash>
        <common:taxNumber>{$taxNumber}</common:taxNumber>
        <common:requestSignature cryptoType="SHA3-512">{$reqSig}</common:requestSignature>
    </common:user>
    {SOFTWARE}
    <exchangeToken>{$exchangeTokenDecoded}</exchangeToken>
    <invoiceOperations>
        <compressedContent>false</compressedContent>
        <invoiceOperation>
            <index>{$index}</index>
            <invoiceOperation>{$invoiceOperation}</invoiceOperation>
            <invoiceData>{$invoiceDataBase64}</invoiceData>
        </invoiceOperation>
    </invoiceOperations>
</ManageInvoiceRequest>
XML;

        $xml = str_replace(
            ['{HEADER}', '{SOFTWARE}'],
            [$this->buildHeader($requestId, $ts), $this->buildSoftware()],
            $xml
        );

        [$status, $_headers, $body] = $this->httpPostXml($baseUrl.'/manageInvoice', $xml);
        if ($status !== 200) {
            throw new RuntimeException("manageInvoice HTTP $status\n$body");
        }

        $sx = $this->loadXml($body);

        $funcCode = (string) ($sx->xpath('//*[local-name()="funcCode"]')[0] ?? '');
        if ($funcCode !== 'OK') {
            $err = (string) ($sx->xpath('//*[local-name()="errorCode"]')[0] ?? '');
            $msg = (string) ($sx->xpath('//*[local-name()="message"]')[0] ?? '');
            throw new RuntimeException("manageInvoice failed: $err $msg\n$body");
        }

        $txId = (string) ($sx->xpath('//*[local-name()="transactionId"]')[0] ?? '');
        if (! $txId) {
            throw new RuntimeException("manageInvoice OK but no transactionId returned.\n$body");
        }

        return [
            'requestId' => $requestId,
            'timestamp' => $ts,
            'timestampMasked' => $tsMasked,
            'partialAuth' => $partialAuth,
            'indexHash' => $indexHash,
            'requestSignature' => $reqSig,
            'transactionId' => $txId,
            'rawResponse' => $body,
        ];
    }
}
