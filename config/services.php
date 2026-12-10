<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | URLs y llaves de APIs externas. Nunca hardcodear secretos en el código.
    |
    */

    'colombia' => [
        'url' => env('API_COLOMBIA_URL', 'https://api-colombia.com/api/v1'),
    ],

    'trm' => [
        'url' => env('API_TRM_URL', 'https://www.datos.gov.co/resource/32sa-8pi3.json'),
    ],

    'google_maps' => [
        'key' => env('GOOGLE_MAPS_API_KEY'),
        'geocoding_url' => env('GOOGLE_MAPS_GEOCODING_URL', 'https://maps.googleapis.com/maps/api/geocode/json'),
    ],

];
