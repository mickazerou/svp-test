<?php

require_once __DIR__ . '/Logger.php';
require_once __DIR__ . '/TranscriptParser.php';

/**
 * TranscriptFormatter - Format transcripts in various output formats
 * Supports JSON, SRT, VTT, and plain text formats
 */
class TranscriptFormatter
{
    /**
     * Format transcript segments to JSON
     *
     * @param array $segments Transcript segments
     * @param bool $pretty Pretty print JSON
     * @return string JSON formatted transcript
     */
    public static function toJson(array $segments, bool $pretty = true): string
    {
        Logger::step('FORMAT TO JSON', 'Converting transcript to JSON format');
        Logger::debug('Starting JSON formatting');
        Logger::logData('Segments count', count($segments));
        Logger::logData('Pretty print', $pretty ? 'Yes' : 'No');

        $startTime = microtime(true);

        $flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES;

        if ($pretty) {
            $flags |= JSON_PRETTY_PRINT;
            Logger::debug('Pretty print enabled');
        }

        $json = json_encode($segments, $flags);

        if ($json === false) {
            Logger::error('JSON encoding failed');
            Logger::logData('JSON error', json_last_error_msg());
            throw new Exception('Failed to encode transcript to JSON: ' . json_last_error_msg());
        }

        Logger::success('JSON formatting completed');
        Logger::logData('JSON length', strlen($json) . ' bytes');
        Logger::logExecutionTime('JSON formatting', $startTime);

        return $json;
    }

    /**
     * Format transcript segments to SRT (SubRip) format
     *
     * @param array $segments Transcript segments
     * @return string SRT formatted transcript
     */
    public static function toSrt(array $segments): string
    {
        Logger::step('FORMAT TO SRT', 'Converting transcript to SRT format');
        Logger::debug('Starting SRT formatting');
        Logger::logData('Segments count', count($segments));

        $startTime = microtime(true);

        $srt = '';
        $counter = 1;

        Logger::info('Processing segments for SRT format...');

        foreach ($segments as $index => $segment) {
            $text = $segment['text'] ?? '';
            $start = $segment['start'] ?? 0;
            $end = $segment['end'] ?? ($start + ($segment['duration'] ?? 0));

            // Format timestamps for SRT (HH:MM:SS,mmm)
            $startTime_srt = self::formatSrtTimestamp($start);
            $endTime_srt = self::formatSrtTimestamp($end);

            // Build SRT entry
            $srt .= $counter . PHP_EOL;
            $srt .= $startTime_srt . ' --> ' . $endTime_srt . PHP_EOL;
            $srt .= $text . PHP_EOL;
            $srt .= PHP_EOL;

            $counter++;

            // Log progress every 100 segments
            if (($index + 1) % 100 === 0) {
                Logger::debug("Processed " . ($index + 1) . " segments for SRT...");
            }
        }

        Logger::success('SRT formatting completed');
        Logger::logData('Total entries', $counter - 1);
        Logger::logData('SRT length', strlen($srt) . ' bytes');
        Logger::logExecutionTime('SRT formatting', $startTime);

        return $srt;
    }

    /**
     * Format timestamp for SRT format
     *
     * @param float $seconds Time in seconds
     * @return string Formatted timestamp (HH:MM:SS,mmm)
     */
    private static function formatSrtTimestamp(float $seconds): string
    {
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $secs = floor($seconds % 60);
        $milliseconds = ($seconds - floor($seconds)) * 1000;

        return sprintf('%02d:%02d:%02d,%03d', $hours, $minutes, $secs, $milliseconds);
    }

    /**
     * Format transcript segments to VTT (WebVTT) format
     *
     * @param array $segments Transcript segments
     * @return string VTT formatted transcript
     */
    public static function toVtt(array $segments): string
    {
        Logger::step('FORMAT TO VTT', 'Converting transcript to VTT format');
        Logger::debug('Starting VTT formatting');
        Logger::logData('Segments count', count($segments));

        $startTime = microtime(true);

        $vtt = 'WEBVTT' . PHP_EOL . PHP_EOL;

        Logger::info('Processing segments for VTT format...');

        foreach ($segments as $index => $segment) {
            $text = $segment['text'] ?? '';
            $start = $segment['start'] ?? 0;
            $end = $segment['end'] ?? ($start + ($segment['duration'] ?? 0));

            // Format timestamps for VTT (HH:MM:SS.mmm)
            $startTime_vtt = self::formatVttTimestamp($start);
            $endTime_vtt = self::formatVttTimestamp($end);

            // Build VTT entry
            $vtt .= $startTime_vtt . ' --> ' . $endTime_vtt . PHP_EOL;
            $vtt .= $text . PHP_EOL;
            $vtt .= PHP_EOL;

            // Log progress every 100 segments
            if (($index + 1) % 100 === 0) {
                Logger::debug("Processed " . ($index + 1) . " segments for VTT...");
            }
        }

        Logger::success('VTT formatting completed');
        Logger::logData('VTT length', strlen($vtt) . ' bytes');
        Logger::logExecutionTime('VTT formatting', $startTime);

        return $vtt;
    }

    /**
     * Format timestamp for VTT format
     *
     * @param float $seconds Time in seconds
     * @return string Formatted timestamp (HH:MM:SS.mmm)
     */
    private static function formatVttTimestamp(float $seconds): string
    {
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $secs = $seconds % 60;

        return sprintf('%02d:%02d:%06.3f', $hours, $minutes, $secs);
    }

    /**
     * Format transcript segments to plain text
     *
     * @param array $segments Transcript segments
     * @param bool $includeTimestamps Include timestamps in output
     * @param string $separator Separator between segments
     * @return string Plain text transcript
     */
    public static function toText(array $segments, bool $includeTimestamps = false, string $separator = "\n"): string
    {
        Logger::step('FORMAT TO TEXT', 'Converting transcript to plain text');
        Logger::debug('Starting plain text formatting');
        Logger::logData('Segments count', count($segments));
        Logger::logData('Include timestamps', $includeTimestamps ? 'Yes' : 'No');
        Logger::logData('Separator', $separator === "\n" ? '[newline]' : $separator);

        $startTime = microtime(true);

        $lines = [];

        Logger::info('Processing segments for plain text format...');

        foreach ($segments as $index => $segment) {
            $text = $segment['text'] ?? '';

            if ($includeTimestamps) {
                $start = $segment['start'] ?? 0;
                $timestamp = TranscriptParser::formatTime($start);
                $line = "[{$timestamp}] {$text}";
            } else {
                $line = $text;
            }

            $lines[] = $line;

            // Log progress every 100 segments
            if (($index + 1) % 100 === 0) {
                Logger::debug("Processed " . ($index + 1) . " segments for text...");
            }
        }

        $plainText = implode($separator, $lines);

        Logger::success('Plain text formatting completed');
        Logger::logData('Total lines', count($lines));
        Logger::logData('Text length', strlen($plainText) . ' bytes');
        Logger::logExecutionTime('Text formatting', $startTime);

        return $plainText;
    }

    /**
     * Format transcript with custom template
     *
     * @param array $segments Transcript segments
     * @param callable $template Template function that receives a segment and returns formatted string
     * @return string Custom formatted transcript
     */
    public static function toCustom(array $segments, callable $template): string
    {
        Logger::step('FORMAT TO CUSTOM', 'Converting transcript using custom template');
        Logger::debug('Starting custom formatting');
        Logger::logData('Segments count', count($segments));

        $startTime = microtime(true);

        $lines = [];

        Logger::info('Processing segments with custom template...');

        foreach ($segments as $index => $segment) {
            try {
                $line = $template($segment, $index);
                $lines[] = $line;

                // Log first few formatted lines
                if ($index < 3) {
                    Logger::debug("Custom formatted line #" . ($index + 1) . ":");
                    Logger::indent();
                    Logger::logData('Output', $line);
                    Logger::outdent();
                }
            } catch (Exception $e) {
                Logger::error("Template error at segment {$index}: " . $e->getMessage());
                throw $e;
            }

            // Log progress every 100 segments
            if (($index + 1) % 100 === 0) {
                Logger::debug("Processed " . ($index + 1) . " segments with template...");
            }
        }

        $output = implode('', $lines);

        Logger::success('Custom formatting completed');
        Logger::logData('Output length', strlen($output) . ' bytes');
        Logger::logExecutionTime('Custom formatting', $startTime);

        return $output;
    }

    /**
     * Format transcript to CSV
     *
     * @param array $segments Transcript segments
     * @param bool $includeHeader Include CSV header row
     * @return string CSV formatted transcript
     */
    public static function toCsv(array $segments, bool $includeHeader = true): string
    {
        Logger::step('FORMAT TO CSV', 'Converting transcript to CSV format');
        Logger::debug('Starting CSV formatting');
        Logger::logData('Segments count', count($segments));
        Logger::logData('Include header', $includeHeader ? 'Yes' : 'No');

        $startTime = microtime(true);

        $output = '';

        // Add header
        if ($includeHeader) {
            Logger::debug('Adding CSV header');
            $output .= '"Index","Start","End","Duration","Text"' . PHP_EOL;
        }

        Logger::info('Processing segments for CSV format...');

        foreach ($segments as $index => $segment) {
            $text = $segment['text'] ?? '';
            $start = $segment['start'] ?? 0;
            $duration = $segment['duration'] ?? 0;
            $end = $segment['end'] ?? ($start + $duration);

            // Escape text for CSV
            $text = str_replace('"', '""', $text);

            $row = sprintf(
                '"%d","%s","%s","%s","%s"',
                $index + 1,
                number_format($start, 3),
                number_format($end, 3),
                number_format($duration, 3),
                $text
            );

            $output .= $row . PHP_EOL;

            // Log progress every 100 segments
            if (($index + 1) % 100 === 0) {
                Logger::debug("Processed " . ($index + 1) . " segments for CSV...");
            }
        }

        Logger::success('CSV formatting completed');
        Logger::logData('CSV length', strlen($output) . ' bytes');
        Logger::logExecutionTime('CSV formatting', $startTime);

        return $output;
    }

    /**
     * Save formatted transcript to file
     *
     * @param string $content Formatted content
     * @param string $filePath File path to save
     * @return bool True if saved successfully
     */
    public static function saveToFile(string $content, string $filePath): bool
    {
        Logger::debug('Saving transcript to file');
        Logger::logData('File path', $filePath);
        Logger::logData('Content length', strlen($content) . ' bytes');

        $startTime = microtime(true);

        // Create directory if it doesn't exist
        $directory = dirname($filePath);

        if (!is_dir($directory)) {
            Logger::debug('Creating directory: ' . $directory);
            if (!mkdir($directory, 0755, true)) {
                Logger::error('Failed to create directory');
                return false;
            }
            Logger::success('Directory created');
        }

        // Write file
        Logger::debug('Writing content to file...');

        $result = file_put_contents($filePath, $content);

        if ($result === false) {
            Logger::error('Failed to write file');
            return false;
        }

        Logger::success('File saved successfully');
        Logger::logData('Bytes written', $result);
        Logger::logExecutionTime('File save', $startTime);

        return true;
    }

    /**
     * Get appropriate file extension for format
     *
     * @param string $format Format name (json, srt, vtt, text, csv)
     * @return string File extension
     */
    public static function getFileExtension(string $format): string
    {
        $extensions = [
            'json' => '.json',
            'srt' => '.srt',
            'vtt' => '.vtt',
            'text' => '.txt',
            'csv' => '.csv',
        ];

        $extension = $extensions[strtolower($format)] ?? '.txt';

        Logger::debug("File extension for format '{$format}': {$extension}");

        return $extension;
    }
}
