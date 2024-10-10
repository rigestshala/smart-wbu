<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Image Driver
    |--------------------------------------------------------------------------
    |
    | Intervention Image supports "GD Library" and "Imagick" to process images
    | internally. You may choose one of them according to your PHP
    | configuration. By default PHP's "GD Library" implementation is used.
    |
    | Supported: "gd", "imagick"
    |
    */

    'driver' => 'gd',
    'dimensions' => [
        'orig' => ['height' => null, 'width' => null, 'type' => 'jpg'],
        'big' => ['height' => '640', 'width' => '800', 'type' => 'jpg'],
        'detail' => ['height' => '320', 'width' => '400', 'type' => 'jpg'],
        'mid' => ['height' => '240', 'width' => '300', 'type' => 'jpg'],
        'thumb' => ['height' => '100', 'width' => '125', 'type' => 'jpg'],
    ],
];
