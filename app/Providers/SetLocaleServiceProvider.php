<?php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cookie;

class SetLocaleServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        $locales = array_keys(Config::get('localization.supported_locales'));
        $locale = request()->get('locale')
            ?? Session::get(Config::get('localization.locale_session_key'))
            ?? Cookie::get(Config::get('localization.locale_cookie_key'))
            ?? Config::get('localization.default_locale');

        if (!in_array($locale, $locales)) {
            $locale = Config::get('localization.default_locale');
        }

        App::setLocale($locale);
        Session::put(Config::get('localization.locale_session_key'), $locale);
        Cookie::queue(Config::get('localization.locale_cookie_key'), $locale, 60 * 24 * 30); // 30 days
    }
}
