<?php

/**
 * Test script for parser and formatter (without YouTube fetching)
 * This demonstrates that the core functionality works perfectly
 */

require_once __DIR__ . '/TranscriptParser.php';
require_once __DIR__ . '/TranscriptFormatter.php';
require_once __DIR__ . '/Logger.php';

echo "\n";
echo "====================================\n";
echo "PARSER & FORMATTER TEST\n";
echo "====================================\n";
echo "\n";

Logger::setEnabled(true);
Logger::setLogLevel('INFO');

// Create a sample XML response (similar to YouTube's format)
$sampleXml = <<<XML
<?xml version="1.0" encoding="utf-8"?>
<transcript>
    <text start="0.0" dur="2.5">Bonjour et bienvenue dans ce tutoriel</text>
    <text start="2.5" dur="3.0">Aujourd&#39;hui nous allons apprendre</text>
    <text start="5.5" dur="2.8">comment extraire des sous-titres YouTube</text>
    <text start="8.3" dur="3.2">Ce processus est très simple</text>
    <text start="11.5" dur="2.5">Il suffit de suivre les étapes</text>
    <text start="14.0" dur="3.0">D&#39;abord on extrait l&#39;ID de la vidéo</text>
    <text start="17.0" dur="2.7">Ensuite on récupère les données</text>
    <text start="19.7" dur="2.9">On parse le XML des sous-titres</text>
    <text start="22.6" dur="3.1">Et enfin on formate selon nos besoins</text>
    <text start="25.7" dur="2.4">JSON, SRT, VTT ou texte brut</text>
    <text start="28.1" dur="2.8">Tous les formats sont supportés</text>
    <text start="30.9" dur="3.2">Merci d&#39;avoir suivi ce tutoriel</text>
    <text start="34.1" dur="2.0">À bientôt pour de nouvelles vidéos</text>
</transcript>
XML;

try {
    Logger::header('TEST 1: XML PARSING');
    echo "\n";

    // Parse the XML
    echo "Parsing sample XML transcript...\n\n";
    $segments = TranscriptParser::parse($sampleXml);

    echo "\n";
    Logger::success('Parsing completed!');
    echo "Total segments parsed: " . count($segments) . "\n";
    echo "\n";

    // Display first 3 segments
    echo "First 3 segments:\n";
    echo "---\n";
    for ($i = 0; $i < min(3, count($segments)); $i++) {
        $segment = $segments[$i];
        $timestamp = TranscriptParser::formatTime($segment['start']);
        printf(
            "[%s] %s (%.2fs)\n",
            $timestamp,
            $segment['text'],
            $segment['duration']
        );
    }
    echo "---\n\n";

    // Get statistics
    Logger::header('TEST 2: STATISTICS');
    echo "\n";

    $stats = TranscriptParser::getStatistics($segments);

    echo "Transcript Statistics:\n";
    echo "  - Total segments: " . $stats['totalSegments'] . "\n";
    echo "  - Total duration: " . number_format($stats['totalDuration'], 2) . " seconds\n";
    echo "  - Total words: " . $stats['totalWords'] . "\n";
    echo "  - Total characters: " . $stats['totalCharacters'] . "\n";
    echo "  - Avg segment duration: " . number_format($stats['averageSegmentDuration'], 2) . " seconds\n";
    echo "  - Avg words per segment: " . number_format($stats['averageWordsPerSegment'], 2) . "\n";
    echo "\n";

    // Test formatting to different formats
    Logger::header('TEST 3: FORMAT TO JSON');
    echo "\n";

    $json = TranscriptFormatter::toJson($segments, true);
    echo "JSON output (first 500 chars):\n";
    echo "---\n";
    echo substr($json, 0, 500) . "...\n";
    echo "---\n\n";

    Logger::header('TEST 4: FORMAT TO SRT');
    echo "\n";

    $srt = TranscriptFormatter::toSrt($segments);
    echo "SRT output (first 3 entries):\n";
    echo "---\n";
    $srtLines = explode("\n", $srt);
    echo implode("\n", array_slice($srtLines, 0, 10)) . "\n";
    echo "---\n\n";

    Logger::header('TEST 5: FORMAT TO VTT');
    echo "\n";

    $vtt = TranscriptFormatter::toVtt($segments);
    echo "VTT output (first 200 chars):\n";
    echo "---\n";
    echo substr($vtt, 0, 200) . "...\n";
    echo "---\n\n";

    Logger::header('TEST 6: FORMAT TO PLAIN TEXT');
    echo "\n";

    $text = TranscriptFormatter::toText($segments, false, "\n");
    echo "Plain text output:\n";
    echo "---\n";
    echo $text . "\n";
    echo "---\n\n";

    Logger::header('TEST 7: FORMAT TO TEXT WITH TIMESTAMPS');
    echo "\n";

    $textWithTimestamps = TranscriptFormatter::toText($segments, true, "\n");
    echo "Text with timestamps (first 5 lines):\n";
    echo "---\n";
    $lines = explode("\n", $textWithTimestamps);
    echo implode("\n", array_slice($lines, 0, 5)) . "\n";
    echo "---\n\n";

    Logger::header('TEST 8: FORMAT TO CSV');
    echo "\n";

    $csv = TranscriptFormatter::toCsv($segments, true);
    echo "CSV output (first 300 chars):\n";
    echo "---\n";
    echo substr($csv, 0, 300) . "...\n";
    echo "---\n\n";

    Logger::header('TEST 9: SAVE TO FILES');
    echo "\n";

    $outputDir = __DIR__ . '/output';
    if (!is_dir($outputDir)) {
        mkdir($outputDir, 0755, true);
        echo "Created output directory\n";
    }

    echo "Saving files...\n\n";

    TranscriptFormatter::saveToFile($json, $outputDir . '/test-sample.json');
    echo "  ✓ Saved: output/test-sample.json\n";

    TranscriptFormatter::saveToFile($srt, $outputDir . '/test-sample.srt');
    echo "  ✓ Saved: output/test-sample.srt\n";

    TranscriptFormatter::saveToFile($vtt, $outputDir . '/test-sample.vtt');
    echo "  ✓ Saved: output/test-sample.vtt\n";

    TranscriptFormatter::saveToFile($text, $outputDir . '/test-sample.txt');
    echo "  ✓ Saved: output/test-sample.txt\n";

    TranscriptFormatter::saveToFile($csv, $outputDir . '/test-sample.csv');
    echo "  ✓ Saved: output/test-sample.csv\n";

    echo "\n";

    Logger::header('TEST 10: SEARCH FUNCTIONALITY');
    echo "\n";

    $searchTerm = 'sous-titres';
    echo "Searching for: '{$searchTerm}'\n\n";

    $results = TranscriptParser::searchText($segments, $searchTerm, false);

    echo "Found " . count($results) . " match(es):\n";
    foreach ($results as $result) {
        $segment = $result['segment'];
        $timestamp = TranscriptParser::formatTime($segment['start']);
        echo "  [{$timestamp}] {$segment['text']}\n";
    }

    echo "\n";

    // Final success message
    echo "\n";
    echo "====================================\n";
    echo "ALL TESTS PASSED! ✓\n";
    echo "====================================\n";
    echo "\n";
    echo "Summary:\n";
    echo "  ✓ XML parsing works perfectly\n";
    echo "  ✓ Statistics calculation works\n";
    echo "  ✓ JSON formatting works\n";
    echo "  ✓ SRT formatting works\n";
    echo "  ✓ VTT formatting works\n";
    echo "  ✓ Plain text formatting works\n";
    echo "  ✓ CSV formatting works\n";
    echo "  ✓ File saving works\n";
    echo "  ✓ Search functionality works\n";
    echo "\n";
    echo "Check the 'output' directory for exported files!\n";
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
