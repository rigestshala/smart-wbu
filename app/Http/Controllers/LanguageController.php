<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    public function switchLocale($locale)
    {
        // if (in_array($locale, ['en', 'sq'])) {
        //     // Update the language preference in the session
        //     Session::put('lang', $locale);
            
        //     // Update the application's locale
        //     app()->setLocale($locale);
        // }
        
        return redirect()->back()->with('status', ['type' => 'success', 'title' => 'Successfully changed!']);
    }
}
