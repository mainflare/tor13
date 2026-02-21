<?php

namespace App\Helpers;

use App\Models\Config;

class LocaleHelper
{
    /**
     * Get supported locales from database or config fallback
     */
    public static function getSupportedLocales()
    {
        try {
            return \App\Models\Config::getSupportedLocales();
        } catch (\Exception $e) {
            return config('localization.supported_locales', []);
        }
    }

    /**
     * Generate a localized URL by switching the locale while maintaining the current path
     */
    public static function getLocalizedUrl($locale, $path = null)
    {
        $currentPath = $path ?? request()->getPathInfo();

        // Remove current locale from path if it exists
        $segments = explode('/', trim($currentPath, '/'));
        $supportedLocales = array_keys(static::getSupportedLocales());

        if (count($segments) > 0 && in_array($segments[0], $supportedLocales)) {
            array_shift($segments);
        }

        // Build new path with new locale
        $defaultLocale = config('localization.default_locale', 'en');

        if ($locale === $defaultLocale) {
            $newPath = '/';
        } else {
            $newPath = '/' . $locale;
            if (!empty($segments)) {
                $newPath .= '/';
            }
        }

        if (!empty($segments)) {
            $newPath .= implode('/', $segments);
        }

        // Fix double slash if segments empty and locale is default
        if ($newPath === '//') $newPath = '/';

        return url($newPath);
    }

    /**
     * Get the current locale flag
     */
    public static function getCurrentFlag()
    {
        $locales = static::getSupportedLocales();
        return $locales[app()->getLocale()]['flag'] ?? '🌐';
    }

    /**
     * Get the current locale name
     */
    public static function getCurrentLocaleName()
    {
        $locales = static::getSupportedLocales();
        return $locales[app()->getLocale()]['name'] ?? 'Unknown';
    }

    /**
     * Get all supported locales except current
     */
    public static function getOtherLocales()
    {
        $current = app()->getLocale();
        $locales = static::getSupportedLocales();

        return array_filter($locales, function ($key) use ($current) {
            return $key !== $current;
        }, ARRAY_FILTER_USE_KEY);
    }

    /**
     * Generate a route URL based on the current locale
     */
    public static function route($name, $params = [])
    {
        $locale = app()->getLocale();
        $defaultLocale = config('localization.default_locale', 'en');

        if ($locale === $defaultLocale) {
            return route($name, $params);
        }

        return route("localized.{$name}", array_merge(['locale' => $locale], $params));
    }
}
