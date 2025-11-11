<?php

require_once __DIR__ . '/Logger.php';

/**
 * TranscriptFetcher - Fetch subtitles from YouTube
 * Handles HTTP requests to YouTube and retrieves transcript data
 */
class TranscriptFetcher
{
    private const YOUTUBE_WATCH_URL = 'https://www.youtube.com/watch?v=';
    private const USER_AGENT = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36';

    /**
     * Fetch transcript for a video
     *
     * @param string $videoId YouTube video ID
     * @return array Transcript data with language options
     * @throws Exception If transcript cannot be fetched
     */
    public static function fetch(string $videoId): array
    {
        Logger::step('TRANSCRIPT FETCH', 'Fetching transcript data from YouTube');
        Logger::debug('Starting transcript fetch process');
        Logger::logData('Video ID', $videoId);

        $startTime = microtime(true);

        // Step 1: Fetch video page HTML
        $html = self::fetchVideoPage($videoId);

        // Step 2: Extract transcript data from HTML
        $transcriptData = self::extractTranscriptData($html);

        // Step 3: Validate transcript data
        if (empty($transcriptData)) {
            Logger::error('No transcript data found in video page');
            throw new Exception('No transcripts available for this video');
        }

        Logger::success('Transcript data successfully fetched');
        Logger::logExecutionTime('Transcript fetch', $startTime);

        return $transcriptData;
    }

    /**
     * Fetch video page HTML
     *
     * @param string $videoId YouTube video ID
     * @return string HTML content
     * @throws Exception If page cannot be fetched
     */
    private static function fetchVideoPage(string $videoId): string
    {
        Logger::debug('Fetching YouTube video page HTML');

        $url = self::YOUTUBE_WATCH_URL . $videoId;
        Logger::logData('URL', $url);

        $startTime = microtime(true);

        $ch = curl_init();

        Logger::debug('Initializing cURL session');
        Logger::indent();
        Logger::logData('cURL version', curl_version()['version']);
        Logger::logData('SSL version', curl_version()['ssl_version']);
        Logger::outdent();

        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 5,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_USERAGENT => self::USER_AGENT,
            CURLOPT_ENCODING => '', // Accept any encoding
            CURLOPT_HTTPHEADER => [
                'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8',
                'Accept-Language: en-US,en;q=0.9,fr;q=0.8',
                'Accept-Encoding: gzip, deflate, br',
                'Connection: keep-alive',
                'Upgrade-Insecure-Requests: 1',
                'Sec-Fetch-Dest: document',
                'Sec-Fetch-Mode: navigate',
                'Sec-Fetch-Site: none',
                'Sec-Fetch-User: ?1',
                'Cache-Control: max-age=0',
            ],
        ]);

        Logger::debug('cURL options configured');
        Logger::indent();
        Logger::logData('Timeout', '30 seconds');
        Logger::logData('Follow redirects', 'Yes (max 5)');
        Logger::logData('User agent', self::USER_AGENT);
        Logger::outdent();

        Logger::info('Executing HTTP request...');

        $response = curl_exec($ch);

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $totalTime = curl_getinfo($ch, CURLINFO_TOTAL_TIME);
        $downloadSize = curl_getinfo($ch, CURLINFO_SIZE_DOWNLOAD);

        Logger::debug('HTTP request completed');
        Logger::indent();
        Logger::logData('HTTP Status Code', $httpCode);
        Logger::logData('Total time', number_format($totalTime, 2) . 's');
        Logger::logData('Download size', number_format($downloadSize / 1024, 2) . ' KB');
        Logger::outdent();

        if ($response === false) {
            $error = curl_error($ch);
            $errno = curl_errno($ch);
            Logger::error('cURL request failed');
            Logger::indent();
            Logger::logData('Error code', $errno);
            Logger::logData('Error message', $error);
            Logger::outdent();
            curl_close($ch);
            throw new Exception("Failed to fetch video page: {$error}");
        }

        if ($httpCode !== 200) {
            Logger::error("HTTP request returned non-200 status code: {$httpCode}");
            curl_close($ch);
            throw new Exception("Failed to fetch video page. HTTP status: {$httpCode}");
        }

        curl_close($ch);

        Logger::success('Video page HTML successfully fetched');
        Logger::logData('HTML length', strlen($response) . ' bytes');
        Logger::logExecutionTime('HTTP request', $startTime);

        return $response;
    }

    /**
     * Extract transcript data from HTML
     *
     * @param string $html HTML content
     * @return array Transcript data
     */
    private static function extractTranscriptData(string $html): array
    {
        Logger::debug('Extracting transcript data from HTML');
        Logger::logData('HTML size', strlen($html) . ' bytes');

        $startTime = microtime(true);

        // Look for captions data in the page
        // YouTube stores caption data in the ytInitialPlayerResponse variable
        Logger::debug('Searching for ytInitialPlayerResponse in HTML');

        $pattern = '/var ytInitialPlayerResponse = ({.+?});/s';
        $matches = [];

        if (preg_match($pattern, $html, $matches)) {
            Logger::success('Found ytInitialPlayerResponse');
            Logger::logData('JSON data length', strlen($matches[1]) . ' bytes');

            $playerResponse = json_decode($matches[1], true);

            if (json_last_error() !== JSON_ERROR_NONE) {
                Logger::error('Failed to parse ytInitialPlayerResponse JSON');
                Logger::logData('JSON error', json_last_error_msg());
                return [];
            }

            Logger::success('ytInitialPlayerResponse parsed successfully');

            // Extract captions data
            $captionsData = self::extractCaptionsFromPlayerResponse($playerResponse);

            Logger::logExecutionTime('Transcript data extraction', $startTime);

            return $captionsData;
        }

        Logger::warning('ytInitialPlayerResponse not found in standard location');
        Logger::debug('Trying alternative extraction method');

        // Alternative: Look for captionTracks directly
        $pattern = '/"captionTracks":(\[.+?\])/s';
        if (preg_match($pattern, $html, $matches)) {
            Logger::success('Found captionTracks in HTML');

            $captionTracks = json_decode($matches[1], true);

            if (json_last_error() === JSON_ERROR_NONE && !empty($captionTracks)) {
                Logger::success('Caption tracks parsed successfully');
                Logger::logData('Number of tracks', count($captionTracks));

                Logger::logExecutionTime('Transcript data extraction', $startTime);

                return [
                    'captionTracks' => $captionTracks,
                    'translationLanguages' => []
                ];
            }
        }

        Logger::error('Could not extract transcript data from HTML');
        Logger::logExecutionTime('Transcript data extraction', $startTime);

        return [];
    }

    /**
     * Extract captions from player response
     *
     * @param array $playerResponse Player response data
     * @return array Captions data
     */
    private static function extractCaptionsFromPlayerResponse(array $playerResponse): array
    {
        Logger::debug('Extracting captions from player response');

        $captions = $playerResponse['captions'] ?? null;

        if (!$captions) {
            Logger::warning('No captions field in player response');
            return [];
        }

        Logger::debug('Captions field found in player response');

        $playerCaptionsTracklistRenderer = $captions['playerCaptionsTracklistRenderer'] ?? null;

        if (!$playerCaptionsTracklistRenderer) {
            Logger::warning('No playerCaptionsTracklistRenderer in captions');
            return [];
        }

        Logger::debug('playerCaptionsTracklistRenderer found');

        $captionTracks = $playerCaptionsTracklistRenderer['captionTracks'] ?? [];
        $translationLanguages = $playerCaptionsTracklistRenderer['translationLanguages'] ?? [];

        Logger::success('Caption tracks extracted successfully');
        Logger::indent();
        Logger::logData('Caption tracks count', count($captionTracks));
        Logger::logData('Translation languages count', count($translationLanguages));
        Logger::outdent();

        // Log each caption track
        if (!empty($captionTracks)) {
            Logger::info('Available caption tracks:');
            Logger::indent();
            foreach ($captionTracks as $index => $track) {
                Logger::debug("Track #" . ($index + 1) . ":");
                Logger::indent();
                Logger::logData('Language Code', $track['languageCode'] ?? 'unknown');
                Logger::logData('Language Name', $track['name']['simpleText'] ?? 'unknown');
                Logger::logData('Kind', $track['kind'] ?? 'standard');
                Logger::logData('Is Translatable', isset($track['isTranslatable']) && $track['isTranslatable'] ? 'Yes' : 'No');
                Logger::outdent();
            }
            Logger::outdent();
        }

        return [
            'captionTracks' => $captionTracks,
            'translationLanguages' => $translationLanguages
        ];
    }

    /**
     * Download transcript from URL
     *
     * @param string $url Transcript URL
     * @return string Transcript XML/text content
     * @throws Exception If download fails
     */
    public static function downloadTranscript(string $url): string
    {
        Logger::debug('Downloading transcript from URL');
        Logger::logData('URL', $url);

        $startTime = microtime(true);

        $ch = curl_init();

        Logger::debug('Initializing cURL for transcript download');

        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_USERAGENT => self::USER_AGENT,
            CURLOPT_ENCODING => '', // Accept any encoding
            CURLOPT_HTTPHEADER => [
                'Accept: text/xml,application/xml,*/*',
                'Accept-Language: en-US,en;q=0.9,fr;q=0.8',
                'Accept-Encoding: gzip, deflate, br',
                'Connection: keep-alive',
            ],
        ]);

        Logger::debug('Executing transcript download...');

        $response = curl_exec($ch);

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $totalTime = curl_getinfo($ch, CURLINFO_TOTAL_TIME);
        $downloadSize = curl_getinfo($ch, CURLINFO_SIZE_DOWNLOAD);

        Logger::debug('Transcript download completed');
        Logger::indent();
        Logger::logData('HTTP Status Code', $httpCode);
        Logger::logData('Total time', number_format($totalTime, 2) . 's');
        Logger::logData('Download size', number_format($downloadSize / 1024, 2) . ' KB');
        Logger::outdent();

        if ($response === false) {
            $error = curl_error($ch);
            Logger::error("Transcript download failed: {$error}");
            curl_close($ch);
            throw new Exception("Failed to download transcript: {$error}");
        }

        if ($httpCode !== 200) {
            Logger::error("Transcript download returned non-200 status: {$httpCode}");
            curl_close($ch);
            throw new Exception("Failed to download transcript. HTTP status: {$httpCode}");
        }

        curl_close($ch);

        Logger::success('Transcript successfully downloaded');
        Logger::logData('Content length', strlen($response) . ' bytes');
        Logger::logExecutionTime('Transcript download', $startTime);

        return $response;
    }

    /**
     * Get available languages from transcript data
     *
     * @param array $transcriptData Transcript data
     * @return array Array of available languages
     */
    public static function getAvailableLanguages(array $transcriptData): array
    {
        Logger::debug('Extracting available languages from transcript data');

        $captionTracks = $transcriptData['captionTracks'] ?? [];

        if (empty($captionTracks)) {
            Logger::warning('No caption tracks available');
            return [];
        }

        $languages = [];

        foreach ($captionTracks as $track) {
            $languageCode = $track['languageCode'] ?? null;
            $languageName = $track['name']['simpleText'] ?? 'Unknown';
            $baseUrl = $track['baseUrl'] ?? null;
            $isTranslatable = $track['isTranslatable'] ?? false;

            if ($languageCode && $baseUrl) {
                $languages[] = [
                    'languageCode' => $languageCode,
                    'name' => $languageName,
                    'baseUrl' => $baseUrl,
                    'isTranslatable' => $isTranslatable,
                ];
            }
        }

        Logger::success('Available languages extracted');
        Logger::logData('Languages count', count($languages));

        return $languages;
    }
}
