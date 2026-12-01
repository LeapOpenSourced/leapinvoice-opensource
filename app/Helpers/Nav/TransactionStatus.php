<?php

namespace App\Helpers\Nav;

use RuntimeException;

trait TransactionStatus
{
    use NavBase;

    //
    protected function queryTransactionStatus(
        string $baseUrl,
        string $login,
        string $password,
        string $taxNumber,
        string $signatureKey,
        string $transactionId
    ): array {
        $requestId = 'RID'.(string) round(microtime(true) * 1000);
        $ts = gmdate('Y-m-d\TH:i:s\Z');
        $tsMasked = substr(preg_replace('/\D/', '', $ts), 0, 14);

        $passwordHash = strtoupper(hash('sha512', $password));

        // Non-manageInvoice: requestSignature = SHA3-512(requestId + tsMasked + signatureKey)
        $reqSig = strtoupper(hash('sha3-512', $requestId.$tsMasked.$signatureKey));

        $xml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<QueryTransactionStatusRequest xmlns:common="http://schemas.nav.gov.hu/NTCA/1.0/common"
    xmlns="http://schemas.nav.gov.hu/OSA/3.0/api">
    {HEADER}
    <common:user>
        <common:login>{$login}</common:login>
        <common:passwordHash cryptoType="SHA-512">{$passwordHash}</common:passwordHash>
        <common:taxNumber>{$taxNumber}</common:taxNumber>
        <common:requestSignature cryptoType="SHA3-512">{$reqSig}</common:requestSignature>
    </common:user>
    {SOFTWARE}
    <transactionId>{$transactionId}</transactionId>
    <returnOriginalRequest>false</returnOriginalRequest>
</QueryTransactionStatusRequest>
XML;

        $xml = str_replace(
            ['{HEADER}', '{SOFTWARE}'],
            [$this->buildHeader($requestId, $ts), $this->buildSoftware()],
            $xml
        );

        [$status, $_headers, $body] = $this->httpPostXml($baseUrl.'/queryTransactionStatus', $xml);
        if ($status !== 200) {
            throw new RuntimeException("queryTransactionStatus HTTP $status\n$body");
        }

        $sx = $this->loadXml($body);
        $funcCode = (string) ($sx->xpath('//*[local-name()="funcCode"]')[0] ?? '');
        if ($funcCode !== 'OK') {
            $err = (string) ($sx->xpath('//*[local-name()="errorCode"]')[0] ?? '');
            $msg = (string) ($sx->xpath('//*[local-name()="message"]')[0] ?? '');
            throw new RuntimeException("queryTransactionStatus failed: $err $msg\n$body");
        }

        // Gather any statuses found
        $statuses = [];
        foreach ($sx->xpath('//*[local-name()="processingResult"]//*[local-name()="invoiceStatus"]') as $st) {
            $statuses[] = (string) $st;
        }

        return [
            'statuses' => $statuses,
            'rawResponse' => $body,
        ];
    }
}
