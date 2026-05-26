<?php

declare(strict_types=1);

return [
    'brand' => [
        'name' => "MG Family Boats",
        'signature' => 'Electric Lagoon Escape',
        'tagline' => 'Location de bateaux électriques à Marie-Galante.',
        'description' => 'Une expérience simple, familiale et lumineuse pour explorer la côte, profiter d\'une eau turquoise et naviguer au rythme des vacances.',
    ],
    'contact' => [
        'address' => 'Port de Saint-Louis, Marie-Galante',
        'email' => 'contact@mgfamilysboats.fr',
        'phone' => '+590 690 00 00 00',
        'whatsapp' => '+590 690 00 00 00',
        'hours' => 'Tous les jours, de 9h à 18h',
    ],
    'social' => [
        'instagram_url' => env('SOCIAL_INSTAGRAM_URL', 'https://www.instagram.com/mgfamilysboats'),
    ],
    'offer' => [
        'full_day_hours' => '09h30 - 16h00',
        'full_crew_price' => 300,
        'max_capacity' => 9,
        'permit_label' => 'Sans permis',
        'briefing_label' => 'Briefing inclus',
    ],
    'images' => [
        'home_hero' => 'images/site/saint-louis-bay.webp',
        'home_feature' => 'images/site/vieux-fort-aerial.webp',
        'boats_hero' => 'images/site/coracle-family.jpg',
        'about_hero' => 'images/site/anse-moustique.jpg',
        'contact_hero' => 'images/site/pontoon-beach.jpg',
        'reservation_hero' => 'images/site/lagoon-aerial.jpg',
        'reservation_side' => 'images/site/coracle-front.webp',
        'reservation_calendar' => 'images/site/reservation-calendar.webp',
        'footer_card' => 'images/site/mangrove-shore.jpeg',
    ],
    'seo' => [
        'og_image' => 'images/site/saint-louis-bay.webp',
        'theme_color' => '#0d4265',
    ],
    'experience_highlights' => [
        [
            'icon' => 'bi bi-lightning-charge',
            'title' => '100% électrique',
            'text' => 'Une navigation douce, silencieuse et agréable pour toute la famille.',
        ],
        [
            'icon' => 'bi bi-shield-check',
            'title' => 'Sans permis',
            'text' => 'Briefing clair, prise en main rassurante et départ serein depuis Saint-Louis.',
        ],
        [
            'icon' => 'bi bi-geo-alt',
            'title' => 'Marie-Galante',
            'text' => 'Des criques turquoise, des plages calmes et un décor carte postale.',
        ],
        [
            'icon' => 'bi bi-heart',
            'title' => 'Respect nature',
            'text' => 'Une sortie plus responsable pour profiter de la mer en douceur.',
        ],
    ],
    'home_story_points' => [
        'Des bateaux pensés pour les balades tranquilles, l\'apéro sur l\'eau et les souvenirs en famille.',
        'Une sortie soignée et accessible, inspirée des plus beaux lagons des Antilles.',
        'Un accueil humain avec conseils simples sur les zones de navigation, les meilleurs spots et la météo du jour.',
    ],
    'destination_gallery' => [
        [
            'title' => 'Anse Moustique',
            'text' => 'Une eau limpide et une plage sauvage pour ralentir vraiment.',
            'image' => 'images/site/anse-moustique.jpg',
        ],
        [
            'title' => 'Vieux-Fort',
            'text' => 'Un panorama éclatant entre sable blond, forêt tropicale et mer translucide.',
            'image' => 'images/site/vieux-fort-aerial.webp',
        ],
        [
            'title' => 'Saint-Louis',
            'text' => 'Le point de départ parfait pour une sortie simple et solaire.',
            'image' => 'images/site/saint-louis-bay.webp',
        ],
        [
            'title' => 'Crique Lagoon',
            'text' => 'Une parenthèse eau turquoise pour nager, discuter et prendre le temps.',
            'image' => 'images/site/lagoon-aerial.jpg',
        ],
    ],
    'boat_fallbacks' => [
        [
            'path' => 'images/site/pontoon-beach.jpg',
            'alt' => 'Bateau ponton au bord de l\'eau',
        ],
        [
            'path' => 'images/site/coracle-front.webp',
            'alt' => 'Bateau électrique rond sur la mer',
        ],
        [
            'path' => 'images/site/coracle-family.jpg',
            'alt' => 'Famille à bord d\'un bateau électrique',
        ],
        [
            'path' => 'images/site/pontoon-interior-front.jpg',
            'alt' => 'Intérieur confortable d\'un bateau ponton',
        ],
    ],
    'boat_perks' => [
        [
            'icon' => 'bi bi-umbrella',
            'title' => 'Confort détente',
            'text' => 'Ombrage, assises généreuses et balade tout en douceur.',
        ],
        [
            'icon' => 'bi bi-water',
            'title' => 'Navigation chill',
            'text' => 'Parfait pour se baigner, admirer la côte et partager un bon moment.',
        ],
        [
            'icon' => 'bi bi-stars',
            'title' => 'Prise en main facile',
            'text' => 'Une expérience pensée pour les vacanciers et les sorties familiales.',
        ],
    ],
    'reservation_steps' => [
        'Choisissez une date disponible.',
        'Sélectionnez le bateau disponible qui vous convient.',
        'Envoyez votre demande de réservation: nous revenons rapidement avec la confirmation.',
    ],
    'reservation_notes' => [
        'Validation manuelle pour garantir un accueil fluide et personnalisé.',
        'Départ et retour au Port de Saint-Louis.',
        'Le briefing de prise en main est inclus avant chaque sortie.',
    ],
    'about_values' => [
        [
            'title' => 'Esprit familial',
            'text' => 'Nous voulons des sorties simples, belles et accessibles, où petits et grands se sentent bien.',
        ],
        [
            'title' => 'Beauté locale',
            'text' => 'Marie-Galante mérite une mise en scène lumineuse: mer, plage blanche et criques calmes.',
        ],
        [
            'title' => 'Expérience sereine',
            'text' => 'Navigation douce, conseils utiles et accompagnement humain du départ au retour.',
        ],
    ],
    'legal_sections' => [
        'Raison sociale, forme juridique et siège social de l\'activité.',
        'Coordonnées de contact, directeur de publication et hébergeur.',
        'Conditions d\'utilisation du site et propriété intellectuelle.',
    ],
    'privacy_sections' => [
        'Finalités de collecte pour les demandes de réservation et messages de contact.',
        'Durée de conservation, base légale et destinataires des données.',
        'Modalités d\'exercice des droits RGPD et canal de contact dédié.',
    ],
    'legal' => [
        'operator_name' => env('LEGAL_OPERATOR_NAME', "MG FAMILY'S BOATS"),
        'legal_form' => env('LEGAL_LEGAL_FORM', 'Micro-entreprise'),
        'share_capital' => env('LEGAL_SHARE_CAPITAL', ''),
        'head_office' => env('LEGAL_HEAD_OFFICE', 'Port de Saint-Louis, 97134 Marie-Galante — Guadeloupe — France'),
        'rcs_city' => env('LEGAL_RCS_CITY', ''),
        'rcs_number' => env('LEGAL_RCS_NUMBER', ''),
        'siren' => env('LEGAL_SIREN', ''),
        'vat_number' => env('LEGAL_VAT_NUMBER', ''),
        'publication_director' => env('LEGAL_PUBLICATION_DIRECTOR', "MG FAMILY'S BOATS"),
        'editorial_manager' => env('LEGAL_EDITORIAL_MANAGER', ''),
        'host_name' => env('LEGAL_HOST_NAME', 'o2switch'),
        'host_company' => env('LEGAL_HOST_COMPANY', 'O2SWITCH SAS'),
        'host_address' => env('LEGAL_HOST_ADDRESS', 'Chemin des Pardiaux, 63000 Clermont-Ferrand — France'),
        'host_phone' => env('LEGAL_HOST_PHONE', '04 44 44 60 40'),
    ],
    'privacy' => [
        'effective_date' => env('PRIVACY_EFFECTIVE_DATE', '2026-05-01'),
        'rights_contact_email' => env('PRIVACY_RIGHTS_CONTACT_EMAIL', ''),
        'rights_contact_postal' => env('PRIVACY_RIGHTS_CONTACT_POSTAL', ''),
    ],
];
