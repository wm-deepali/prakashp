<?php

namespace App\Helpers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Queue;
use Stichoza\GoogleTranslate\GoogleTranslate;

class TranslateHelper
{

    public static function batchTranslate(string $text): string
    {

        $targetLanguage = \request()->header('language') !='' ? \request()->header('language') : '';

        if($targetLanguage !='')
        {
            $cacheKey = self::getCacheKey($text, $targetLanguage);

            // Check cache first
            if (Cache::has($cacheKey)) {
                return Cache::get($cacheKey);
            }
    
            // Translate text
            $tr = new GoogleTranslate($targetLanguage);
            $translatedText = $tr->translate($text);
            Cache::put($cacheKey, $translatedText, 3600); // Cache for 1 hour
    
            return $translatedText;
        }
        else
        {
            return $text;
        }
        
    }
    
    
    public static function titleTranslate(string $text): string
    {

        $targetLanguage = 'en';

        if($targetLanguage !='')
        {
            $cacheKey = self::getCacheKey($text, $targetLanguage);

            // Check cache first
            if (Cache::has($cacheKey)) {
                return Cache::get($cacheKey);
            }
    
            // Translate text
            $tr = new GoogleTranslate($targetLanguage);
            $translatedText = $tr->translate($text);
            Cache::put($cacheKey, $translatedText, 3600); // Cache for 1 hour
    
            return $translatedText;
        }
        else
        {
            return $text;
        }
        
    }

    private static function getCacheKey(string $text, string $language): string
    {
        return md5($text . '_' . $language);
    }

}