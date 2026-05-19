<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    public function switch($locale)
    {
        $allowedLocales = ['en', 'ru'];
        
        if (in_array($locale, $allowedLocales)) {
            Session::put('locale', $locale);
            App::setLocale($locale);
        }
        
        // Добавь для проверки
        \Log::info('Language switched to: ' . $locale);
        \Log::info('Current session locale: ' . Session::get('locale'));
        
        return redirect()->back();
    }
}