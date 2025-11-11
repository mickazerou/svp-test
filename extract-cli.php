#!/usr/bin/env php
<?php

/**
 * CLI Tool - YouTube Subtitle Extractor
 * Usage: php extract-cli.php <youtube_url> [language] [format]
 */

require_once __DIR__ . '/YouTubeSubtitleExtractor.php';

// Configuration
Logger::setLogLevel('INFO');
Logger::setEnabled(true);

echo "\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "          YOUTUBE SUBTITLE EXTRACTOR - CLI TOOL\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "\n";

// Parse arguments
$videoUrl = $argv[1] ?? null;
$language = $argv[2] ?? 'fr';
$format = $argv[3] ?? 'txt';

// Interactive mode if no URL provided
if (!$videoUrl) {
    echo "Usage: php extract-cli.php <youtube_url> [language] [format]\n";
    echo "\n";
    echo "Exemples:\n";
    echo "  php extract-cli.php https://www.youtube.com/watch?v=VIDEO_ID\n";
    echo "  php extract-cli.php VIDEO_ID en srt\n";
    echo "  php extract-cli.php https://youtu.be/VIDEO_ID fr json\n";
    echo "\n";
    echo "Formats disponibles: txt, json, srt, vtt, csv\n";
    echo "Langues: fr, en, es, de, it, pt, etc.\n";
    echo "\n";

    // Interactive input
    echo "Entrez l'URL YouTube: ";
    $videoUrl = trim(fgets(STDIN));

    if (empty($videoUrl)) {
        echo "❌ URL requise.\n\n";
        exit(1);
    }

    echo "Langue préférée [fr]: ";
    $languageInput = trim(fgets(STDIN));
    $language = !empty($languageInput) ? $languageInput : 'fr';

    echo "Format de sortie [txt]: ";
    $formatInput = trim(fgets(STDIN));
    $format = !empty($formatInput) ? $formatInput : 'txt';

    echo "\n";
}

echo "Configuration:\n";
echo "  URL: {$videoUrl}\n";
echo "  Langue: {$language}\n";
echo "  Format: {$format}\n";
echo "\n";

try {
    // Create extractor
    echo "═══════════════════════════════════════════════════════════════\n";
    echo "Initialisation de l'extracteur...\n";
    echo "═══════════════════════════════════════════════════════════════\n";
    echo "\n";

    $extractor = new YouTubeSubtitleExtractor($videoUrl, [$language, 'en']);

    // Extract
    echo "\n";
    echo "═══════════════════════════════════════════════════════════════\n";
    echo "Extraction des sous-titres...\n";
    echo "═══════════════════════════════════════════════════════════════\n";
    echo "\n";

    $extractor->extract();

    // Get stats
    $stats = $extractor->getStatistics();
    $selectedLang = $extractor->getSelectedLanguage();

    echo "\n";
    echo "═══════════════════════════════════════════════════════════════\n";
    echo "✓ EXTRACTION RÉUSSIE\n";
    echo "═══════════════════════════════════════════════════════════════\n";
    echo "\n";

    echo "Informations:\n";
    echo "  - Video ID: " . $extractor->getVideoId() . "\n";
    echo "  - Langue sélectionnée: " . $selectedLang['name'] . " (" . $selectedLang['languageCode'] . ")\n";
    echo "  - Segments: " . $stats['totalSegments'] . "\n";
    echo "  - Durée: " . number_format($stats['totalDuration'], 2) . " secondes\n";
    echo "  - Mots: " . $stats['totalWords'] . "\n";
    echo "  - Caractères: " . $stats['totalCharacters'] . "\n";
    echo "\n";

    // Create output directory
    $outputDir = __DIR__ . '/downloads';
    if (!is_dir($outputDir)) {
        mkdir($outputDir, 0755, true);
        echo "📁 Dossier créé: downloads/\n";
    }

    // Generate filename
    $videoId = $extractor->getVideoId();
    $extension = TranscriptFormatter::getFileExtension($format);
    $filename = "{$videoId}_{$language}{$extension}";
    $filepath = $outputDir . '/' . $filename;

    // Save file
    echo "💾 Enregistrement du fichier...\n";

    $success = $extractor->saveToFile($filepath, $format);

    if ($success) {
        echo "\n";
        echo "═══════════════════════════════════════════════════════════════\n";
        echo "✓ FICHIER SAUVEGARDÉ\n";
        echo "═══════════════════════════════════════════════════════════════\n";
        echo "\n";
        echo "📄 Fichier: downloads/{$filename}\n";
        echo "📊 Taille: " . number_format(filesize($filepath) / 1024, 2) . " KB\n";
        echo "\n";

        // Show preview
        echo "Aperçu (premières lignes):\n";
        echo "───────────────────────────────────────────────────────────────\n";

        if ($format === 'txt') {
            $text = $extractor->toText(false, "\n");
            $lines = explode("\n", $text);
            echo implode("\n", array_slice($lines, 0, 10)) . "\n";
            if (count($lines) > 10) {
                echo "... (" . (count($lines) - 10) . " lignes supplémentaires)\n";
            }
        } else {
            $content = file_get_contents($filepath);
            echo substr($content, 0, 500);
            if (strlen($content) > 500) {
                echo "\n... (contenu tronqué)\n";
            }
        }

        echo "───────────────────────────────────────────────────────────────\n";
        echo "\n";

        // Available languages
        $availableLangs = $extractor->getAvailableLanguages();
        if (!empty($availableLangs)) {
            echo "Langues disponibles pour cette vidéo:\n";
            foreach ($availableLangs as $lang) {
                echo "  - " . $lang['languageCode'] . ": " . $lang['name'] . "\n";
            }
            echo "\n";
        }

    } else {
        echo "❌ Erreur lors de l'enregistrement du fichier\n\n";
        exit(1);
    }

} catch (Exception $e) {
    echo "\n";
    echo "═══════════════════════════════════════════════════════════════\n";
    echo "❌ ERREUR\n";
    echo "═══════════════════════════════════════════════════════════════\n";
    echo "\n";
    echo "Message: " . $e->getMessage() . "\n";
    echo "\n";

    // Check if it's the 403 error
    if (strpos($e->getMessage(), '403') !== false) {
        echo "ℹ️  Cette erreur est due à la protection anti-bot de YouTube.\n";
        echo "\n";
        echo "Solutions:\n";
        echo "  1. Lancez ce script depuis votre machine locale (pas un serveur)\n";
        echo "  2. Utilisez yt-dlp pour télécharger les sous-titres:\n";
        echo "     yt-dlp --write-auto-sub --skip-download --sub-lang fr URL\n";
        echo "     Puis utilisez le parser PHP sur le fichier téléchargé\n";
        echo "\n";
        echo "Voir LIMITATIONS.md pour plus de détails.\n";
    }

    echo "\n";
    exit(1);
}

echo "═══════════════════════════════════════════════════════════════\n";
echo "✓ TERMINÉ\n";
echo "═══════════════════════════════════════════════════════════════\n";
echo "\n";
