<?php

require_once __DIR__ . '/Logger.php';

/**
 * LanguageSelector - Manage language selection with priorities
 * Selects the best available language from a list of preferences
 */
class LanguageSelector
{
    /**
     * Select the best language from available options based on priorities
     *
     * @param array $preferredLanguages Array of language codes in priority order (e.g., ['fr', 'en'])
     * @param array $availableLanguages Array of available language data from YouTube
     * @return array|null Selected language data or null if none found
     */
    public static function selectLanguage(array $preferredLanguages, array $availableLanguages): ?array
    {
        Logger::step('LANGUAGE SELECTION', 'Selecting best language from preferences');
        Logger::debug('Starting language selection process');

        Logger::logData('Preferred languages count', count($preferredLanguages));
        Logger::logArray('Preferred languages (in priority order)', $preferredLanguages);

        Logger::logData('Available languages count', count($availableLanguages));

        if (empty($availableLanguages)) {
            Logger::error('No available languages provided');
            return null;
        }

        // Log all available languages
        Logger::info('Available languages from YouTube:');
        Logger::indent();
        foreach ($availableLanguages as $index => $lang) {
            Logger::logData(
                "Language #" . ($index + 1),
                sprintf(
                    "%s (%s) - %s",
                    $lang['languageCode'] ?? 'unknown',
                    $lang['name'] ?? 'unknown',
                    $lang['isTranslatable'] ?? false ? 'translatable' : 'original'
                )
            );
        }
        Logger::outdent();

        // If no preferences specified, return first available
        if (empty($preferredLanguages)) {
            Logger::warning('No language preferences specified');
            Logger::info('Returning first available language as default');
            $defaultLang = $availableLanguages[0];
            Logger::success('Default language selected: ' . ($defaultLang['languageCode'] ?? 'unknown'));
            return $defaultLang;
        }

        // Try to find match in order of preference
        Logger::debug('Attempting to match preferred languages with available languages');

        foreach ($preferredLanguages as $index => $preferredCode) {
            $priority = $index + 1;
            Logger::debug("Checking preference #{$priority}: {$preferredCode}");

            $match = self::findLanguageByCode($preferredCode, $availableLanguages);

            if ($match !== null) {
                Logger::success("Match found for preferred language: {$preferredCode}");
                Logger::indent();
                Logger::logData('Language Code', $match['languageCode'] ?? 'unknown');
                Logger::logData('Language Name', $match['name'] ?? 'unknown');
                Logger::logData('Is Translatable', $match['isTranslatable'] ?? false ? 'Yes' : 'No');
                Logger::logData('Priority', $priority);
                Logger::outdent();
                return $match;
            } else {
                Logger::debug("No match found for: {$preferredCode}");
            }
        }

        // No match found in preferences
        Logger::warning('None of the preferred languages are available');
        Logger::info('Falling back to first available language');

        $fallbackLang = $availableLanguages[0];
        Logger::indent();
        Logger::logData('Fallback Language Code', $fallbackLang['languageCode'] ?? 'unknown');
        Logger::logData('Fallback Language Name', $fallbackLang['name'] ?? 'unknown');
        Logger::outdent();

        return $fallbackLang;
    }

    /**
     * Find language in available languages by code
     *
     * @param string $code Language code to find (e.g., 'en', 'fr')
     * @param array $availableLanguages Array of available language data
     * @return array|null Language data or null if not found
     */
    private static function findLanguageByCode(string $code, array $availableLanguages): ?array
    {
        Logger::debug("Searching for language code: {$code}");

        $code = strtolower(trim($code));

        foreach ($availableLanguages as $lang) {
            $langCode = strtolower($lang['languageCode'] ?? '');

            Logger::debug("Comparing '{$code}' with '{$langCode}'");

            // Exact match
            if ($langCode === $code) {
                Logger::debug('Exact match found');
                return $lang;
            }

            // Match base language (e.g., 'en' matches 'en-US', 'en-GB')
            if (strpos($langCode, $code . '-') === 0) {
                Logger::debug("Base language match found: {$langCode} starts with {$code}");
                return $lang;
            }

            // Match if preference has region but available doesn't (e.g., 'en-US' matches 'en')
            if (strpos($code, '-') !== false) {
                $baseCode = explode('-', $code)[0];
                if ($langCode === $baseCode) {
                    Logger::debug("Reverse base language match found: {$langCode} matches base of {$code}");
                    return $lang;
                }
            }
        }

        Logger::debug("No match found for language code: {$code}");
        return null;
    }

    /**
     * Get list of available language codes from available languages
     *
     * @param array $availableLanguages Array of available language data
     * @return array Array of language codes
     */
    public static function getAvailableLanguageCodes(array $availableLanguages): array
    {
        Logger::debug('Extracting language codes from available languages');

        $codes = array_map(function ($lang) {
            return $lang['languageCode'] ?? 'unknown';
        }, $availableLanguages);

        Logger::debug('Language codes extracted');
        Logger::logData('Language codes', implode(', ', $codes));

        return $codes;
    }

    /**
     * Validate language code format
     *
     * @param string $code Language code to validate
     * @return bool True if valid format
     */
    public static function isValidLanguageCode(string $code): bool
    {
        Logger::debug("Validating language code format: {$code}");

        // Valid formats: 'en', 'en-US', 'zh-CN', etc.
        $isValid = (bool) preg_match('/^[a-z]{2}(-[A-Z]{2})?$/', $code);

        Logger::debug("Language code validation result: " . ($isValid ? 'VALID' : 'INVALID'));

        return $isValid;
    }

    /**
     * Normalize language code to standard format
     *
     * @param string $code Language code to normalize
     * @return string Normalized language code
     */
    public static function normalizeLanguageCode(string $code): string
    {
        Logger::debug("Normalizing language code: {$code}");

        $code = trim($code);

        // Split by '-' or '_'
        $parts = preg_split('/[-_]/', $code);

        if (count($parts) === 1) {
            // Simple code like 'en' or 'fr'
            $normalized = strtolower($parts[0]);
        } else {
            // Code with region like 'en-US' or 'zh_CN'
            $normalized = strtolower($parts[0]) . '-' . strtoupper($parts[1]);
        }

        Logger::debug("Language code normalized: {$code} -> {$normalized}");

        return $normalized;
    }

    /**
     * Get language name from code (common languages)
     *
     * @param string $code Language code
     * @return string Language name or code if not found
     */
    public static function getLanguageName(string $code): string
    {
        Logger::debug("Getting language name for code: {$code}");

        $languageNames = [
            'en' => 'English',
            'fr' => 'French',
            'es' => 'Spanish',
            'de' => 'German',
            'it' => 'Italian',
            'pt' => 'Portuguese',
            'ru' => 'Russian',
            'ja' => 'Japanese',
            'ko' => 'Korean',
            'zh' => 'Chinese',
            'ar' => 'Arabic',
            'hi' => 'Hindi',
            'nl' => 'Dutch',
            'pl' => 'Polish',
            'tr' => 'Turkish',
            'sv' => 'Swedish',
            'no' => 'Norwegian',
            'da' => 'Danish',
            'fi' => 'Finnish',
            'cs' => 'Czech',
            'hu' => 'Hungarian',
            'ro' => 'Romanian',
            'th' => 'Thai',
            'vi' => 'Vietnamese',
            'id' => 'Indonesian',
            'he' => 'Hebrew',
            'uk' => 'Ukrainian',
            'el' => 'Greek',
        ];

        $baseCode = strtolower(explode('-', $code)[0]);
        $name = $languageNames[$baseCode] ?? $code;

        Logger::debug("Language name: {$name}");

        return $name;
    }
}
