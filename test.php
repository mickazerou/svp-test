<?php

/**
 * Simple test script for YouTube Subtitle Extractor
 */

require_once __DIR__ . '/YouTubeSubtitleExtractor.php';

echo "\n";
echo "====================================\n";
echo "YOUTUBE SUBTITLE EXTRACTOR - TEST\n";
echo "====================================\n";
echo "\n";

// Enable logging
YouTubeSubtitleExtractor::setLoggingEnabled(true);
YouTubeSubtitleExtractor::setLogLevel('INFO');

// Test with a popular video that should have subtitles
// Using a TED talk video which typically has good subtitles
$testVideoUrl = 'https://www.youtube.com/watch?v=9bZkp7q19f0';

echo "Testing with video: {$testVideoUrl}\n";
echo "(TED Talk - This video should have English subtitles)\n";
echo "\n";

try {
    // Create extractor
    echo "Creating extractor...\n";
    $extractor = new YouTubeSubtitleExtractor($testVideoUrl, ['en']);

    // Extract subtitles
    echo "\nExtracting subtitles...\n";
    $extractor->extract();

    // Get statistics
    $stats = $extractor->getStatistics();

    echo "\n";
    echo "====================================\n";
    echo "EXTRACTION SUCCESSFUL!\n";
    echo "====================================\n";
    echo "\n";

    // Display statistics
    echo "Statistics:\n";
    echo "  - Total segments: " . $stats['totalSegments'] . "\n";
    echo "  - Total duration: " . number_format($stats['totalDuration'], 2) . " seconds\n";
    echo "  - Total words: " . $stats['totalWords'] . "\n";
    echo "  - Total characters: " . $stats['totalCharacters'] . "\n";
    echo "\n";

    // Display first 3 segments
    $segments = $extractor->getSegments();
    echo "First 3 segments:\n";
    echo "---\n";
    for ($i = 0; $i < min(3, count($segments)); $i++) {
        $segment = $segments[$i];
        $timestamp = TranscriptParser::formatTime($segment['start']);
        echo "[{$timestamp}] {$segment['text']}\n";
    }
    echo "---\n";
    echo "\n";

    // Display last 3 segments
    echo "Last 3 segments:\n";
    echo "---\n";
    $start = max(0, count($segments) - 3);
    for ($i = $start; $i < count($segments); $i++) {
        $segment = $segments[$i];
        $timestamp = TranscriptParser::formatTime($segment['start']);
        echo "[{$timestamp}] {$segment['text']}\n";
    }
    echo "---\n";
    echo "\n";

    // Export to different formats
    echo "Exporting to different formats...\n";

    $outputDir = __DIR__ . '/output';
    if (!is_dir($outputDir)) {
        mkdir($outputDir, 0755, true);
    }

    $extractor->saveToFile($outputDir . '/test-output.json', 'json');
    echo "  ✓ Saved to: output/test-output.json\n";

    $extractor->saveToFile($outputDir . '/test-output.srt', 'srt');
    echo "  ✓ Saved to: output/test-output.srt\n";

    $extractor->saveToFile($outputDir . '/test-output.txt', 'text');
    echo "  ✓ Saved to: output/test-output.txt\n";

    echo "\n";
    echo "====================================\n";
    echo "TEST COMPLETED SUCCESSFULLY! ✓\n";
    echo "====================================\n";
    echo "\n";

} catch (Exception $e) {
    echo "\n";
    echo "====================================\n";
    echo "TEST FAILED! ✗\n";
    echo "====================================\n";
    echo "\n";
    echo "Error: " . $e->getMessage() . "\n";
    echo "\n";
    echo "Trace:\n";
    echo $e->getTraceAsString() . "\n";
    echo "\n";
}
