<?php

namespace App\Helpers\Nav;

use RuntimeException;
use SimpleXMLElement;

trait NavBase
{
    //

    public function loadXml(string $xmlStr): SimpleXMLElement
    {
        libxml_use_internal_errors(true);
        $xml = simplexml_load_string($xmlStr);
        if ($xml === false) {
            $errs = array_map(fn ($e) => trim($e->message), libxml_get_errors());
            throw new RuntimeException('Failed to parse XML: '.implode(' | ', $errs));
        }

        return $xml;
    }

    private function httpPostXml(string $url, string $xml): array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $xml,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/xml',
                'Accept: application/xml',
            ],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER => true,
            CURLOPT_TIMEOUT => 60,
        ]);
        $resp = curl_exec($ch);
        if ($resp === false) {
            throw new RuntimeException('cURL error: '.curl_error($ch));
        }
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        curl_close($ch);

        $headers = substr($resp, 0, $headerSize);
        $body = substr($resp, $headerSize);

        return [$status, $headers, $body];
    }

    private function buildHeader(string $requestId, string $ts): string
    {
        return <<<XML
  <common:header>
    <common:requestId>{$requestId}</common:requestId>
    <common:timestamp>{$ts}</common:timestamp>
    <common:requestVersion>3.0</common:requestVersion>
    <common:headerVersion>1.0</common:headerVersion>
  </common:header>
XML;
    }

    private function buildSoftware(): string
    {
        $softwareId = config('nav.software_id');
        $softwareName = config('nav.software_name');
        $softwareOperation = config('nav.software_operation');
        $softwareMainVersion = config('nav.software_main_version');
        $softwareDevName = config('nav.software_dev_name');
        $softwareDevContact = config('nav.software_dev_contact');
        $softwareDevCountryCode = config('nav.software_dev_country');
        $softwareDevTaxNumber = config('nav.software_dev_tax');

        return <<<XML
<software>
    <softwareId>{$softwareId}</softwareId>
    <softwareName>{$softwareName}</softwareName>
    <softwareOperation>{$softwareOperation}</softwareOperation>
    <softwareMainVersion>{$softwareMainVersion}</softwareMainVersion>
    <softwareDevName>{$softwareDevName}</softwareDevName>
    <softwareDevContact>{$softwareDevContact}</softwareDevContact>
    <softwareDevCountryCode>{$softwareDevCountryCode}</softwareDevCountryCode>
    <softwareDevTaxNumber>{$softwareDevTaxNumber}</softwareDevTaxNumber>
</software>
XML;
    }
}
