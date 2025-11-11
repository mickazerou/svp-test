<?php

require_once __DIR__ . '/Logger.php';

/**
 * VideoIdExtractor - Extract video ID from YouTube URLs
 * Supports various YouTube URL formats
 */
class VideoIdExtractor
{
    /**
     * Extract video ID from various YouTube URL formats
     *
     * Supported formats:
     * - https://www.youtube.com/watch?v=VIDEO_ID
     * - https://youtu.be/VIDEO_ID
     * - https://www.youtube.com/embed/VIDEO_ID
     * - https://www.youtube.com/v/VIDEO_ID
     * - VIDEO_ID (direct ID)
     *
     * @param string $input YouTube URL or video ID
     * @return string Video ID
     * @throws Exception If video ID cannot be extracted
     */
    public static function extract(string $input): string
    {
        Logger::step('VIDEO ID EXTRACTION', 'Extracting video ID from input');
        Logger::debug('Starting video ID extraction process');
        Logger::logData('Input', $input);

        // Clean input
        $input = trim($input);
        Logger::debug('Input trimmed');

        // Check if input is already a video ID (11 characters, alphanumeric with - and _)
        if (self::isValidVideoId($input)) {
            Logger::success('Input is already a valid video ID');
            Logger::logData('Video ID', $input);
            return $input;
        }

        Logger::debug('Input is not a direct video ID, attempting to parse as URL');

        // Try to parse as URL
        $videoId = self::extractFromUrl($input);

        if ($videoId === null) {
            Logger::error('Failed to extract video ID from input');
            throw new Exception('Could not extract video ID from input: ' . $input);
        }

        Logger::success('Video ID successfully extracted');
        Logger::logData('Video ID', $videoId);

        return $videoId;
    }

    /**
     * Check if string is a valid YouTube video ID
     *
     * @param string $str String to check
     * @return bool True if valid video ID
     */
    private static function isValidVideoId(string $str): bool
    {
        Logger::debug('Checking if string is a valid video ID');
        Logger::logData('String to check', $str);

        $isValid = (bool) preg_match('/^[a-zA-Z0-9_-]{11}$/', $str);

        Logger::debug('Video ID validation result: ' . ($isValid ? 'VALID' : 'INVALID'));

        return $isValid;
    }

    /**
     * Extract video ID from URL
     *
     * @param string $url YouTube URL
     * @return string|null Video ID or null if not found
     */
    private static function extractFromUrl(string $url): ?string
    {
        Logger::debug('Attempting to extract video ID from URL');
        Logger::logData('URL', $url);

        // Parse URL
        $parsedUrl = parse_url($url);

        if ($parsedUrl === false) {
            Logger::error('Failed to parse URL');
            return null;
        }

        Logger::debug('URL successfully parsed');
        Logger::indent();
        Logger::logData('Scheme', $parsedUrl['scheme'] ?? 'N/A');
        Logger::logData('Host', $parsedUrl['host'] ?? 'N/A');
        Logger::logData('Path', $parsedUrl['path'] ?? 'N/A');
        Logger::logData('Query', $parsedUrl['query'] ?? 'N/A');
        Logger::outdent();

        $host = $parsedUrl['host'] ?? '';
        $path = $parsedUrl['path'] ?? '';
        $query = $parsedUrl['query'] ?? '';

        // Method 1: Extract from query parameter (watch?v=VIDEO_ID)
        if (strpos($host, 'youtube.com') !== false && !empty($query)) {
            Logger::debug('Detected youtube.com URL with query parameters');
            $videoId = self::extractFromQueryString($query);
            if ($videoId !== null) {
                return $videoId;
            }
        }

        // Method 2: Extract from youtu.be short URL
        if (strpos($host, 'youtu.be') !== false) {
            Logger::debug('Detected youtu.be short URL format');
            $videoId = self::extractFromYoutuBeUrl($path);
            if ($videoId !== null) {
                return $videoId;
            }
        }

        // Method 3: Extract from embed URL (/embed/VIDEO_ID)
        if (strpos($path, '/embed/') !== false) {
            Logger::debug('Detected embed URL format');
            $videoId = self::extractFromEmbedUrl($path);
            if ($videoId !== null) {
                return $videoId;
            }
        }

        // Method 4: Extract from /v/ URL format
        if (strpos($path, '/v/') !== false) {
            Logger::debug('Detected /v/ URL format');
            $videoId = self::extractFromVUrl($path);
            if ($videoId !== null) {
                return $videoId;
            }
        }

        Logger::warning('No video ID extraction method succeeded');
        return null;
    }

    /**
     * Extract video ID from query string
     *
     * @param string $query Query string
     * @return string|null Video ID or null
     */
    private static function extractFromQueryString(string $query): ?string
    {
        Logger::debug('Extracting video ID from query string');

        parse_str($query, $params);

        Logger::debug('Query string parsed');
        Logger::logData('Query parameters', $params);

        if (isset($params['v'])) {
            $videoId = $params['v'];
            Logger::debug('Found "v" parameter in query string');
            Logger::logData('Video ID from query', $videoId);

            if (self::isValidVideoId($videoId)) {
                Logger::success('Valid video ID extracted from query string');
                return $videoId;
            } else {
                Logger::warning('Video ID from query string is invalid');
            }
        } else {
            Logger::debug('No "v" parameter found in query string');
        }

        return null;
    }

    /**
     * Extract video ID from youtu.be URL
     *
     * @param string $path URL path
     * @return string|null Video ID or null
     */
    private static function extractFromYoutuBeUrl(string $path): ?string
    {
        Logger::debug('Extracting video ID from youtu.be URL path');

        // Path format: /VIDEO_ID or /VIDEO_ID?params
        $matches = [];
        if (preg_match('#^/([a-zA-Z0-9_-]{11})#', $path, $matches)) {
            $videoId = $matches[1];
            Logger::debug('Video ID matched from youtu.be path');
            Logger::logData('Video ID', $videoId);

            if (self::isValidVideoId($videoId)) {
                Logger::success('Valid video ID extracted from youtu.be URL');
                return $videoId;
            } else {
                Logger::warning('Extracted video ID is invalid');
            }
        } else {
            Logger::debug('No video ID pattern matched in youtu.be path');
        }

        return null;
    }

    /**
     * Extract video ID from embed URL
     *
     * @param string $path URL path
     * @return string|null Video ID or null
     */
    private static function extractFromEmbedUrl(string $path): ?string
    {
        Logger::debug('Extracting video ID from embed URL path');

        // Path format: /embed/VIDEO_ID
        $matches = [];
        if (preg_match('#/embed/([a-zA-Z0-9_-]{11})#', $path, $matches)) {
            $videoId = $matches[1];
            Logger::debug('Video ID matched from embed path');
            Logger::logData('Video ID', $videoId);

            if (self::isValidVideoId($videoId)) {
                Logger::success('Valid video ID extracted from embed URL');
                return $videoId;
            } else {
                Logger::warning('Extracted video ID is invalid');
            }
        } else {
            Logger::debug('No video ID pattern matched in embed path');
        }

        return null;
    }

    /**
     * Extract video ID from /v/ URL
     *
     * @param string $path URL path
     * @return string|null Video ID or null
     */
    private static function extractFromVUrl(string $path): ?string
    {
        Logger::debug('Extracting video ID from /v/ URL path');

        // Path format: /v/VIDEO_ID
        $matches = [];
        if (preg_match('#/v/([a-zA-Z0-9_-]{11})#', $path, $matches)) {
            $videoId = $matches[1];
            Logger::debug('Video ID matched from /v/ path');
            Logger::logData('Video ID', $videoId);

            if (self::isValidVideoId($videoId)) {
                Logger::success('Valid video ID extracted from /v/ URL');
                return $videoId;
            } else {
                Logger::warning('Extracted video ID is invalid');
            }
        } else {
            Logger::debug('No video ID pattern matched in /v/ path');
        }

        return null;
    }
}
