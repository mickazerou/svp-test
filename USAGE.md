# Guide d'utilisation - YouTube Subtitle Extractor

## 🎯 3 façons d'utiliser l'outil

### 1. Interface Web (Recommandé pour les débutants)

Lancez un serveur web PHP local:

```bash
# Depuis le dossier du projet
php -S localhost:8000
```

Puis ouvrez votre navigateur sur: **http://localhost:8000**

Vous aurez une belle interface pour:
- ✅ Coller l'URL YouTube
- ✅ Choisir la langue
- ✅ Choisir le format (TXT, JSON, SRT, VTT, CSV)
- ✅ Voir un aperçu des sous-titres
- ✅ Télécharger le fichier

Les fichiers sont automatiquement sauvegardés dans le dossier `downloads/`.

---

### 2. CLI Interactif (Pour les utilisateurs en ligne de commande)

```bash
php extract-cli.php
```

Le script vous demandera:
1. L'URL YouTube
2. La langue (par défaut: fr)
3. Le format de sortie (par défaut: txt)

**Exemple:**
```
Entrez l'URL YouTube: https://www.youtube.com/watch?v=dQw4w9WgXcQ
Langue préférée [fr]: en
Format de sortie [txt]: srt
```

Les fichiers sont sauvegardés dans `downloads/`.

---

### 3. CLI avec Arguments (Pour l'automatisation)

```bash
php extract-cli.php <url> [langue] [format]
```

**Exemples:**

```bash
# Extraire en français au format texte (défaut)
php extract-cli.php https://www.youtube.com/watch?v=dQw4w9WgXcQ

# Extraire en anglais au format SRT
php extract-cli.php https://www.youtube.com/watch?v=dQw4w9WgXcQ en srt

# Utiliser juste l'ID de la vidéo
php extract-cli.php dQw4w9WgXcQ fr json

# URL courte YouTube
php extract-cli.php https://youtu.be/dQw4w9WgXcQ fr vtt
```

---

## 📋 Formats disponibles

| Format | Extension | Usage |
|--------|-----------|-------|
| `txt` | .txt | Texte brut, facile à lire |
| `json` | .json | Données structurées avec timestamps |
| `srt` | .srt | Sous-titres pour lecteurs vidéo |
| `vtt` | .vtt | WebVTT pour HTML5 video |
| `csv` | .csv | Tableur (Excel, Google Sheets) |

---

## 🌍 Langues supportées

Codes de langue courants:
- `fr` - Français
- `en` - English
- `es` - Español
- `de` - Deutsch
- `it` - Italiano
- `pt` - Português
- `ru` - Русский
- `ja` - 日本語
- `ko` - 한국어
- `zh` - 中文
- `ar` - العربية

L'outil essaiera d'abord la langue demandée, puis tombera en anglais si non disponible.

---

## 🔧 Utilisation programmatique (Dans votre code PHP)

```php
<?php
require_once 'YouTubeSubtitleExtractor.php';

// Configuration des logs
YouTubeSubtitleExtractor::setLogLevel('INFO'); // DEBUG, INFO, WARNING, ERROR
YouTubeSubtitleExtractor::setEnabled(true);

try {
    // Créer l'extracteur
    $extractor = new YouTubeSubtitleExtractor(
        'https://www.youtube.com/watch?v=VIDEO_ID',
        ['fr', 'en']  // Langues préférées en ordre de priorité
    );

    // Extraire
    $extractor->extract();

    // Obtenir le texte complet
    $fullText = $extractor->getFullText();
    echo $fullText;

    // Ou sauvegarder dans un fichier
    $extractor->saveToFile('output.srt', 'srt');

    // Obtenir les segments individuels
    $segments = $extractor->getSegments();
    foreach ($segments as $segment) {
        echo "[{$segment['start']}s] {$segment['text']}\n";
    }

    // Obtenir les statistiques
    $stats = $extractor->getStatistics();
    echo "Durée totale: {$stats['totalDuration']} secondes\n";
    echo "Nombre de mots: {$stats['totalWords']}\n";

    // Rechercher dans les sous-titres
    $results = $extractor->search('mot-clé');
    foreach ($results as $result) {
        echo $result['segment']['text'] . "\n";
    }

} catch (Exception $e) {
    echo "Erreur: " . $e->getMessage() . "\n";
}
```

---

## ⚠️ En cas d'erreur 403 (Forbidden)

Si vous obtenez une erreur 403, c'est que YouTube bloque la requête. Solutions:

### Solution 1: Lancer depuis votre machine locale

L'outil fonctionne mieux depuis:
- Votre ordinateur personnel (pas un serveur)
- Une connexion Internet résidentielle
- Derrière un VPN résidentiel

### Solution 2: Utiliser yt-dlp

```bash
# 1. Installer yt-dlp
pip install yt-dlp

# 2. Télécharger les sous-titres
yt-dlp --write-auto-sub --skip-download --sub-lang fr https://www.youtube.com/watch?v=VIDEO_ID

# 3. Cela créera un fichier .vtt
# 4. Utilisez le parser PHP pour le convertir:
```

Créez un fichier `parse-downloaded.php`:

```php
<?php
require_once 'TranscriptParser.php';
require_once 'TranscriptFormatter.php';

// Charger le fichier téléchargé
$xmlContent = file_get_contents('video.fr.vtt');

// Parser
$segments = TranscriptParser::parse($xmlContent);

// Convertir en différents formats
$srt = TranscriptFormatter::toSrt($segments);
file_put_contents('output.srt', $srt);

echo "Conversion terminée !\n";
```

### Solution 3: API YouTube officielle

Pour un usage en production, considérez l'API YouTube Data v3 (nécessite une clé API Google).

---

## 📁 Structure des dossiers

```
youtube-subtitle-extractor-php/
├── downloads/          # Fichiers extraits (web + CLI)
├── output/            # Fichiers de test
├── index.php          # Interface web
├── extract-cli.php    # CLI interactif
├── *.php              # Classes PHP
└── README.md          # Documentation
```

---

## 🚀 Exemples de cas d'usage

### Extraire des notes de cours YouTube

```bash
php extract-cli.php https://www.youtube.com/watch?v=COURS_VIDEO fr txt
```

### Créer des sous-titres SRT pour une vidéo

```bash
php extract-cli.php VIDEO_ID en srt
```

### Analyser le contenu d'une vidéo (JSON)

```bash
php extract-cli.php VIDEO_ID fr json
# Puis analysez le JSON avec votre outil préféré
```

### Rechercher des mots-clés dans des vidéos

```php
$extractor = new YouTubeSubtitleExtractor('VIDEO_ID');
$extractor->extract();
$results = $extractor->search('intelligence artificielle');
// Affiche tous les passages mentionnant "intelligence artificielle"
```

---

## 💡 Conseils

1. **Testez d'abord avec l'interface web** pour vous familiariser
2. **Utilisez le CLI pour automatiser** l'extraction de multiples vidéos
3. **Activez les logs** (`setLogLevel('DEBUG')`) pour comprendre ce qui se passe
4. **Vérifiez les langues disponibles** dans l'interface web avant de choisir
5. **Le format SRT** est idéal pour créer des sous-titres pour vos propres vidéos

---

## 📞 Support

En cas de problème:
1. Consultez `LIMITATIONS.md`
2. Vérifiez que la vidéo a bien des sous-titres sur YouTube
3. Essayez une autre vidéo publique connue (TED talks par exemple)
4. Testez depuis votre machine locale plutôt qu'un serveur

---

Amusez-vous bien ! 🎬✨
