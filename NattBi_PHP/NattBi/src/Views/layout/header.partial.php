<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NattBi</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @theme {
            --color-navy-50: #eef1f7;
            --color-navy-100: #d7ddec;
            --color-navy-200: #aebbd9;
            --color-navy-300: #8598c1;
            --color-navy-400: #4f6396;
            --color-navy-500: #2c3f6b;
            --color-navy-600: #1e2d51;
            --color-navy-700: #16213f;
            --color-navy-800: #101830;
            --color-navy-900: #0a0f1f;

            --color-bordeaux-50: #f9edee;
            --color-bordeaux-100: #f0d2d6;
            --color-bordeaux-200: #dfa3ab;
            --color-bordeaux-300: #c96f7c;
            --color-bordeaux-400: #a83d4d;
            --color-bordeaux-500: #8a2436;
            --color-bordeaux-600: #6f1c2b;
            --color-bordeaux-700: #591722;
            --color-bordeaux-800: #45121a;
            --color-bordeaux-900: #300c12;
        }
    </style>
</head>
<body class="bg-white text-navy-900 min-h-screen flex flex-col">

<nav class="bg-navy-800 text-white shadow-md">
    <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between flex-wrap gap-2">
        <a href="/" class="font-bold text-lg tracking-wide flex items-center gap-2">
            <span>🤝</span> NattBi
        </a>

        <div class="flex items-center gap-4 text-sm flex-wrap">
            <?php if (isAdmin()): ?>
                <a href="/cycle/dashboard" class="hover:text-bordeaux-300 transition">Tableau de bord</a>
                <a href="/cycle/list" class="hover:text-bordeaux-300 transition">Cycles</a>
                <a href="/cotisation/list" class="hover:text-bordeaux-300 transition">Cotisations</a>
                <a href="/membre/list" class="hover:text-bordeaux-300 transition">Membres</a>
            <?php elseif (isMembreConnecte()): ?>
                <a href="/membre/profil" class="hover:text-bordeaux-300 transition">Mon profil</a>
                <a href="/cycle/list" class="hover:text-bordeaux-300 transition">Calendrier</a>
                <a href="/cotisation/mes-cotisations" class="hover:text-bordeaux-300 transition">Mes cotisations</a>
                <a href="/cycle/mon-tour" class="hover:text-bordeaux-300 transition">Mon tour</a>
            <?php endif; ?>
        </div>

        <div class="flex items-center gap-3 text-sm">
            <?php if (currentUser() !== null): ?>
                <span class="text-navy-200"><?php echo htmlspecialchars(currentUser()->getEmail()); ?></span>
                <a href="/security/logout"
                   class="bg-bordeaux-600 hover:bg-bordeaux-500 text-white font-medium px-3 py-1.5 rounded-md transition">
                    Déconnexion
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main class="max-w-5xl mx-auto px-4 py-8 flex-1 w-full">
