<?php

declare(strict_types=1);

return [

    /*
    | Version of the terms of use, privacy policy and cookie policy. Change it whenever the
    | text of any of them changes: new accounts store the version they accepted.
    */
    'version' => '2026-12-07',

    /*
    | Whether a lawyer reviewed the documents for the operator below. Until then the web
    | app shows them with a draft notice.
    */
    'reviewed' => (bool) env('LEGAL_DOCUMENTS_REVIEWED', false),

    /*
    | Who runs this installation. The documents name the operator from these values, so
    | they are never hard-coded in the web app. Empty values are shown as "not configured".
    */
    'operator' => [
        'name' => env('LEGAL_OPERATOR_NAME'),
        'address' => env('LEGAL_OPERATOR_ADDRESS'),
        'country' => env('LEGAL_OPERATOR_COUNTRY'),
        'registration' => env('LEGAL_OPERATOR_REGISTRATION'),
        'contact_email' => env('LEGAL_CONTACT_EMAIL'),
        'privacy_email' => env('LEGAL_PRIVACY_EMAIL'),
        'data_protection_officer' => env('LEGAL_DPO'),
        'eu_representative' => env('LEGAL_EU_REPRESENTATIVE'),
        'uk_representative' => env('LEGAL_UK_REPRESENTATIVE'),
        'korea_domestic_agent' => env('LEGAL_KOREA_DOMESTIC_AGENT'),
        'china_representative' => env('LEGAL_CHINA_REPRESENTATIVE'),
        'governing_law' => env('LEGAL_GOVERNING_LAW'),
    ],

    /*
    | Minimum age to create an account.
    */
    'minimum_age' => 18,

];
