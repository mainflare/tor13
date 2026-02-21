<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;

class LocaleFromUrl
{
    public function handle($request, Closure $next)
    {
        $locales = array_keys(Config::get('localization.supported_locales'));
        $locale = $request->route('locale');
        if (!in_array($locale, $locales)) {
            $locale = Config::get('localization.default_locale');
        }
        App::setLocale($locale);

        // Remove locale from route parameters so it's not passed to controller
        $request->route()->forgetParameter('locale');

        return $next($request);
    }
}
