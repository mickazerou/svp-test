<?php

/**
 * YouTube Subtitle Extractor - Usage Examples
 *
 * This file demonstrates various ways to use the YouTube Subtitle Extractor
 */

require_once __DIR__ . '/YouTubeSubtitleExtractor.php';

// ============================================================================
// CONFIGURATION
// ============================================================================

// Set log level: DEBUG, INFO, WARNING, ERROR
YouTubeSubtitleExtractor::setLogLevel('DEBUG');

// Enable/disable logging
YouTubeSubtitleExtractor::setLoggingEnabled(true);

echo PHP_EOL;
Logger::header('YOUTUBE SUBTITLE EXTRACTOR - EXAMPLES');
echo PHP_EOL;

// ============================================================================
// EXAMPLE 1: Basic Usage - Extract and Display Text
// ============================================================================

try {
    Logger::header('EXAMPLE 1: Basic Usage');
    echo PHP_EOL;

    // Create extractor with video URL
    $videoUrl = 'https://www.youtube.com/watch?v=dQw4w9WgXcQ';

    echo "Creating extractor for: {$videoUrl}" . PHP_EOL;
    echo PHP_EOL;

    $extractor = new YouTubeSubtitleExtractor($videoUrl);

    // Extract subtitles
    $extractor->extract();

    // Get full text
    $fullText = $extractor->getFullText();

    echo PHP_EOL;
    Logger::success('Full transcript text:');
    Logger::separator('-');
    echo $fullText . PHP_EOL;
    Logger::separator('-');

} catch (Exception $e) {
    Logger::error('Example 1 failed: ' . $e->getMessage());
}

echo PHP_EOL . PHP_EOL;

// ============================================================================
// EXAMPLE 2: Language Selection
// ============================================================================

try {
    Logger::header('EXAMPLE 2: Language Selection');
    echo PHP_EOL;

    // Create extractor with preferred languages (French, then English)
    $videoUrl = 'https://www.youtube.com/watch?v=dQw4w9WgXcQ';
    $preferredLanguages = ['fr', 'en'];

    echo "Creating extractor with language preferences: " . implode(', ', $preferredLanguages) . PHP_EOL;
    echo PHP_EOL;

    $extractor = new YouTubeSubtitleExtractor($videoUrl, $preferredLanguages);
    $extractor->extract();

    // Get selected language info
    $selectedLang = $extractor->getSelectedLanguage();

    echo PHP_EOL;
    Logger::success('Selected language:');
    Logger::logData('Language Code', $selectedLang['languageCode']);
    Logger::logData('Language Name', $selectedLang['name']);

} catch (Exception $e) {
    Logger::error('Example 2 failed: ' . $e->getMessage());
}

echo PHP_EOL . PHP_EOL;

// ============================================================================
// EXAMPLE 3: Get Segments with Timestamps
// ============================================================================

try {
    Logger::header('EXAMPLE 3: Segments with Timestamps');
    echo PHP_EOL;

    $videoUrl = 'https://www.youtube.com/watch?v=dQw4w9WgXcQ';

    $extractor = new YouTubeSubtitleExtractor($videoUrl);
    $extractor->extract();

    // Get segments
    $segments = $extractor->getSegments();

    echo PHP_EOL;
    Logger::success('First 5 segments with timestamps:');
    echo PHP_EOL;

    // Display first 5 segments
    for ($i = 0; $i < min(5, count($segments)); $i++) {
        $segment = $segments[$i];
        $timestamp = TranscriptParser::formatTime($segment['start']);

        echo sprintf(
            "[%s] %s (duration: %.2fs)\n",
            $timestamp,
            $segment['text'],
            $segment['duration']
        );
    }

} catch (Exception $e) {
    Logger::error('Example 3 failed: ' . $e->getMessage());
}

echo PHP_EOL . PHP_EOL;

// ============================================================================
// EXAMPLE 4: Export to Different Formats
// ============================================================================

try {
    Logger::header('EXAMPLE 4: Export to Different Formats');
    echo PHP_EOL;

    $videoUrl = 'https://www.youtube.com/watch?v=dQw4w9WgXcQ';

    $extractor = new YouTubeSubtitleExtractor($videoUrl);
    $extractor->extract();

    // Create output directory
    $outputDir = __DIR__ . '/output';
    if (!is_dir($outputDir)) {
        mkdir($outputDir, 0755, true);
        Logger::info("Created output directory: {$outputDir}");
    }

    echo PHP_EOL;

    // Export to JSON
    Logger::info('Exporting to JSON...');
    $extractor->saveToFile($outputDir . '/subtitles.json', 'json');
    Logger::success('Saved to: output/subtitles.json');

    // Export to SRT
    Logger::info('Exporting to SRT...');
    $extractor->saveToFile($outputDir . '/subtitles.srt', 'srt');
    Logger::success('Saved to: output/subtitles.srt');

    // Export to VTT
    Logger::info('Exporting to VTT...');
    $extractor->saveToFile($outputDir . '/subtitles.vtt', 'vtt');
    Logger::success('Saved to: output/subtitles.vtt');

    // Export to plain text
    Logger::info('Exporting to plain text...');
    $extractor->saveToFile($outputDir . '/subtitles.txt', 'text');
    Logger::success('Saved to: output/subtitles.txt');

    // Export to CSV
    Logger::info('Exporting to CSV...');
    $extractor->saveToFile($outputDir . '/subtitles.csv', 'csv');
    Logger::success('Saved to: output/subtitles.csv');

} catch (Exception $e) {
    Logger::error('Example 4 failed: ' . $e->getMessage());
}

echo PHP_EOL . PHP_EOL;

// ============================================================================
// EXAMPLE 5: Get Statistics
// ============================================================================

try {
    Logger::header('EXAMPLE 5: Transcript Statistics');
    echo PHP_EOL;

    $videoUrl = 'https://www.youtube.com/watch?v=dQw4w9WgXcQ';

    $extractor = new YouTubeSubtitleExtractor($videoUrl);
    $extractor->extract();

    // Get statistics
    $stats = $extractor->getStatistics();

    echo PHP_EOL;
    Logger::success('Transcript Statistics:');
    echo PHP_EOL;

    Logger::logData('Total segments', $stats['totalSegments']);
    Logger::logData('Total duration', number_format($stats['totalDuration'], 2) . ' seconds');
    Logger::logData('Total words', $stats['totalWords']);
    Logger::logData('Total characters', $stats['totalCharacters']);
    Logger::logData('Average segment duration', number_format($stats['averageSegmentDuration'], 2) . ' seconds');
    Logger::logData('Average words per segment', number_format($stats['averageWordsPerSegment'], 2));

} catch (Exception $e) {
    Logger::error('Example 5 failed: ' . $e->getMessage());
}

echo PHP_EOL . PHP_EOL;

// ============================================================================
// EXAMPLE 6: Search in Transcript
// ============================================================================

try {
    Logger::header('EXAMPLE 6: Search in Transcript');
    echo PHP_EOL;

    $videoUrl = 'https://www.youtube.com/watch?v=dQw4w9WgXcQ';
    $searchText = 'never';

    echo "Searching for: '{$searchText}'" . PHP_EOL;
    echo PHP_EOL;

    $extractor = new YouTubeSubtitleExtractor($videoUrl);
    $extractor->extract();

    // Search for text (case-insensitive)
    $results = $extractor->search($searchText, false);

    echo PHP_EOL;
    Logger::success("Found {$results} matches:");
    echo PHP_EOL;

    // Display first 5 matches
    for ($i = 0; $i < min(5, count($results)); $i++) {
        $result = $results[$i];
        $segment = $result['segment'];
        $timestamp = TranscriptParser::formatTime($segment['start']);

        echo sprintf(
            "[%s] %s\n",
            $timestamp,
            $segment['text']
        );
    }

} catch (Exception $e) {
    Logger::error('Example 6 failed: ' . $e->getMessage());
}

echo PHP_EOL . PHP_EOL;

// ============================================================================
// EXAMPLE 7: Quick Extract (One-liner)
// ============================================================================

try {
    Logger::header('EXAMPLE 7: Quick Extract (Simplified)');
    echo PHP_EOL;

    $videoUrl = 'https://www.youtube.com/watch?v=dQw4w9WgXcQ';

    echo "Using quick extract method..." . PHP_EOL;
    echo PHP_EOL;

    // Extract in one line
    $segments = YouTubeSubtitleExtractor::quickExtract($videoUrl, ['en']);

    echo PHP_EOL;
    Logger::success("Extracted {$segments} segments using quick extract method");

} catch (Exception $e) {
    Logger::error('Example 7 failed: ' . $e->getMessage());
}

echo PHP_EOL . PHP_EOL;

// ============================================================================
// EXAMPLE 8: Using Different Video ID Formats
// ============================================================================

try {
    Logger::header('EXAMPLE 8: Different URL Formats');
    echo PHP_EOL;

    $urls = [
        'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        'https://youtu.be/dQw4w9WgXcQ',
        'https://www.youtube.com/embed/dQw4w9WgXcQ',
        'dQw4w9WgXcQ',  // Direct video ID
    ];

    echo "Testing different URL formats..." . PHP_EOL;
    echo PHP_EOL;

    foreach ($urls as $url) {
        Logger::info("Testing: {$url}");

        try {
            $extractor = new YouTubeSubtitleExtractor($url);
            $videoId = $extractor->getVideoId();
            Logger::success("Extracted video ID: {$videoId}");
        } catch (Exception $e) {
            Logger::error("Failed: " . $e->getMessage());
        }

        echo PHP_EOL;
    }

} catch (Exception $e) {
    Logger::error('Example 8 failed: ' . $e->getMessage());
}

echo PHP_EOL . PHP_EOL;

// ============================================================================
// EXAMPLE 9: Custom Formatting
// ============================================================================

try {
    Logger::header('EXAMPLE 9: Custom Text Formatting');
    echo PHP_EOL;

    $videoUrl = 'https://www.youtube.com/watch?v=dQw4w9WgXcQ';

    $extractor = new YouTubeSubtitleExtractor($videoUrl);
    $extractor->extract();

    // Get plain text with timestamps
    $textWithTimestamps = $extractor->toText(true, "\n");

    echo PHP_EOL;
    Logger::success('Text with timestamps (first 500 chars):');
    Logger::separator('-');
    echo substr($textWithTimestamps, 0, 500) . '...' . PHP_EOL;
    Logger::separator('-');

} catch (Exception $e) {
    Logger::error('Example 9 failed: ' . $e->getMessage());
}

echo PHP_EOL . PHP_EOL;

// ============================================================================
// EXAMPLE 10: Minimal Logging
// ============================================================================

try {
    Logger::header('EXAMPLE 10: Minimal Logging Mode');
    echo PHP_EOL;

    // Set log level to ERROR only
    YouTubeSubtitleExtractor::setLogLevel('ERROR');

    $videoUrl = 'https://www.youtube.com/watch?v=dQw4w9WgXcQ';

    echo "Extracting with minimal logging (ERROR level only)..." . PHP_EOL;
    echo PHP_EOL;

    $extractor = new YouTubeSubtitleExtractor($videoUrl);
    $extractor->extract();

    $fullText = $extractor->getFullText();

    echo PHP_EOL;
    echo "Extraction completed. Text length: " . strlen($fullText) . " characters" . PHP_EOL;

    // Reset log level
    YouTubeSubtitleExtractor::setLogLevel('DEBUG');

} catch (Exception $e) {
    Logger::error('Example 10 failed: ' . $e->getMessage());
}

echo PHP_EOL . PHP_EOL;

// ============================================================================
// FINAL MESSAGE
// ============================================================================

Logger::separator('=');
Logger::success('ALL EXAMPLES COMPLETED!');
Logger::separator('=');

echo PHP_EOL;
echo "Check the 'output' directory for exported files." . PHP_EOL;
echo PHP_EOL;
