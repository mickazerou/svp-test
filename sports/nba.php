<?php
/**
 * Page NBA - Billets NBA à New York
 * Design optimisé pour la confiance et la conversion
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Achetez vos billets NBA pour les matchs à New York. Brooklyn Nets et New York Knicks. Billets garantis, livraison instantanée.">
    <title>Billets NBA New York - Knicks & Nets | NewYorkBillets.fr</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #1d428a;
            --primary-dark: #152e61;
            --secondary: #c8102e;
            --accent: #fdb927;
            --success: #10b981;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
            --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
            --shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
            --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--gray-50);
            color: var(--gray-800);
            line-height: 1.6;
        }

        /* Header / Navigation */
        .header {
            background: white;
            border-bottom: 1px solid var(--gray-200);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 70px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--primary);
            font-weight: 800;
            font-size: 1.4em;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: var(--primary);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
        }

        .nav-links {
            display: flex;
            gap: 30px;
            list-style: none;
        }

        .nav-links a {
            color: var(--gray-600);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .nav-contact {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .phone-number {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--gray-700);
            font-weight: 600;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 15px;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
        }

        .btn-secondary {
            background: var(--secondary);
            color: white;
        }

        .btn-secondary:hover {
            background: #a50d26;
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
        }

        .btn-outline:hover {
            background: var(--primary);
            color: white;
        }

        /* Trust Bar */
        .trust-bar {
            background: var(--gray-900);
            color: white;
            padding: 10px 0;
        }

        .trust-bar-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: center;
            gap: 40px;
            flex-wrap: wrap;
        }

        .trust-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 500;
        }

        .trust-icon {
            color: var(--success);
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Ccircle cx='30' cy='30' r='30'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            opacity: 0.5;
        }

        .hero-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 80px 20px;
            position: relative;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .hero-content {
            color: white;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.15);
            padding: 8px 16px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 24px;
            backdrop-filter: blur(10px);
        }

        .hero h1 {
            font-size: 3.2em;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 24px;
        }

        .hero-subtitle {
            font-size: 1.2em;
            opacity: 0.9;
            margin-bottom: 32px;
            line-height: 1.7;
        }

        .hero-cta {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
        }

        .hero-cta .btn {
            padding: 16px 32px;
            font-size: 16px;
        }

        .hero-stats {
            display: flex;
            gap: 40px;
            margin-top: 48px;
            padding-top: 32px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
        }

        .hero-stat {
            text-align: left;
        }

        .hero-stat-value {
            font-size: 2em;
            font-weight: 800;
            color: var(--accent);
        }

        .hero-stat-label {
            font-size: 14px;
            opacity: 0.8;
        }

        .hero-image {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .hero-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: var(--shadow-xl);
            max-width: 400px;
            width: 100%;
        }

        .hero-card-header {
            text-align: center;
            margin-bottom: 24px;
        }

        .hero-card-title {
            color: var(--gray-900);
            font-size: 1.4em;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .hero-card-subtitle {
            color: var(--gray-600);
            font-size: 14px;
        }

        /* Teams Section */
        .section {
            padding: 80px 0;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .section-header {
            text-align: center;
            margin-bottom: 48px;
        }

        .section-tag {
            display: inline-block;
            background: var(--primary);
            color: white;
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 16px;
        }

        .section-title {
            font-size: 2.4em;
            font-weight: 800;
            color: var(--gray-900);
            margin-bottom: 16px;
        }

        .section-subtitle {
            font-size: 1.1em;
            color: var(--gray-600);
            max-width: 600px;
            margin: 0 auto;
        }

        .teams-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
        }

        .team-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: all 0.3s;
            border: 1px solid var(--gray-200);
        }

        .team-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-xl);
        }

        .team-header {
            padding: 32px;
            color: white;
            position: relative;
        }

        .team-header.knicks {
            background: linear-gradient(135deg, #006bb6 0%, #f58426 100%);
        }

        .team-header.nets {
            background: linear-gradient(135deg, #000000 0%, #333333 100%);
        }

        .team-logo {
            font-size: 48px;
            margin-bottom: 16px;
        }

        .team-name {
            font-size: 1.8em;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .team-arena {
            font-size: 14px;
            opacity: 0.9;
        }

        .team-body {
            padding: 24px 32px;
        }

        .team-info {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .team-info-item {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--gray-600);
            font-size: 14px;
        }

        .team-info-icon {
            width: 20px;
            color: var(--primary);
        }

        .team-price {
            display: flex;
            align-items: baseline;
            gap: 8px;
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid var(--gray-200);
        }

        .price-label {
            font-size: 14px;
            color: var(--gray-600);
        }

        .price-value {
            font-size: 1.8em;
            font-weight: 800;
            color: var(--primary);
        }

        .team-cta {
            padding: 0 32px 32px;
        }

        .team-cta .btn {
            width: 100%;
        }

        /* Matches Section */
        .matches-section {
            background: white;
        }

        .matches-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .match-card {
            display: grid;
            grid-template-columns: 1fr auto 1fr auto;
            gap: 24px;
            align-items: center;
            background: var(--gray-50);
            border: 1px solid var(--gray-200);
            border-radius: 12px;
            padding: 24px;
            transition: all 0.2s;
        }

        .match-card:hover {
            border-color: var(--primary);
            box-shadow: var(--shadow-md);
        }

        .match-teams {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .match-team-logo {
            width: 48px;
            height: 48px;
            background: white;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            box-shadow: var(--shadow-sm);
        }

        .match-team-info {
            display: flex;
            flex-direction: column;
        }

        .match-team-name {
            font-weight: 700;
            color: var(--gray-900);
        }

        .match-team-record {
            font-size: 13px;
            color: var(--gray-500);
        }

        .match-vs {
            font-weight: 700;
            color: var(--gray-400);
            font-size: 14px;
        }

        .match-info {
            text-align: center;
        }

        .match-date {
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: 4px;
        }

        .match-venue {
            font-size: 13px;
            color: var(--gray-500);
        }

        .match-price {
            text-align: right;
        }

        .match-price-value {
            font-size: 1.4em;
            font-weight: 800;
            color: var(--primary);
        }

        .match-price-label {
            font-size: 12px;
            color: var(--gray-500);
        }

        /* Guarantees Section */
        .guarantees {
            background: linear-gradient(135deg, var(--gray-900) 0%, var(--gray-800) 100%);
            color: white;
        }

        .guarantees-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
        }

        .guarantee-card {
            text-align: center;
            padding: 32px 24px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .guarantee-icon {
            width: 64px;
            height: 64px;
            background: var(--primary);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 28px;
        }

        .guarantee-title {
            font-size: 1.1em;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .guarantee-text {
            font-size: 14px;
            opacity: 0.8;
            line-height: 1.6;
        }

        /* Testimonials */
        .testimonials {
            background: var(--gray-50);
        }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .testimonial-card {
            background: white;
            border-radius: 16px;
            padding: 32px;
            box-shadow: var(--shadow);
            border: 1px solid var(--gray-200);
        }

        .testimonial-rating {
            display: flex;
            gap: 4px;
            margin-bottom: 16px;
            color: var(--accent);
            font-size: 18px;
        }

        .testimonial-text {
            color: var(--gray-700);
            margin-bottom: 24px;
            line-height: 1.7;
            font-style: italic;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .testimonial-avatar {
            width: 48px;
            height: 48px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 18px;
        }

        .testimonial-name {
            font-weight: 600;
            color: var(--gray-900);
        }

        .testimonial-info {
            font-size: 13px;
            color: var(--gray-500);
        }

        .testimonial-verified {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 12px;
            color: var(--success);
            margin-top: 4px;
        }

        /* FAQ Section */
        .faq-section {
            background: white;
        }

        .faq-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
        }

        .faq-item {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 24px;
            border: 1px solid var(--gray-200);
        }

        .faq-question {
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: 12px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .faq-icon {
            color: var(--primary);
            font-weight: 800;
        }

        .faq-answer {
            color: var(--gray-600);
            line-height: 1.7;
            padding-left: 28px;
        }

        /* CTA Section */
        .cta-section {
            background: var(--primary);
            color: white;
            text-align: center;
        }

        .cta-content {
            max-width: 700px;
            margin: 0 auto;
        }

        .cta-title {
            font-size: 2.4em;
            font-weight: 800;
            margin-bottom: 16px;
        }

        .cta-text {
            font-size: 1.1em;
            opacity: 0.9;
            margin-bottom: 32px;
        }

        .cta-buttons {
            display: flex;
            justify-content: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .cta-buttons .btn {
            padding: 16px 32px;
            font-size: 16px;
        }

        .btn-white {
            background: white;
            color: var(--primary);
        }

        .btn-white:hover {
            background: var(--gray-100);
        }

        /* Footer */
        .footer {
            background: var(--gray-900);
            color: white;
            padding: 60px 0 30px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-brand {
            max-width: 300px;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            font-weight: 800;
            font-size: 1.4em;
            margin-bottom: 16px;
        }

        .footer-logo-icon {
            width: 40px;
            height: 40px;
            background: var(--primary);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .footer-description {
            color: var(--gray-400);
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .footer-title {
            font-weight: 700;
            margin-bottom: 20px;
            color: white;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: var(--gray-400);
            text-decoration: none;
            font-size: 14px;
            transition: color 0.2s;
        }

        .footer-links a:hover {
            color: white;
        }

        .payment-methods {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 20px;
        }

        .payment-icon {
            background: white;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            color: var(--gray-700);
        }

        .footer-bottom {
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .footer-copyright {
            color: var(--gray-500);
            font-size: 14px;
        }

        .footer-badges {
            display: flex;
            gap: 16px;
            align-items: center;
        }

        .security-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.1);
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 13px;
            color: var(--gray-300);
        }

        .security-badge-icon {
            color: var(--success);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .hero-container {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .hero-stats {
                justify-content: center;
            }

            .hero-cta {
                justify-content: center;
            }

            .hero-image {
                order: -1;
            }

            .teams-grid {
                grid-template-columns: 1fr;
            }

            .guarantees-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .testimonials-grid {
                grid-template-columns: 1fr;
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }

            .hero h1 {
                font-size: 2em;
            }

            .hero-container {
                padding: 40px 20px;
            }

            .section {
                padding: 50px 0;
            }

            .section-title {
                font-size: 1.8em;
            }

            .match-card {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 16px;
            }

            .match-teams {
                flex-direction: column;
            }

            .match-price {
                text-align: center;
            }

            .guarantees-grid {
                grid-template-columns: 1fr;
            }

            .faq-grid {
                grid-template-columns: 1fr;
            }

            .footer-grid {
                grid-template-columns: 1fr;
            }

            .footer-bottom {
                flex-direction: column;
                text-align: center;
            }

            .trust-bar-content {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>
</head>
<body>
    <!-- Trust Bar -->
    <div class="trust-bar">
        <div class="trust-bar-content">
            <div class="trust-item">
                <span class="trust-icon">&#10003;</span>
                <span>Billets 100% Garantis</span>
            </div>
            <div class="trust-item">
                <span class="trust-icon">&#10003;</span>
                <span>Livraison instantanée par email</span>
            </div>
            <div class="trust-item">
                <span class="trust-icon">&#10003;</span>
                <span>Paiement sécurisé SSL</span>
            </div>
            <div class="trust-item">
                <span class="trust-icon">&#10003;</span>
                <span>Service client 7j/7</span>
            </div>
        </div>
    </div>

    <!-- Header -->
    <header class="header">
        <nav class="nav-container">
            <a href="/" class="logo">
                <div class="logo-icon">NY</div>
                <span>NewYorkBillets</span>
            </a>

            <ul class="nav-links">
                <li><a href="/sports/nba">NBA</a></li>
                <li><a href="/sports/nhl">NHL</a></li>
                <li><a href="/sports/nfl">NFL</a></li>
                <li><a href="/spectacles">Spectacles</a></li>
                <li><a href="/concerts">Concerts</a></li>
            </ul>

            <div class="nav-contact">
                <div class="phone-number">
                    <span>&#9742;</span>
                    <span>01 84 88 XX XX</span>
                </div>
                <a href="#billets" class="btn btn-primary">Voir les billets</a>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-container">
            <div class="hero-content">
                <div class="hero-badge">
                    <span>&#127936;</span>
                    <span>Saison NBA 2024-2025</span>
                </div>

                <h1>Vivez un match NBA à New York</h1>

                <p class="hero-subtitle">
                    Assistez aux matchs des New York Knicks au Madison Square Garden
                    ou des Brooklyn Nets au Barclays Center. Billets officiels garantis,
                    livraison instantanée.
                </p>

                <div class="hero-cta">
                    <a href="#billets" class="btn btn-secondary">Voir tous les matchs</a>
                    <a href="#equipes" class="btn btn-outline" style="border-color: white; color: white;">Découvrir les équipes</a>
                </div>

                <div class="hero-stats">
                    <div class="hero-stat">
                        <div class="hero-stat-value">15 000+</div>
                        <div class="hero-stat-label">Clients satisfaits</div>
                    </div>
                    <div class="hero-stat">
                        <div class="hero-stat-value">4.9/5</div>
                        <div class="hero-stat-label">Note moyenne</div>
                    </div>
                    <div class="hero-stat">
                        <div class="hero-stat-value">100%</div>
                        <div class="hero-stat-label">Billets garantis</div>
                    </div>
                </div>
            </div>

            <div class="hero-image">
                <div class="hero-card">
                    <div class="hero-card-header">
                        <div class="hero-card-title">Prochain match</div>
                        <div class="hero-card-subtitle">Places disponibles</div>
                    </div>
                    <div style="text-align: center; padding: 20px 0;">
                        <div style="font-size: 48px; margin-bottom: 16px;">&#127936;</div>
                        <div style="font-weight: 700; font-size: 1.2em; color: var(--gray-900); margin-bottom: 8px;">
                            Knicks vs Lakers
                        </div>
                        <div style="color: var(--gray-600); font-size: 14px; margin-bottom: 16px;">
                            Madison Square Garden
                        </div>
                        <div style="background: var(--gray-100); padding: 12px; border-radius: 8px; margin-bottom: 20px;">
                            <div style="font-weight: 700; color: var(--gray-900);">Samedi 25 Janvier 2025</div>
                            <div style="font-size: 13px; color: var(--gray-600);">20h00 - Heure locale</div>
                        </div>
                        <div style="color: var(--primary); font-weight: 800; font-size: 1.4em; margin-bottom: 16px;">
                            À partir de 89€
                        </div>
                        <a href="#billets" class="btn btn-primary" style="width: 100%;">Réserver maintenant</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Teams Section -->
    <section class="section" id="equipes">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Équipes</span>
                <h2 class="section-title">Les équipes NBA de New York</h2>
                <p class="section-subtitle">
                    Deux franchises légendaires vous attendent dans la capitale du monde
                </p>
            </div>

            <div class="teams-grid">
                <div class="team-card">
                    <div class="team-header knicks">
                        <div class="team-logo">&#127936;</div>
                        <h3 class="team-name">New York Knicks</h3>
                        <div class="team-arena">Madison Square Garden</div>
                    </div>
                    <div class="team-body">
                        <div class="team-info">
                            <div class="team-info-item">
                                <span class="team-info-icon">&#128205;</span>
                                <span>4 Pennsylvania Plaza, Manhattan</span>
                            </div>
                            <div class="team-info-item">
                                <span class="team-info-icon">&#128101;</span>
                                <span>Capacité : 19 812 places</span>
                            </div>
                            <div class="team-info-item">
                                <span class="team-info-icon">&#127942;</span>
                                <span>Fondé en 1946 - 2 titres NBA</span>
                            </div>
                        </div>
                        <div class="team-price">
                            <span class="price-label">À partir de</span>
                            <span class="price-value">89€</span>
                        </div>
                    </div>
                    <div class="team-cta">
                        <a href="#billets-knicks" class="btn btn-primary">Voir les matchs Knicks</a>
                    </div>
                </div>

                <div class="team-card">
                    <div class="team-header nets">
                        <div class="team-logo">&#127936;</div>
                        <h3 class="team-name">Brooklyn Nets</h3>
                        <div class="team-arena">Barclays Center</div>
                    </div>
                    <div class="team-body">
                        <div class="team-info">
                            <div class="team-info-item">
                                <span class="team-info-icon">&#128205;</span>
                                <span>620 Atlantic Avenue, Brooklyn</span>
                            </div>
                            <div class="team-info-item">
                                <span class="team-info-icon">&#128101;</span>
                                <span>Capacité : 17 732 places</span>
                            </div>
                            <div class="team-info-item">
                                <span class="team-info-icon">&#127942;</span>
                                <span>Fondé en 1967 - 2 titres ABA</span>
                            </div>
                        </div>
                        <div class="team-price">
                            <span class="price-label">À partir de</span>
                            <span class="price-value">69€</span>
                        </div>
                    </div>
                    <div class="team-cta">
                        <a href="#billets-nets" class="btn btn-primary">Voir les matchs Nets</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Matches Section -->
    <section class="section matches-section" id="billets">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Matchs à venir</span>
                <h2 class="section-title">Prochains matchs NBA à New York</h2>
                <p class="section-subtitle">
                    Réservez vos places pour les prochaines rencontres
                </p>
            </div>

            <div class="matches-list">
                <div class="match-card">
                    <div class="match-teams">
                        <div class="match-team-logo">&#127936;</div>
                        <div class="match-team-info">
                            <span class="match-team-name">New York Knicks</span>
                            <span class="match-team-record">Domicile</span>
                        </div>
                    </div>
                    <span class="match-vs">VS</span>
                    <div class="match-teams">
                        <div class="match-team-logo">&#127936;</div>
                        <div class="match-team-info">
                            <span class="match-team-name">Los Angeles Lakers</span>
                            <span class="match-team-record">Extérieur</span>
                        </div>
                    </div>
                    <div class="match-info">
                        <div class="match-date">Sam. 25 Jan 2025</div>
                        <div class="match-venue">Madison Square Garden</div>
                    </div>
                    <div class="match-price">
                        <div class="match-price-value">89€</div>
                        <div class="match-price-label">à partir de</div>
                    </div>
                    <a href="#" class="btn btn-primary">Réserver</a>
                </div>

                <div class="match-card">
                    <div class="match-teams">
                        <div class="match-team-logo">&#127936;</div>
                        <div class="match-team-info">
                            <span class="match-team-name">Brooklyn Nets</span>
                            <span class="match-team-record">Domicile</span>
                        </div>
                    </div>
                    <span class="match-vs">VS</span>
                    <div class="match-teams">
                        <div class="match-team-logo">&#127936;</div>
                        <div class="match-team-info">
                            <span class="match-team-name">Boston Celtics</span>
                            <span class="match-team-record">Extérieur</span>
                        </div>
                    </div>
                    <div class="match-info">
                        <div class="match-date">Dim. 26 Jan 2025</div>
                        <div class="match-venue">Barclays Center</div>
                    </div>
                    <div class="match-price">
                        <div class="match-price-value">79€</div>
                        <div class="match-price-label">à partir de</div>
                    </div>
                    <a href="#" class="btn btn-primary">Réserver</a>
                </div>

                <div class="match-card">
                    <div class="match-teams">
                        <div class="match-team-logo">&#127936;</div>
                        <div class="match-team-info">
                            <span class="match-team-name">New York Knicks</span>
                            <span class="match-team-record">Domicile</span>
                        </div>
                    </div>
                    <span class="match-vs">VS</span>
                    <div class="match-teams">
                        <div class="match-team-logo">&#127936;</div>
                        <div class="match-team-info">
                            <span class="match-team-name">Miami Heat</span>
                            <span class="match-team-record">Extérieur</span>
                        </div>
                    </div>
                    <div class="match-info">
                        <div class="match-date">Mer. 29 Jan 2025</div>
                        <div class="match-venue">Madison Square Garden</div>
                    </div>
                    <div class="match-price">
                        <div class="match-price-value">95€</div>
                        <div class="match-price-label">à partir de</div>
                    </div>
                    <a href="#" class="btn btn-primary">Réserver</a>
                </div>

                <div class="match-card">
                    <div class="match-teams">
                        <div class="match-team-logo">&#127936;</div>
                        <div class="match-team-info">
                            <span class="match-team-name">Brooklyn Nets</span>
                            <span class="match-team-record">Domicile</span>
                        </div>
                    </div>
                    <span class="match-vs">VS</span>
                    <div class="match-teams">
                        <div class="match-team-logo">&#127936;</div>
                        <div class="match-team-info">
                            <span class="match-team-name">Golden State Warriors</span>
                            <span class="match-team-record">Extérieur</span>
                        </div>
                    </div>
                    <div class="match-info">
                        <div class="match-date">Ven. 31 Jan 2025</div>
                        <div class="match-venue">Barclays Center</div>
                    </div>
                    <div class="match-price">
                        <div class="match-price-value">85€</div>
                        <div class="match-price-label">à partir de</div>
                    </div>
                    <a href="#" class="btn btn-primary">Réserver</a>
                </div>
            </div>

            <div style="text-align: center; margin-top: 40px;">
                <a href="#" class="btn btn-outline">Voir tous les matchs</a>
            </div>
        </div>
    </section>

    <!-- Guarantees Section -->
    <section class="section guarantees">
        <div class="container">
            <div class="section-header">
                <span class="section-tag" style="background: var(--accent); color: var(--gray-900);">Nos garanties</span>
                <h2 class="section-title" style="color: white;">Achetez en toute confiance</h2>
                <p class="section-subtitle" style="color: var(--gray-400);">
                    Nous nous engageons à vous offrir une expérience d'achat sécurisée et sans souci
                </p>
            </div>

            <div class="guarantees-grid">
                <div class="guarantee-card">
                    <div class="guarantee-icon">&#128274;</div>
                    <h3 class="guarantee-title">Paiement 100% Sécurisé</h3>
                    <p class="guarantee-text">
                        Cryptage SSL 256 bits. Paiement par carte bancaire, PayPal ou virement. Vos données sont protégées.
                    </p>
                </div>

                <div class="guarantee-card">
                    <div class="guarantee-icon">&#9989;</div>
                    <h3 class="guarantee-title">Billets Garantis</h3>
                    <p class="guarantee-text">
                        Tous nos billets sont authentiques et valides. Remboursement intégral en cas de problème.
                    </p>
                </div>

                <div class="guarantee-card">
                    <div class="guarantee-icon">&#9889;</div>
                    <h3 class="guarantee-title">Livraison Instantanée</h3>
                    <p class="guarantee-text">
                        Recevez vos billets électroniques par email immédiatement après votre achat.
                    </p>
                </div>

                <div class="guarantee-card">
                    <div class="guarantee-icon">&#128222;</div>
                    <h3 class="guarantee-title">Service Client 7j/7</h3>
                    <p class="guarantee-text">
                        Notre équipe française est disponible par téléphone et email pour vous accompagner.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="section testimonials">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">Avis clients</span>
                <h2 class="section-title">Ils ont vécu l'expérience NBA</h2>
                <p class="section-subtitle">
                    Plus de 15 000 clients nous font confiance
                </p>
            </div>

            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="testimonial-rating">
                        &#9733;&#9733;&#9733;&#9733;&#9733;
                    </div>
                    <p class="testimonial-text">
                        "Expérience incroyable au Madison Square Garden ! Les billets étaient parfaits,
                        reçus instantanément. Le match Knicks-Lakers restera gravé dans ma mémoire."
                    </p>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">PD</div>
                        <div>
                            <div class="testimonial-name">Pierre D.</div>
                            <div class="testimonial-info">Match Knicks vs Lakers - Janvier 2025</div>
                            <div class="testimonial-verified">
                                <span>&#10003;</span> Achat vérifié
                            </div>
                        </div>
                    </div>
                </div>

                <div class="testimonial-card">
                    <div class="testimonial-rating">
                        &#9733;&#9733;&#9733;&#9733;&#9733;
                    </div>
                    <p class="testimonial-text">
                        "Service impeccable du début à la fin. J'avais une question sur mes places,
                        le service client a répondu en moins de 2 heures. Je recommande vivement !"
                    </p>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">SM</div>
                        <div>
                            <div class="testimonial-name">Sophie M.</div>
                            <div class="testimonial-info">Match Nets vs Celtics - Décembre 2024</div>
                            <div class="testimonial-verified">
                                <span>&#10003;</span> Achat vérifié
                            </div>
                        </div>
                    </div>
                </div>

                <div class="testimonial-card">
                    <div class="testimonial-rating">
                        &#9733;&#9733;&#9733;&#9733;&#9733;
                    </div>
                    <p class="testimonial-text">
                        "Deuxième fois que je commande chez NewYorkBillets. Toujours au top !
                        Les prix sont corrects et la livraison instantanée est vraiment pratique."
                    </p>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">JL</div>
                        <div>
                            <div class="testimonial-name">Julien L.</div>
                            <div class="testimonial-info">Match Knicks vs Heat - Novembre 2024</div>
                            <div class="testimonial-verified">
                                <span>&#10003;</span> Achat vérifié
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div style="text-align: center; margin-top: 40px;">
                <div style="display: inline-flex; align-items: center; gap: 16px; background: white; padding: 16px 32px; border-radius: 12px; box-shadow: var(--shadow);">
                    <div style="display: flex; gap: 4px; color: var(--accent); font-size: 24px;">
                        &#9733;&#9733;&#9733;&#9733;&#9733;
                    </div>
                    <div>
                        <div style="font-weight: 700; color: var(--gray-900);">4.9/5 basé sur 2,847 avis</div>
                        <div style="font-size: 13px; color: var(--gray-500);">Avis vérifiés par Trustpilot</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="section faq-section">
        <div class="container">
            <div class="section-header">
                <span class="section-tag">FAQ</span>
                <h2 class="section-title">Questions fréquentes</h2>
                <p class="section-subtitle">
                    Tout ce que vous devez savoir avant d'acheter
                </p>
            </div>

            <div class="faq-grid">
                <div class="faq-item">
                    <div class="faq-question">
                        <span class="faq-icon">Q</span>
                        <span>Comment recevoir mes billets ?</span>
                    </div>
                    <p class="faq-answer">
                        Vos billets électroniques (e-tickets) sont envoyés instantanément par email après
                        validation de votre paiement. Vous pouvez les imprimer ou les présenter sur votre smartphone.
                    </p>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span class="faq-icon">Q</span>
                        <span>Les billets sont-ils garantis authentiques ?</span>
                    </div>
                    <p class="faq-answer">
                        Oui, tous nos billets sont 100% authentiques et valides. Nous travaillons uniquement
                        avec des partenaires officiels. En cas de problème, vous êtes intégralement remboursé.
                    </p>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span class="faq-icon">Q</span>
                        <span>Puis-je choisir mes places ?</span>
                    </div>
                    <p class="faq-answer">
                        Lors de la réservation, vous pouvez sélectionner votre catégorie de places.
                        Les places exactes sont attribuées dans la catégorie choisie selon disponibilité.
                    </p>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span class="faq-icon">Q</span>
                        <span>Quels modes de paiement acceptez-vous ?</span>
                    </div>
                    <p class="faq-answer">
                        Nous acceptons Visa, Mastercard, American Express, PayPal et les virements bancaires.
                        Tous les paiements sont sécurisés par cryptage SSL 256 bits.
                    </p>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span class="faq-icon">Q</span>
                        <span>Que se passe-t-il si le match est annulé ?</span>
                    </div>
                    <p class="faq-answer">
                        En cas d'annulation du match, vous êtes intégralement remboursé sous 14 jours ouvrés.
                        Si le match est reporté, vos billets restent valables pour la nouvelle date.
                    </p>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span class="faq-icon">Q</span>
                        <span>Comment contacter le service client ?</span>
                    </div>
                    <p class="faq-answer">
                        Notre équipe française est disponible 7j/7 par téléphone au 01 84 88 XX XX
                        ou par email à contact@newyorkbillets.fr. Réponse garantie sous 24h.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section cta-section">
        <div class="container">
            <div class="cta-content">
                <h2 class="cta-title">Prêt à vivre l'expérience NBA ?</h2>
                <p class="cta-text">
                    Réservez maintenant vos billets et vivez un moment inoubliable
                    dans les plus belles arenas de New York.
                </p>
                <div class="cta-buttons">
                    <a href="#billets" class="btn btn-white">Voir les matchs disponibles</a>
                    <a href="tel:0184880000" class="btn btn-outline" style="border-color: white; color: white;">
                        Appeler le 01 84 88 XX XX
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <div class="footer-logo">
                        <div class="footer-logo-icon">NY</div>
                        <span>NewYorkBillets</span>
                    </div>
                    <p class="footer-description">
                        Votre spécialiste français pour les billets de spectacles,
                        concerts et événements sportifs à New York depuis 2015.
                    </p>
                    <div class="payment-methods">
                        <span class="payment-icon">VISA</span>
                        <span class="payment-icon">Mastercard</span>
                        <span class="payment-icon">PayPal</span>
                        <span class="payment-icon">Amex</span>
                    </div>
                </div>

                <div>
                    <h4 class="footer-title">Sports</h4>
                    <ul class="footer-links">
                        <li><a href="/sports/nba">NBA Basketball</a></li>
                        <li><a href="/sports/nhl">NHL Hockey</a></li>
                        <li><a href="/sports/nfl">NFL Football</a></li>
                        <li><a href="/sports/mlb">MLB Baseball</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="footer-title">Informations</h4>
                    <ul class="footer-links">
                        <li><a href="/qui-sommes-nous">Qui sommes-nous</a></li>
                        <li><a href="/faq">FAQ</a></li>
                        <li><a href="/contact">Contact</a></li>
                        <li><a href="/blog">Blog New York</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="footer-title">Légal</h4>
                    <ul class="footer-links">
                        <li><a href="/cgv">Conditions de vente</a></li>
                        <li><a href="/mentions-legales">Mentions légales</a></li>
                        <li><a href="/confidentialite">Politique de confidentialité</a></li>
                        <li><a href="/cookies">Gestion des cookies</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="footer-copyright">
                    &copy; 2025 NewYorkBillets.fr - Tous droits réservés - SIRET : XXX XXX XXX XXXXX
                </div>
                <div class="footer-badges">
                    <div class="security-badge">
                        <span class="security-badge-icon">&#128274;</span>
                        <span>SSL Sécurisé</span>
                    </div>
                    <div class="security-badge">
                        <span class="security-badge-icon">&#9989;</span>
                        <span>Paiement 3D Secure</span>
                    </div>
                    <div class="security-badge">
                        <span class="security-badge-icon">&#9989;</span>
                        <span>Trustpilot 4.9/5</span>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
