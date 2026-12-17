<?php
// 1. Site Data (replaces the database)
$siteName = "MonSite";
$welcome  = [
    'badge'    => 'Bienvenue',
    'title'    => 'Construisez vite, simple et moderne.',
    'subtitle' => 'Un site complet en PHP pur contenu dans un seul fichier, avec un design en cartes moderne et sans base de données.'
];

$pages = [
    'accueil' => [
        'title' => 'Nos Solutions',
        'cards' => [
            [
                'tag'   => 'Performance',
                'title' => 'Ultra Rapide',
                'desc'  => 'Aucune requête SQL ralentissant le chargement. Tout s’exécute instantanément en mémoire.'
            ],
            [
                'tag'   => 'Simplicité',
                'title' => 'Fichier Unique',
                'desc'  => 'Déployez l’intégralité de votre site en transférant un seul fichier index.php sur votre serveur.'
            ],
            [
                'tag'   => 'Sécurité',
                'title' => 'Zéro Faille SQL',
                'desc'  => 'Sans base de données connectée, vous éliminez automatiquement tout risque d’injection SQL.'
            ]
        ]
    ],
    'services' => [
        'title' => 'Nos Services',
        'cards' => [
            [
                'tag'   => 'Web',
                'title' => 'Création sur mesure',
                'desc'  => 'Développement d’interfaces légères, responsives et adaptées à vos besoins.'
            ],
            [
                'tag'   => 'Conseil',
                'title' => 'Audit & Optimisation',
                'desc'  => 'Amélioration de la vitesse et de l’architecture de vos projets PHP existants.'
            ]
        ]
    ],
    'contact' => [
        'title' => 'Nous Contacter',
        'cards' => [
            [
                'tag'   => 'Email',
                'title' => 'contact@monsite.fr',
                'desc'  => 'Réponse garantie sous 24 heures ouvrées pour toute demande de projet.'
            ],
            [
                'tag'   => 'Localisation',
                'title' => 'Paris, France',
                'desc'  => 'Disponible à distance ou sur place pour discuter de vos idées.'
            ]
        ]
    ]
];

// 2. Routing
$currentPage = $_GET['page'] ?? 'accueil';
$pageData    = $pages[$currentPage] ?? null;

if (!$pageData) {
    http_response_code(404);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($siteName) ?> - <?= htmlspecialchars($pageData['title'] ?? '404') ?></title>
    <style>
        :root {
            --bg: #f8fafc;
            --surface: #ffffff;
            --text: #0f172a;
            --muted: #64748b;
            --primary: #2563eb;
            --primary-soft: #eff6ff;
            --border: #e2e8f0;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
        }
        .container { max-width: 1000px; margin: 0 auto; padding: 0 20px; }

        /* Navigation */
        header {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .nav-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 64px;
        }
        .logo { font-weight: 800; font-size: 1.25rem; color: var(--primary); text-decoration: none; }
        nav a {
            margin-left: 24px;
            text-decoration: none;
            color: var(--muted);
            font-weight: 500;
            transition: color 0.2s;
        }
        nav a:hover, nav a.active { color: var(--primary); }

        /* Welcome Hero */
        .hero {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: #ffffff;
            padding: 64px 32px;
            border-radius: 20px;
            margin: 32px 0;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.15);
        }
        .hero-badge {
            display: inline-block;
            background: rgba(37, 99, 235, 0.25);
            color: #93c5fd;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 16px;
        }
        .hero h1 { font-size: 2.25rem; line-height: 1.2; margin-bottom: 16px; }
        .hero p { color: #cbd5e1; max-width: 600px; font-size: 1.1rem; }

        /* Cards Grid */
        .section-title { font-size: 1.5rem; margin-bottom: 24px; }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            margin-bottom: 64px;
        }
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px -8px rgba(0, 0, 0, 0.08);
        }
        .card-tag {
            display: inline-block;
            background: var(--primary-soft);
            color: var(--primary);
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 4px 10px;
            border-radius: 6px;
            margin-bottom: 12px;
        }
        .card h3 { font-size: 1.2rem; margin-bottom: 8px; }
        .card p { color: var(--muted); font-size: 0.95rem; }

        footer {
            text-align: center;
            padding: 32px 0;
            color: var(--muted);
            font-size: 0.9rem;
            border-top: 1px solid var(--border);
        }
    </style>
</head>
<body>

    <header>
        <div class="container nav-inner">
            <a href="?page=accueil" class="logo"><?= htmlspecialchars($siteName) ?></a>
            <nav>
                <?php foreach ($pages as $slug => $data): ?>
                    <a href="?page=<?= urlencode($slug) ?>" class="<?= $slug === $currentPage ? 'active' : '' ?>">
                        <?= htmlspecialchars(ucfirst($slug)) ?>
                    </a>
                <?php endforeach; ?>
            </nav>
        </div>
    </header>

    <main class="container">
        <?php if ($currentPage === 'accueil'): ?>
            <section class="hero">
                <span class="hero-badge"><?= htmlspecialchars($welcome['badge']) ?></span>
                <h1><?= htmlspecialchars($welcome['title']) ?></h1>
                <p><?= htmlspecialchars($welcome['subtitle']) ?></p>
            </section>
        <?php else: ?>
            <div style="margin-top: 40px;"></div>
        <?php endif; ?>

        <?php if ($pageData): ?>
            <h2 class="section-title"><?= htmlspecialchars($pageData['title']) ?></h2>
            <div class="grid">
                <?php foreach ($pageData['cards'] as $card): ?>
                    <article class="card">
                        <span class="card-tag"><?= htmlspecialchars($card['tag']) ?></span>
                        <h3><?= htmlspecialchars($card['title']) ?></h3>
                        <p><?= htmlspecialchars($card['desc']) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="card" style="margin: 40px 0;">
                <h3>Erreur 404</h3>
                <p>La page demandée n'existe pas.</p>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <div class="container">
            &copy; <?= date('Y') ?> <?= htmlspecialchars($siteName) ?> — Propulsé en PHP sans base de données.
        </div>
    </footer>

</body>
</html>
