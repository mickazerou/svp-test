<?php
/**
 * Web Interface - YouTube Subtitle Extractor
 */

require_once __DIR__ . '/YouTubeSubtitleExtractor.php';

// Configuration
Logger::setLogLevel('ERROR'); // Only errors for web interface
Logger::setEnabled(true);

$result = null;
$error = null;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $videoUrl = $_POST['url'] ?? '';
    $language = $_POST['language'] ?? 'fr';
    $format = $_POST['format'] ?? 'txt';

    if (!empty($videoUrl)) {
        try {
            // Extract subtitles
            $extractor = new YouTubeSubtitleExtractor($videoUrl, [$language, 'en']);
            $extractor->extract();

            // Get results
            $stats = $extractor->getStatistics();
            $selectedLang = $extractor->getSelectedLanguage();
            $videoId = $extractor->getVideoId();

            // Create downloads directory
            $outputDir = __DIR__ . '/downloads';
            if (!is_dir($outputDir)) {
                mkdir($outputDir, 0755, true);
            }

            // Generate filename
            $extension = TranscriptFormatter::getFileExtension($format);
            $filename = "{$videoId}_{$language}{$extension}";
            $filepath = $outputDir . '/' . $filename;

            // Save file
            $extractor->saveToFile($filepath, $format);

            // Prepare result
            $result = [
                'success' => true,
                'videoId' => $videoId,
                'language' => $selectedLang,
                'stats' => $stats,
                'filename' => $filename,
                'filepath' => 'downloads/' . $filename,
                'filesize' => filesize($filepath),
                'availableLanguages' => $extractor->getAvailableLanguages(),
                'preview' => $extractor->toText(false, "\n"),
            ];

        } catch (Exception $e) {
            $error = $e->getMessage();
        }
    } else {
        $error = 'Veuillez entrer une URL YouTube';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YouTube Subtitle Extractor</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            color: white;
            margin-bottom: 40px;
        }

        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .header p {
            font-size: 1.1em;
            opacity: 0.9;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }

        input[type="text"],
        select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus,
        select:focus {
            outline: none;
            border-color: #667eea;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        button:active {
            transform: translateY(0);
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .result-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }

        .stat-card {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
        }

        .stat-value {
            font-size: 24px;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 14px;
            color: #666;
        }

        .download-btn {
            display: inline-block;
            padding: 12px 24px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: background 0.3s;
            margin: 10px 5px;
        }

        .download-btn:hover {
            background: #218838;
        }

        .preview {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #667eea;
            margin: 20px 0;
            max-height: 300px;
            overflow-y: auto;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            line-height: 1.6;
            white-space: pre-wrap;
        }

        .languages-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 10px;
        }

        .language-tag {
            background: #e9ecef;
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 13px;
            color: #495057;
        }

        .info-box {
            background: #fff3cd;
            border: 1px solid #ffeeba;
            color: #856404;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
        }

        .info-box strong {
            display: block;
            margin-bottom: 10px;
        }

        .footer {
            text-align: center;
            color: white;
            margin-top: 40px;
            opacity: 0.8;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .header h1 {
                font-size: 1.8em;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎬 YouTube Subtitle Extractor</h1>
            <p>Extrayez les sous-titres de n'importe quelle vidéo YouTube</p>
        </div>

        <div class="card">
            <form method="POST">
                <div class="form-group">
                    <label for="url">URL YouTube</label>
                    <input
                        type="text"
                        id="url"
                        name="url"
                        placeholder="https://www.youtube.com/watch?v=..."
                        value="<?php echo htmlspecialchars($_POST['url'] ?? ''); ?>"
                        required
                    >
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="language">Langue</label>
                        <select id="language" name="language">
                            <option value="fr" <?php echo ($_POST['language'] ?? 'fr') === 'fr' ? 'selected' : ''; ?>>Français</option>
                            <option value="en" <?php echo ($_POST['language'] ?? '') === 'en' ? 'selected' : ''; ?>>English</option>
                            <option value="es" <?php echo ($_POST['language'] ?? '') === 'es' ? 'selected' : ''; ?>>Español</option>
                            <option value="de" <?php echo ($_POST['language'] ?? '') === 'de' ? 'selected' : ''; ?>>Deutsch</option>
                            <option value="it" <?php echo ($_POST['language'] ?? '') === 'it' ? 'selected' : ''; ?>>Italiano</option>
                            <option value="pt" <?php echo ($_POST['language'] ?? '') === 'pt' ? 'selected' : ''; ?>>Português</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="format">Format</label>
                        <select id="format" name="format">
                            <option value="txt" <?php echo ($_POST['format'] ?? 'txt') === 'txt' ? 'selected' : ''; ?>>Texte (.txt)</option>
                            <option value="json" <?php echo ($_POST['format'] ?? '') === 'json' ? 'selected' : ''; ?>>JSON (.json)</option>
                            <option value="srt" <?php echo ($_POST['format'] ?? '') === 'srt' ? 'selected' : ''; ?>>SRT (.srt)</option>
                            <option value="vtt" <?php echo ($_POST['format'] ?? '') === 'vtt' ? 'selected' : ''; ?>>VTT (.vtt)</option>
                            <option value="csv" <?php echo ($_POST['format'] ?? '') === 'csv' ? 'selected' : ''; ?>>CSV (.csv)</option>
                        </select>
                    </div>
                </div>

                <button type="submit">🚀 Extraire les sous-titres</button>
            </form>

            <?php if ($error): ?>
                <div class="alert alert-error">
                    <strong>❌ Erreur:</strong> <?php echo htmlspecialchars($error); ?>

                    <?php if (strpos($error, '403') !== false): ?>
                        <div class="info-box" style="margin-top: 15px;">
                            <strong>ℹ️ Cette erreur est due à la protection anti-bot de YouTube.</strong>
                            <p>Solutions possibles:</p>
                            <ul style="margin: 10px 0; padding-left: 20px;">
                                <li>Lancez cette interface depuis votre machine locale (pas un serveur hébergé)</li>
                                <li>Utilisez l'outil CLI: <code>php extract-cli.php URL</code></li>
                                <li>Utilisez yt-dlp puis parsez le fichier téléchargé</li>
                            </ul>
                            <p>Voir <strong>LIMITATIONS.md</strong> pour plus de détails.</p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($result && $result['success']): ?>
            <div class="card">
                <div class="alert alert-success">
                    <strong>✅ Extraction réussie!</strong>
                </div>

                <div class="result-stats">
                    <div class="stat-card">
                        <div class="stat-value"><?php echo $result['stats']['totalSegments']; ?></div>
                        <div class="stat-label">Segments</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value"><?php echo number_format($result['stats']['totalDuration'], 0); ?>s</div>
                        <div class="stat-label">Durée</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value"><?php echo number_format($result['stats']['totalWords']); ?></div>
                        <div class="stat-label">Mots</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value"><?php echo number_format($result['filesize'] / 1024, 1); ?> KB</div>
                        <div class="stat-label">Taille</div>
                    </div>
                </div>

                <div style="margin: 20px 0;">
                    <strong>Langue sélectionnée:</strong>
                    <?php echo htmlspecialchars($result['language']['name']); ?>
                    (<?php echo htmlspecialchars($result['language']['languageCode']); ?>)
                </div>

                <div style="text-align: center;">
                    <a href="<?php echo htmlspecialchars($result['filepath']); ?>" class="download-btn" download>
                        📥 Télécharger le fichier
                    </a>
                </div>

                <h3 style="margin: 30px 0 15px 0;">Aperçu:</h3>
                <div class="preview">
<?php
$lines = explode("\n", $result['preview']);
echo htmlspecialchars(implode("\n", array_slice($lines, 0, 15)));
if (count($lines) > 15) {
    echo "\n\n... (" . (count($lines) - 15) . " lignes supplémentaires dans le fichier)";
}
?>
                </div>

                <?php if (!empty($result['availableLanguages'])): ?>
                    <h3 style="margin: 30px 0 15px 0;">Langues disponibles pour cette vidéo:</h3>
                    <div class="languages-list">
                        <?php foreach ($result['availableLanguages'] as $lang): ?>
                            <div class="language-tag">
                                <?php echo htmlspecialchars($lang['languageCode']); ?>:
                                <?php echo htmlspecialchars($lang['name']); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="footer">
            <p>Développé avec ❤️ en PHP | Architecture modulaire | Logs détaillés</p>
        </div>
    </div>
</body>
</html>
