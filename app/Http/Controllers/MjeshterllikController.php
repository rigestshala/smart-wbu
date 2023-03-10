<?php

namespace App\Http\Controllers;

class MjeshterllikController extends Controller
{
    function __call($name, $args)
    {
        return include( app_path( "Http\Controllers\\{$name}.php") );
    }
}