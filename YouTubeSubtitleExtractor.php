<?php

require_once __DIR__ . '/Logger.php';
require_once __DIR__ . '/VideoIdExtractor.php';
require_once __DIR__ . '/LanguageSelector.php';
require_once __DIR__ . '/TranscriptFetcher.php';
require_once __DIR__ . '/TranscriptParser.php';
require_once __DIR__ . '/TranscriptFormatter.php';

/**
 * YouTubeSubtitleExtractor - Main orchestrator class
 * Coordinates all components to extract and format YouTube subtitles
 */
class YouTubeSubtitleExtractor
{
    private $videoId;
    private $preferredLanguages;
    private $transcriptData;
    private $segments;
    private $selectedLanguage;

    /**
     * Constructor
     *
     * @param string $videoUrlOrId YouTube URL or video ID
     * @param array $preferredLanguages Preferred languages in priority order
     */
    public function __construct(string $videoUrlOrId, array $preferredLanguages = [])
    {
        Logger::header('YOUTUBE SUBTITLE EXTRACTOR');
        Logger::info('Initializing YouTube Subtitle Extractor');

        $startTime = microtime(true);

        Logger::logData('Input', $videoUrlOrId);
        Logger::logData('Preferred languages', empty($preferredLanguages) ? 'None (auto)' : implode(', ', $preferredLanguages));

        // Extract video ID
        try {
            $this->videoId = VideoIdExtractor::extract($videoUrlOrId);
        } catch (Exception $e) {
            Logger::error('Failed to extract video ID');
            throw $e;
        }

        $this->preferredLanguages = $preferredLanguages;

        Logger::success('YouTubeSubtitleExtractor initialized');
        Logger::logExecutionTime('Initialization', $startTime);
        Logger::separator('-');
    }

    /**
     * Extract subtitles
     *
     * @return self For method chaining
     * @throws Exception If extraction fails
     */
    public function extract(): self
    {
        Logger::header('EXTRACTION PROCESS');

        $totalStartTime = microtime(true);

        try {
            // Step 1: Fetch transcript data from YouTube
            Logger::info('STEP 1: Fetching transcript data from YouTube');
            $this->transcriptData = TranscriptFetcher::fetch($this->videoId);
            Logger::separator('-');

            // Step 2: Get available languages
            Logger::info('STEP 2: Extracting available languages');
            $availableLanguages = TranscriptFetcher::getAvailableLanguages($this->transcriptData);

            if (empty($availableLanguages)) {
                throw new Exception('No subtitles available for this video');
            }
            Logger::separator('-');

            // Step 3: Select best language
            Logger::info('STEP 3: Selecting best language');
            $this->selectedLanguage = LanguageSelector::selectLanguage(
                $this->preferredLanguages,
                $availableLanguages
            );

            if ($this->selectedLanguage === null) {
                throw new Exception('Could not select a language');
            }
            Logger::separator('-');

            // Step 4: Download transcript XML
            Logger::info('STEP 4: Downloading transcript');
            $transcriptUrl = $this->selectedLanguage['baseUrl'];
            $transcriptXml = TranscriptFetcher::downloadTranscript($transcriptUrl);
            Logger::separator('-');

            // Step 5: Parse transcript
            Logger::info('STEP 5: Parsing transcript');
            $this->segments = TranscriptParser::parse($transcriptXml);

            if (empty($this->segments)) {
                throw new Exception('No segments found in transcript');
            }
            Logger::separator('-');

            // Step 6: Show statistics
            Logger::info('STEP 6: Calculating statistics');
            $stats = TranscriptParser::getStatistics($this->segments);
            Logger::separator('-');

            Logger::success('EXTRACTION COMPLETED SUCCESSFULLY');
            Logger::logExecutionTime('Total extraction', $totalStartTime);

        } catch (Exception $e) {
            Logger::error('EXTRACTION FAILED');
            Logger::logData('Error', $e->getMessage());
            throw $e;
        }

        return $this;
    }

    /**
     * Get extracted segments
     *
     * @return array Transcript segments
     */
    public function getSegments(): array
    {
        Logger::debug('Getting transcript segments');

        if ($this->segments === null) {
            Logger::warning('No segments available. Did you call extract()?');
            return [];
        }

        Logger::logData('Segments count', count($this->segments));

        return $this->segments;
    }

    /**
     * Get full text
     *
     * @param string $separator Separator between segments
     * @return string Full text
     */
    public function getFullText(string $separator = ' '): string
    {
        Logger::debug('Getting full text');

        if ($this->segments === null) {
            Logger::warning('No segments available. Did you call extract()?');
            return '';
        }

        return TranscriptParser::getFullText($this->segments, $separator);
    }

    /**
     * Get statistics
     *
     * @return array Statistics
     */
    public function getStatistics(): array
    {
        Logger::debug('Getting statistics');

        if ($this->segments === null) {
            Logger::warning('No segments available. Did you call extract()?');
            return [];
        }

        return TranscriptParser::getStatistics($this->segments);
    }

    /**
     * Format to JSON
     *
     * @param bool $pretty Pretty print
     * @return string JSON formatted transcript
     */
    public function toJson(bool $pretty = true): string
    {
        Logger::debug('Formatting to JSON');

        if ($this->segments === null) {
            Logger::warning('No segments available. Did you call extract()?');
            return '[]';
        }

        return TranscriptFormatter::toJson($this->segments, $pretty);
    }

    /**
     * Format to SRT
     *
     * @return string SRT formatted transcript
     */
    public function toSrt(): string
    {
        Logger::debug('Formatting to SRT');

        if ($this->segments === null) {
            Logger::warning('No segments available. Did you call extract()?');
            return '';
        }

        return TranscriptFormatter::toSrt($this->segments);
    }

    /**
     * Format to VTT
     *
     * @return string VTT formatted transcript
     */
    public function toVtt(): string
    {
        Logger::debug('Formatting to VTT');

        if ($this->segments === null) {
            Logger::warning('No segments available. Did you call extract()?');
            return '';
        }

        return TranscriptFormatter::toVtt($this->segments);
    }

    /**
     * Format to plain text
     *
     * @param bool $includeTimestamps Include timestamps
     * @param string $separator Separator between segments
     * @return string Plain text transcript
     */
    public function toText(bool $includeTimestamps = false, string $separator = "\n"): string
    {
        Logger::debug('Formatting to plain text');

        if ($this->segments === null) {
            Logger::warning('No segments available. Did you call extract()?');
            return '';
        }

        return TranscriptFormatter::toText($this->segments, $includeTimestamps, $separator);
    }

    /**
     * Format to CSV
     *
     * @param bool $includeHeader Include header row
     * @return string CSV formatted transcript
     */
    public function toCsv(bool $includeHeader = true): string
    {
        Logger::debug('Formatting to CSV');

        if ($this->segments === null) {
            Logger::warning('No segments available. Did you call extract()?');
            return '';
        }

        return TranscriptFormatter::toCsv($this->segments, $includeHeader);
    }

    /**
     * Save to file
     *
     * @param string $filePath File path
     * @param string $format Format (json, srt, vtt, text, csv)
     * @return bool True if saved successfully
     */
    public function saveToFile(string $filePath, string $format = 'json'): bool
    {
        Logger::info('Saving transcript to file');
        Logger::logData('File path', $filePath);
        Logger::logData('Format', $format);

        if ($this->segments === null) {
            Logger::error('No segments available. Did you call extract()?');
            return false;
        }

        // Format content based on format type
        $content = '';

        switch (strtolower($format)) {
            case 'json':
                $content = $this->toJson(true);
                break;
            case 'srt':
                $content = $this->toSrt();
                break;
            case 'vtt':
                $content = $this->toVtt();
                break;
            case 'text':
            case 'txt':
                $content = $this->toText(false, "\n");
                break;
            case 'csv':
                $content = $this->toCsv(true);
                break;
            default:
                Logger::error("Unknown format: {$format}");
                return false;
        }

        return TranscriptFormatter::saveToFile($content, $filePath);
    }

    /**
     * Search text in segments
     *
     * @param string $searchText Text to search
     * @param bool $caseSensitive Case sensitive search
     * @return array Matching segments
     */
    public function search(string $searchText, bool $caseSensitive = false): array
    {
        Logger::info('Searching in transcript');
        Logger::logData('Search text', $searchText);

        if ($this->segments === null) {
            Logger::warning('No segments available. Did you call extract()?');
            return [];
        }

        return TranscriptParser::searchText($this->segments, $searchText, $caseSensitive);
    }

    /**
     * Get video ID
     *
     * @return string Video ID
     */
    public function getVideoId(): string
    {
        return $this->videoId;
    }

    /**
     * Get selected language
     *
     * @return array|null Selected language data
     */
    public function getSelectedLanguage(): ?array
    {
        return $this->selectedLanguage;
    }

    /**
     * Get available languages
     *
     * @return array Available languages
     */
    public function getAvailableLanguages(): array
    {
        if ($this->transcriptData === null) {
            Logger::warning('No transcript data available. Did you call extract()?');
            return [];
        }

        return TranscriptFetcher::getAvailableLanguages($this->transcriptData);
    }

    /**
     * Enable/disable logging
     *
     * @param bool $enabled Enable logging
     */
    public static function setLoggingEnabled(bool $enabled): void
    {
        Logger::setEnabled($enabled);
    }

    /**
     * Set log level
     *
     * @param string $level Log level (DEBUG, INFO, WARNING, ERROR)
     */
    public static function setLogLevel(string $level): void
    {
        Logger::setLogLevel($level);
    }

    /**
     * Quick extract method - extract and return segments in one call
     *
     * @param string $videoUrlOrId YouTube URL or video ID
     * @param array $preferredLanguages Preferred languages
     * @return array Transcript segments
     * @throws Exception If extraction fails
     */
    public static function quickExtract(string $videoUrlOrId, array $preferredLanguages = []): array
    {
        Logger::header('QUICK EXTRACT MODE');
        Logger::info('Starting quick extract');

        $extractor = new self($videoUrlOrId, $preferredLanguages);
        $extractor->extract();

        Logger::success('Quick extract completed');

        return $extractor->getSegments();
    }
}
