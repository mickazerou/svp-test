<?php

require_once __DIR__ . '/Logger.php';

/**
 * TranscriptParser - Parse subtitle XML/JSON from YouTube
 * Converts raw transcript data into structured format
 */
class TranscriptParser
{
    /**
     * Parse transcript XML content
     *
     * @param string $xmlContent XML content from YouTube
     * @return array Parsed transcript segments
     * @throws Exception If parsing fails
     */
    public static function parse(string $xmlContent): array
    {
        Logger::step('TRANSCRIPT PARSING', 'Parsing transcript XML');
        Logger::debug('Starting transcript parsing process');
        Logger::logData('XML content length', strlen($xmlContent) . ' bytes');

        $startTime = microtime(true);

        // Show first 500 chars of XML for debugging
        Logger::debug('XML content preview (first 500 chars):');
        Logger::indent();
        Logger::logData('Preview', substr($xmlContent, 0, 500));
        Logger::outdent();

        // Clean XML content
        $xmlContent = self::cleanXmlContent($xmlContent);

        // Parse XML
        $segments = self::parseXml($xmlContent);

        Logger::success('Transcript parsing completed');
        Logger::logData('Total segments parsed', count($segments));
        Logger::logExecutionTime('Transcript parsing', $startTime);

        return $segments;
    }

    /**
     * Clean XML content before parsing
     *
     * @param string $xmlContent Raw XML content
     * @return string Cleaned XML content
     */
    private static function cleanXmlContent(string $xmlContent): string
    {
        Logger::debug('Cleaning XML content');

        $originalLength = strlen($xmlContent);

        // Remove BOM if present
        $xmlContent = preg_replace('/^\xEF\xBB\xBF/', '', $xmlContent);

        // Trim whitespace
        $xmlContent = trim($xmlContent);

        $cleanedLength = strlen($xmlContent);

        Logger::debug('XML content cleaned');
        Logger::indent();
        Logger::logData('Original length', $originalLength . ' bytes');
        Logger::logData('Cleaned length', $cleanedLength . ' bytes');
        Logger::logData('Bytes removed', ($originalLength - $cleanedLength) . ' bytes');
        Logger::outdent();

        return $xmlContent;
    }

    /**
     * Parse XML content into segments
     *
     * @param string $xmlContent XML content
     * @return array Parsed segments
     * @throws Exception If XML parsing fails
     */
    private static function parseXml(string $xmlContent): array
    {
        Logger::debug('Parsing XML using SimpleXML');

        // Disable XML errors for cleaner error handling
        libxml_use_internal_errors(true);

        Logger::debug('Loading XML content...');

        $xml = simplexml_load_string($xmlContent);

        if ($xml === false) {
            Logger::error('Failed to parse XML');

            $errors = libxml_get_errors();
            Logger::indent();
            Logger::logData('Number of errors', count($errors));

            foreach ($errors as $index => $error) {
                Logger::error("XML Error #" . ($index + 1));
                Logger::indent();
                Logger::logData('Level', $error->level);
                Logger::logData('Code', $error->code);
                Logger::logData('Message', trim($error->message));
                Logger::logData('Line', $error->line);
                Logger::logData('Column', $error->column);
                Logger::outdent();
            }
            Logger::outdent();

            libxml_clear_errors();

            throw new Exception('Failed to parse transcript XML');
        }

        Logger::success('XML loaded successfully');

        // Parse text segments
        $segments = [];
        $textNodes = $xml->xpath('//text');

        Logger::debug('Extracting text nodes from XML');
        Logger::logData('Text nodes found', count($textNodes));

        if (empty($textNodes)) {
            Logger::warning('No text nodes found in XML');
            return [];
        }

        Logger::info('Processing text nodes...');

        foreach ($textNodes as $index => $node) {
            $segment = self::parseTextNode($node, $index);

            if ($segment !== null) {
                $segments[] = $segment;
            }

            // Log progress every 100 segments
            if (($index + 1) % 100 === 0) {
                Logger::debug("Processed " . ($index + 1) . " segments...");
            }
        }

        Logger::success('All text nodes processed');
        Logger::logData('Valid segments extracted', count($segments));

        return $segments;
    }

    /**
     * Parse a single text node
     *
     * @param SimpleXMLElement $node XML text node
     * @param int $index Node index
     * @return array|null Parsed segment or null if invalid
     */
    private static function parseTextNode($node, int $index): ?array
    {
        // Extract attributes
        $attributes = $node->attributes();

        $start = isset($attributes['start']) ? (float) $attributes['start'] : null;
        $duration = isset($attributes['dur']) ? (float) $attributes['dur'] : null;

        // Extract text content
        $text = (string) $node;

        // Decode HTML entities
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        // Clean text
        $text = self::cleanText($text);

        // Validate segment
        if ($start === null || $text === '') {
            Logger::debug("Skipping invalid segment at index {$index}");
            return null;
        }

        // Calculate end time
        $end = $duration !== null ? $start + $duration : null;

        $segment = [
            'text' => $text,
            'start' => $start,
            'duration' => $duration,
            'end' => $end,
        ];

        // Log first few segments for debugging
        if ($index < 3) {
            Logger::debug("Segment #" . ($index + 1) . " parsed:");
            Logger::indent();
            Logger::logData('Text', $text);
            Logger::logData('Start', number_format($start, 3) . 's');
            Logger::logData('Duration', $duration !== null ? number_format($duration, 3) . 's' : 'N/A');
            Logger::logData('End', $end !== null ? number_format($end, 3) . 's' : 'N/A');
            Logger::outdent();
        }

        return $segment;
    }

    /**
     * Clean text content
     *
     * @param string $text Text to clean
     * @return string Cleaned text
     */
    private static function cleanText(string $text): string
    {
        // Remove multiple spaces
        $text = preg_replace('/\s+/', ' ', $text);

        // Remove newlines and tabs
        $text = str_replace(["\r", "\n", "\t"], ' ', $text);

        // Trim
        $text = trim($text);

        return $text;
    }

    /**
     * Get transcript statistics
     *
     * @param array $segments Transcript segments
     * @return array Statistics
     */
    public static function getStatistics(array $segments): array
    {
        Logger::debug('Calculating transcript statistics');

        if (empty($segments)) {
            Logger::warning('No segments to analyze');
            return [
                'totalSegments' => 0,
                'totalDuration' => 0,
                'totalWords' => 0,
                'totalCharacters' => 0,
                'averageSegmentDuration' => 0,
                'averageWordsPerSegment' => 0,
            ];
        }

        $totalSegments = count($segments);
        $totalDuration = 0;
        $totalWords = 0;
        $totalCharacters = 0;

        foreach ($segments as $segment) {
            if (isset($segment['duration'])) {
                $totalDuration += $segment['duration'];
            }

            $text = $segment['text'] ?? '';
            $totalCharacters += strlen($text);
            $totalWords += str_word_count($text);
        }

        $averageSegmentDuration = $totalSegments > 0 ? $totalDuration / $totalSegments : 0;
        $averageWordsPerSegment = $totalSegments > 0 ? $totalWords / $totalSegments : 0;

        $stats = [
            'totalSegments' => $totalSegments,
            'totalDuration' => $totalDuration,
            'totalWords' => $totalWords,
            'totalCharacters' => $totalCharacters,
            'averageSegmentDuration' => $averageSegmentDuration,
            'averageWordsPerSegment' => $averageWordsPerSegment,
        ];

        Logger::success('Statistics calculated');
        Logger::indent();
        Logger::logData('Total segments', $totalSegments);
        Logger::logData('Total duration', number_format($totalDuration, 2) . 's');
        Logger::logData('Total words', $totalWords);
        Logger::logData('Total characters', $totalCharacters);
        Logger::logData('Avg segment duration', number_format($averageSegmentDuration, 2) . 's');
        Logger::logData('Avg words per segment', number_format($averageWordsPerSegment, 2));
        Logger::outdent();

        return $stats;
    }

    /**
     * Get full text from segments
     *
     * @param array $segments Transcript segments
     * @param string $separator Separator between segments
     * @return string Full text
     */
    public static function getFullText(array $segments, string $separator = ' '): string
    {
        Logger::debug('Extracting full text from segments');
        Logger::logData('Separator', $separator === ' ' ? '[space]' : $separator);

        $texts = array_map(function ($segment) {
            return $segment['text'] ?? '';
        }, $segments);

        $fullText = implode($separator, $texts);

        Logger::success('Full text extracted');
        Logger::logData('Full text length', strlen($fullText) . ' characters');

        return $fullText;
    }

    /**
     * Format time in human-readable format
     *
     * @param float $seconds Time in seconds
     * @return string Formatted time (HH:MM:SS.mmm)
     */
    public static function formatTime(float $seconds): string
    {
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $secs = $seconds % 60;

        return sprintf('%02d:%02d:%06.3f', $hours, $minutes, $secs);
    }

    /**
     * Search for text in segments
     *
     * @param array $segments Transcript segments
     * @param string $searchText Text to search for
     * @param bool $caseSensitive Case sensitive search
     * @return array Matching segments with context
     */
    public static function searchText(array $segments, string $searchText, bool $caseSensitive = false): array
    {
        Logger::debug('Searching text in segments');
        Logger::logData('Search text', $searchText);
        Logger::logData('Case sensitive', $caseSensitive ? 'Yes' : 'No');

        $results = [];

        foreach ($segments as $index => $segment) {
            $text = $segment['text'] ?? '';

            $found = $caseSensitive
                ? (strpos($text, $searchText) !== false)
                : (stripos($text, $searchText) !== false);

            if ($found) {
                $results[] = [
                    'index' => $index,
                    'segment' => $segment,
                ];
            }
        }

        Logger::success('Search completed');
        Logger::logData('Matches found', count($results));

        return $results;
    }
}
