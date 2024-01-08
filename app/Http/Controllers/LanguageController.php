<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class LanguageController extends Controller
{
    public function changeLanguage($language)
    {
        // Validate if the selected language is supported
        $supportedLanguages = ['en', 'sq'];
        
        if (in_array($language, $supportedLanguages) && Auth::check()) {
            // Update the language preference for the authenticated user
            Auth::user()->update(['language' => $language]);
        }

        // Redirect back to the previous URL
        return redirect()->back()->with('status', ['type' => 'success', 'title' => 'Successfully changed!']);
    }
}
