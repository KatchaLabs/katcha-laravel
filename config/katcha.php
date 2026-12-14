<?php

return [
    /**
     * The site key
     * get site key @  the Katcha service operator.
     */
    'site_key'                 => env('KATCHA_SITE_KEY', ''),

    /**
     * The secret key
     * get secret key @ the Katcha service operator.
     */
    'secret_key'               => env('KATCHA_SECRET_KEY', ''),


    'verify_url'               => env('KATCHA_VERIFY_URL', ''),

];
