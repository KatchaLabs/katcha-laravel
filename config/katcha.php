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


    /**
     * Default returned value from verify function 
     * when there is an Network or any other unexpected issue.
     */
    'verify_exception_value'               => env('KATCHA_VERIFY_EXCEPTION_VALUE', false),

];
