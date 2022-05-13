<?php

namespace App\Custom\Blade;

class SvgDirective
{
    public static function add(): void
    {
        \Blade::directive('svg', function ($arguments) {
            // Funky madness to accept multiple arguments into the directive
            list($path, $class) = array_pad(explode(',', trim($arguments, "() ")), 2, '');
            $path = trim($path, "' ");
            $class = trim($class, "' ");

            $svg = new \DOMDocument();
            $svg->load(resource_path($path . '.svg'));
            $svg->documentElement->setAttribute("class", $class);
            return $svg->saveXML($svg->documentElement);
        });
    }
}
