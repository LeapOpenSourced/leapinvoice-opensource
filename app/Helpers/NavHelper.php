<?php

namespace App\Helpers;

use RuntimeException;

trait NavHelper
{
    //

    protected function nav_timestamp_utc(): string
    {
        // NAV accepts UTC timestamps; milliseconds are optional
        return gmdate('Y-m-d\TH:i:s\Z');
    }

    protected function nav_timestamp_masked(string $timestampUtc): string
    {
        // Convert e.g. 2026-02-02T16:42:53Z -> 20260202164253
        // Remove all non-digits and take first 14 digits.
        $digits = preg_replace('/\D+/', '', $timestampUtc);

        return substr($digits, 0, 14);
    }

    protected function sha512_upper_hex(string $text): string
    {
        return strtoupper(hash('sha512', $text));
    }

    protected function sha3_512_upper_hex(string $text): string
    {
        return strtoupper(hash('sha3-512', $text));
    }

    protected function build_token_exchange_xml(array $data): string
    {
        // Minimal XML, but includes software block
        $xml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<TokenExchangeRequest xmlns:common="http://schemas.nav.gov.hu/NTCA/1.0/common"
    xmlns="http://schemas.nav.gov.hu/OSA/3.0/api">
    <common:header>
        <common:requestId>{$data['requestId']}</common:requestId>
        <common:timestamp>{$data['timestamp']}</common:timestamp>
        <common:requestVersion>3.0</common:requestVersion>
        <common:headerVersion>1.0</common:headerVersion>
    </common:header>

    <common:user>
        <common:login>{$data['login']}</common:login>
        <common:passwordHash cryptoType="SHA-512">{$data['passwordHash']}</common:passwordHash>
        <common:taxNumber>{$data['taxNumber']}</common:taxNumber>
        <common:requestSignature cryptoType="SHA3-512">{$data['requestSignature']}</common:requestSignature>
    </common:user>

    <software>
        <softwareId>{$data['software']['softwareId']}</softwareId>
        <softwareName>{$data['software']['softwareName']}</softwareName>
        <softwareOperation>{$data['software']['softwareOperation']}</softwareOperation>
        <softwareMainVersion>{$data['software']['softwareMainVersion']}</softwareMainVersion>
        <softwareDevName>{$data['software']['softwareDevName']}</softwareDevName>
        <softwareDevContact>{$data['software']['softwareDevContact']}</softwareDevContact>
        <softwareDevCountryCode>{$data['software']['softwareDevCountryCode']}</softwareDevCountryCode>
        <softwareDevTaxNumber>{$data['software']['softwareDevTaxNumber']}</softwareDevTaxNumber>
    </software>
</TokenExchangeRequest>
XML;

        return $xml;
    }

    public function http_post_xml(string $url, string $xml): array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $xml,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/xml; charset=UTF-8',
                'Accept: application/xml',
            ],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 60,
        ]);

        $responseBody = curl_exec($ch);
        $curlErr = curl_error($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($responseBody === false) {
            throw new RuntimeException("cURL error: {$curlErr}");
        }

        return ['status' => $status, 'body' => $responseBody];
    }

    protected function xml_to_array(string $xml): array
    {
        // Remove xmlns declarations
        $xml = preg_replace('#\sxmlns(:\w+)?="[^"]+"#', '', $xml);

        // Remove namespace prefixes from tags
        $xml = preg_replace('#(<\ /?)[a-zA-Z0-9_]+:#', '$1', $xml);
        libxml_use_internal_errors(true);
        $sx = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);
        if ($sx === false) {
            return ['_raw' => $xml];
        }

        return json_decode(json_encode($sx), true);
    }

    public function decode_exchange_token(string $encodedBase64, string $exchangeKey): string
    {
        $ciphertext = base64_decode($encodedBase64, true);
        if ($ciphertext === false) {
            throw new RuntimeException('Invalid base64 token');
        }

        $plain = openssl_decrypt(
            $ciphertext,
            'aes-128-ecb',
            $exchangeKey,
            OPENSSL_RAW_DATA
        );

        if ($plain === false) {
            throw new RuntimeException('OpenSSL decrypt failed');
        }

        return $plain;
    }
}
