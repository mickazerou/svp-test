# Limitations et Solutions

## Problème 403 - Forbidden

### Description du problème

YouTube utilise des protections anti-bot qui peuvent bloquer les requêtes HTTP automatisées avec une erreur 403 (Forbidden). Cela se produit particulièrement dans certains environnements (serveurs, containers, etc.).

### Pourquoi ça arrive ?

YouTube détecte:
- Les requêtes provenant de data centers
- Les patterns de requêtes automatisées
- L'absence de cookies de session
- Les adresses IP suspectes

### Solutions possibles

#### Solution 1: Utiliser une bibliothèque avec cookies

YouTube nécessite parfois des cookies de session pour autoriser l'accès. Vous pouvez:

1. Utiliser un navigateur headless (Selenium, Puppeteer) pour obtenir une session valide
2. Extraire les cookies et les réutiliser dans vos requêtes

#### Solution 2: Utiliser un proxy résidentiel

Les proxies résidentiels permettent de faire les requêtes depuis des IP "normales" plutôt que des data centers.

#### Solution 3: API YouTube officielle

Pour un usage en production, considérez l'utilisation de l'API YouTube officielle:

```php
// Exemple avec l'API YouTube Data v3
// Nécessite une clé API Google
$apiKey = 'YOUR_API_KEY';
$videoId = '9bZkp7q19f0';
$url = "https://www.googleapis.com/youtube/v3/captions?videoId={$videoId}&key={$apiKey}";
```

**Note:** L'API officielle a des quotas mais est plus fiable.

#### Solution 4: Tester depuis un environnement local

Le code fonctionne mieux depuis:
- Une machine locale (pas un serveur)
- Une connexion résidentielle
- Derrière un VPN résidentiel

#### Solution 5: Approche alternative - ytdl-core ou yt-dlp

Utilisez des outils établis qui gèrent déjà ces problématiques:

```bash
# Installation de yt-dlp
pip install yt-dlp

# Extraction des sous-titres
yt-dlp --write-auto-sub --skip-download VIDEO_URL
```

Puis parsez les fichiers générés avec les classes PHP de ce projet.

### Workaround temporaire - Mode simulation

Pour tester l'architecture sans YouTube, vous pouvez créer un fichier XML de test:

```php
<?php
require_once 'TranscriptParser.php';
require_once 'TranscriptFormatter.php';

// XML de test simulant une réponse YouTube
$testXml = <<<XML
<?xml version="1.0" encoding="utf-8"?>
<transcript>
    <text start="0.0" dur="2.5">Hello world</text>
    <text start="2.5" dur="3.0">This is a test subtitle</text>
    <text start="5.5" dur="2.0">Testing the parser</text>
</transcript>
XML;

// Parser le XML
$segments = TranscriptParser::parse($testXml);

// Formatter en différents formats
$json = TranscriptFormatter::toJson($segments);
$srt = TranscriptFormatter::toSrt($segments);

echo $srt;
```

### État du projet

✅ **Architecture:** Complète et fonctionnelle
✅ **Parsing:** Fonctionne parfaitement
✅ **Formatage:** Tous les formats supportés
✅ **Logs:** Système complet et détaillé
⚠️ **Fetch YouTube:** Bloqué par protections anti-bot dans certains environnements

### Recommandations

Pour un usage en production:

1. **Court terme:** Utilisez yt-dlp pour télécharger les sous-titres, puis utilisez les classes PHP de ce projet pour les parser et formater
2. **Moyen terme:** Implémentez un système avec cookies de session et rotation de User-Agent
3. **Long terme:** Utilisez l'API YouTube officielle avec gestion des quotas

### Tests alternatifs

Pour tester l'architecture du projet sans YouTube:

```bash
# Créer un fichier XML de test
php test-parser-only.php
```

Ce fichier (à créer) testera uniquement les fonctionnalités de parsing et formatage qui sont indépendantes de YouTube.

## Contribuer

Si vous trouvez une solution fiable au problème 403, n'hésitez pas à contribuer !

Domaines de contribution possibles:
- Meilleure gestion des headers HTTP
- Système de cookies de session
- Détection et gestion des captchas
- Rotation de User-Agent
- Support de proxies

---

**Note:** Ce projet reste utile pour parser et formater des sous-titres YouTube une fois téléchargés par d'autres moyens (yt-dlp, API officielle, etc.).
