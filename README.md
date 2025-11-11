# YouTube Subtitle Extractor (PHP)

Un outil PHP puissant et modulaire pour extraire automatiquement les sous-titres de vidéos YouTube. Inspiré par l'API Python `youtube-transcript-api`, cette version PHP offre la même fonctionnalité avec une architecture propre et beaucoup de logs pour le débogage.

## 🚀 Caractéristiques

- ✅ **Extraction automatique** des sous-titres YouTube (générés automatiquement ou manuels)
- ✅ **Support multilingue** avec système de priorités
- ✅ **Multiples formats d'export** : JSON, SRT, VTT, TXT, CSV
- ✅ **Architecture modulaire** : une fonctionnalité par fichier
- ✅ **Logs détaillés** pour suivre chaque étape du processus
- ✅ **Aucune dépendance externe** (seulement cURL intégré à PHP)
- ✅ **Pas de clé API nécessaire**
- ✅ **Statistiques détaillées** sur les transcriptions
- ✅ **Fonction de recherche** dans les sous-titres
- ✅ **Préservation des timestamps** et durées

## 📋 Prérequis

- PHP 7.4 ou supérieur
- Extension cURL activée
- Extension SimpleXML activée

## 🏗️ Architecture

Le projet est organisé en modules indépendants :

```
📁 youtube-subtitle-extractor-php/
├── 📄 Logger.php                      # Utilitaire de logging coloré
├── 📄 VideoIdExtractor.php            # Extraction d'ID vidéo depuis URLs
├── 📄 LanguageSelector.php            # Gestion de sélection de langue
├── 📄 TranscriptFetcher.php           # Récupération des sous-titres depuis YouTube
├── 📄 TranscriptParser.php            # Parsing XML des sous-titres
├── 📄 TranscriptFormatter.php         # Formatage en différents formats
├── 📄 YouTubeSubtitleExtractor.php    # Classe principale orchestrateur
├── 📄 example.php                     # Exemples d'utilisation
└── 📄 README.md                       # Documentation
```

## 🎯 Installation

Aucune installation requise ! Clonez simplement le repository et utilisez les fichiers PHP :

```bash
git clone https://github.com/votre-repo/youtube-subtitle-extractor-php.git
cd youtube-subtitle-extractor-php
```

## 💡 Utilisation

### Exemple basique

```php
<?php
require_once 'YouTubeSubtitleExtractor.php';

// Créer l'extracteur avec une URL YouTube
$extractor = new YouTubeSubtitleExtractor('https://www.youtube.com/watch?v=dQw4w9WgXcQ');

// Extraire les sous-titres
$extractor->extract();

// Obtenir le texte complet
$fullText = $extractor->getFullText();
echo $fullText;
```

### Exemple avec sélection de langue

```php
<?php
require_once 'YouTubeSubtitleExtractor.php';

// Préférences de langue : français en priorité, puis anglais
$preferredLanguages = ['fr', 'en'];

$extractor = new YouTubeSubtitleExtractor(
    'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
    $preferredLanguages
);

$extractor->extract();

// Voir quelle langue a été sélectionnée
$selectedLang = $extractor->getSelectedLanguage();
echo "Langue sélectionnée : " . $selectedLang['name'] . "\n";
```

### Export vers différents formats

```php
<?php
require_once 'YouTubeSubtitleExtractor.php';

$extractor = new YouTubeSubtitleExtractor('VIDEO_URL');
$extractor->extract();

// Export JSON
$extractor->saveToFile('output/subtitles.json', 'json');

// Export SRT (format de sous-titres standard)
$extractor->saveToFile('output/subtitles.srt', 'srt');

// Export VTT (WebVTT)
$extractor->saveToFile('output/subtitles.vtt', 'vtt');

// Export texte brut
$extractor->saveToFile('output/subtitles.txt', 'text');

// Export CSV
$extractor->saveToFile('output/subtitles.csv', 'csv');
```

### Obtenir des segments avec timestamps

```php
<?php
require_once 'YouTubeSubtitleExtractor.php';

$extractor = new YouTubeSubtitleExtractor('VIDEO_URL');
$extractor->extract();

// Obtenir tous les segments
$segments = $extractor->getSegments();

foreach ($segments as $segment) {
    printf(
        "[%s] %s (durée: %.2fs)\n",
        TranscriptParser::formatTime($segment['start']),
        $segment['text'],
        $segment['duration']
    );
}
```

### Rechercher dans les sous-titres

```php
<?php
require_once 'YouTubeSubtitleExtractor.php';

$extractor = new YouTubeSubtitleExtractor('VIDEO_URL');
$extractor->extract();

// Rechercher un mot ou une phrase (insensible à la casse)
$results = $extractor->search('important', false);

foreach ($results as $result) {
    $segment = $result['segment'];
    echo "[" . TranscriptParser::formatTime($segment['start']) . "] ";
    echo $segment['text'] . "\n";
}
```

### Obtenir des statistiques

```php
<?php
require_once 'YouTubeSubtitleExtractor.php';

$extractor = new YouTubeSubtitleExtractor('VIDEO_URL');
$extractor->extract();

$stats = $extractor->getStatistics();

echo "Total segments : " . $stats['totalSegments'] . "\n";
echo "Durée totale : " . $stats['totalDuration'] . " secondes\n";
echo "Nombre de mots : " . $stats['totalWords'] . "\n";
echo "Nombre de caractères : " . $stats['totalCharacters'] . "\n";
```

### Extraction rapide (one-liner)

```php
<?php
require_once 'YouTubeSubtitleExtractor.php';

// Extraire en une seule ligne
$segments = YouTubeSubtitleExtractor::quickExtract(
    'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
    ['en']
);

echo "Nombre de segments : " . count($segments) . "\n";
```

## 🎨 Formats d'URL supportés

L'outil accepte différents formats d'URL YouTube :

```php
// URL standard
'https://www.youtube.com/watch?v=VIDEO_ID'

// URL courte
'https://youtu.be/VIDEO_ID'

// URL embed
'https://www.youtube.com/embed/VIDEO_ID'

// URL /v/
'https://www.youtube.com/v/VIDEO_ID'

// ID vidéo directement
'VIDEO_ID'
```

## 📊 Formats d'export

### JSON
```json
[
  {
    "text": "Hello world",
    "start": 0.0,
    "duration": 2.5,
    "end": 2.5
  },
  {
    "text": "This is a subtitle",
    "start": 2.5,
    "duration": 3.0,
    "end": 5.5
  }
]
```

### SRT (SubRip)
```
1
00:00:00,000 --> 00:00:02,500
Hello world

2
00:00:02,500 --> 00:00:05,500
This is a subtitle
```

### VTT (WebVTT)
```
WEBVTT

00:00:00.000 --> 00:00:02.500
Hello world

00:00:02.500 --> 00:00:05.500
This is a subtitle
```

### Texte brut
```
Hello world
This is a subtitle
...
```

### CSV
```csv
"Index","Start","End","Duration","Text"
"1","0.000","2.500","2.500","Hello world"
"2","2.500","5.500","3.000","This is a subtitle"
```

## 🎛️ Configuration du logging

```php
<?php
// Activer/désactiver les logs
YouTubeSubtitleExtractor::setLoggingEnabled(true);

// Définir le niveau de log : DEBUG, INFO, WARNING, ERROR
YouTubeSubtitleExtractor::setLogLevel('DEBUG');

// Pour une sortie minimale
YouTubeSubtitleExtractor::setLogLevel('ERROR');
```

## 🔍 Détails des modules

### Logger.php
Utilitaire de logging avec support de couleurs ANSI, niveaux de log, indentation, et formatage personnalisé.

### VideoIdExtractor.php
Extrait l'ID vidéo depuis différents formats d'URL YouTube et valide le format.

### LanguageSelector.php
Gère la sélection de langue avec système de priorités, normalisation des codes de langue et matching intelligent.

### TranscriptFetcher.php
Récupère les données de transcription depuis YouTube via requêtes HTTP cURL, sans API key nécessaire.

### TranscriptParser.php
Parse le XML des sous-titres YouTube et le transforme en structure de données PHP avec timestamps et durées.

### TranscriptFormatter.php
Formate les sous-titres dans différents formats de sortie : JSON, SRT, VTT, TXT, CSV.

### YouTubeSubtitleExtractor.php
Classe principale qui orchestre tous les modules et fournit une API simple et intuitive.

## 📝 Exemples complets

Consultez le fichier `example.php` pour 10 exemples détaillés couvrant tous les cas d'usage.

Pour exécuter les exemples :

```bash
php example.php
```

## ⚠️ Avertissements

### Légalité
- Respectez les conditions d'utilisation de YouTube
- Respectez les droits d'auteur des contenus
- Utilisez cet outil de manière raisonnable et éthique
- L'extraction de sous-titres publics est autorisée pour un usage personnel et éducatif

### Limitations
- Fonctionne uniquement avec les vidéos ayant des sous-titres disponibles
- Nécessite une connexion Internet active
- Les sous-titres doivent être activés sur la vidéo YouTube
- Certaines vidéos peuvent bloquer l'accès programmatique

## 🐛 Débogage

Si vous rencontrez des problèmes :

1. **Activez les logs détaillés** :
```php
YouTubeSubtitleExtractor::setLogLevel('DEBUG');
```

2. **Vérifiez que la vidéo a des sous-titres** en la consultant sur YouTube

3. **Testez avec une vidéo publique connue** pour avoir des sous-titres

4. **Vérifiez vos extensions PHP** :
```bash
php -m | grep curl
php -m | grep xml
```

## 🤝 Contribution

Les contributions sont les bienvenues ! N'hésitez pas à :

- Signaler des bugs
- Proposer de nouvelles fonctionnalités
- Améliorer la documentation
- Soumettre des pull requests

## 📜 Licence

Ce projet est sous licence MIT. Utilisez-le librement dans vos projets personnels et commerciaux.

## 🙏 Remerciements

Inspiré par la bibliothèque Python `youtube-transcript-api` créée par jdepoix.

## 📧 Support

Pour toute question ou problème, ouvrez une issue sur GitHub.

---

**Fait avec ❤️ en PHP**

*Ne ratez plus jamais les passages importants de vos vidéos YouTube préférées !*
