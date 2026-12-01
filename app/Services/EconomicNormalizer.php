<?php

namespace App\Services;

/**
 * Converts e-conomic API response arrays into stdClass objects that match
 * the field names expected by the existing Perfex-based views.
 */
class EconomicNormalizer
{
    /**
     * Normalize an e-conomic customer into a Perfex-compatible object.
     *
     * Perfex field → e-conomic field:
     *   userid          ← customerNumber
     *   company         ← name
     *   vat             ← corporateIdentificationNumber
     *   address         ← address
     *   city            ← city
     *   zip             ← zip
     *   country_code    ← country (string name)
     *   country_name    ← country
     *   currency        ← currency (ISO code like 'DKK')
     *   currency_symbol ← currency (ISO code, no symbol available)
     *   default_currency← currency (ISO code)
     *   email           ← email
     */
    public static function customer(array $data): object
    {
        $obj = new \stdClass;

        $obj->userid = $data['customerNumber'];
        $obj->company = $data['name'];
        $obj->vat = $data['corporateIdentificationNumber'] ?? '';
        $obj->address = $data['address'] ?? '';
        $obj->city = $data['city'] ?? '';
        $obj->zip = $data['zip'] ?? '';
        $obj->country = $data['country'] ?? '';
        $obj->country_code = $data['country'] ?? '';
        $obj->country_name = $data['country'] ?? '';
        $obj->currency = $data['currency'] ?? 'DKK';
        $obj->currency_symbol = $data['currency'] ?? 'DKK';
        $obj->default_currency = $data['currency'] ?? 'DKK';
        $obj->email = $data['email'] ?? '';
        $obj->telephone = $data['telephoneAndFaxNumber'] ?? '';
        $obj->website = $data['website'] ?? '';
        $obj->ean = $data['ean'] ?? '';

        // Keep e-conomic-specific fields for write operations
        $obj->customer_group_number = $data['customerGroup']['customerGroupNumber'] ?? null;
        $obj->payment_terms_number = $data['paymentTerms']['paymentTermsNumber'] ?? null;
        $obj->vat_zone_number = $data['vatZone']['vatZoneNumber'] ?? null;

        return $obj;
    }

    /**
     * Normalize an e-conomic payment term into a Perfex payment-mode-compatible object.
     *
     * Perfex field → e-conomic field:
     *   id          ← paymentTermsNumber
     *   name        ← name
     *   description ← paymentTermsType
     */
    public static function paymentTerm(array $data): object
    {
        $obj = new \stdClass;
        $obj->id = $data['paymentTermsNumber'];
        $obj->name = $data['name'] ?? 'Payment Term '.$data['paymentTermsNumber'];
        $obj->description = $data['paymentTermsType'] ?? '';

        return $obj;
    }

    /**
     * Build a currency object for use in invoice create JS / selects.
     * Uses ISO code as both id and name since e-conomic has no symbol.
     */
    public static function currency(string $isoCode): object
    {
        $obj = new \stdClass;
        $obj->id = $isoCode;
        $obj->name = $isoCode;
        $obj->symbol = $isoCode;

        return $obj;
    }
}
