<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — NattBi</title>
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
<body class="bg-white min-h-screen flex items-center justify-center">

<?php $errors = $errors ?? []; ?>

<div class="w-full max-w-sm">
    <div class="text-center mb-6">
        <span class="text-4xl">🤝</span>
        <h1 class="text-2xl font-bold text-navy-800 mt-2">NattBi</h1>
        <p class="text-slate-500 text-sm">Connectez-vous à votre espace</p>
    </div>

    <form action="/security/login" method="POST" class="bg-white shadow-md rounded-lg p-6 space-y-4 border border-slate-200">

        <?php if (isset($errors['connexion'])): ?>
            <div class="bg-bordeaux-50 border border-bordeaux-200 text-bordeaux-700 text-sm rounded-md px-3 py-2">
                <?php echo htmlspecialchars($errors['connexion']); ?>
            </div>
        <?php endif; ?>

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
            <input type="text" name="email" id="email"
                   class="w-full rounded-md border <?php echo isset($errors['email']) ? 'border-bordeaux-400' : 'border-slate-300'; ?> px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-navy-500"
                   placeholder="vous@exemple.com">
            <?php if (isset($errors['email'])): ?>
                <p class="text-bordeaux-600 text-xs mt-1"><?php echo htmlspecialchars($errors['email']); ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Mot de passe</label>
            <input type="password" name="password" id="password"
                   class="w-full rounded-md border <?php echo isset($errors['password']) ? 'border-bordeaux-400' : 'border-slate-300'; ?> px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-navy-500"
                   placeholder="••••••••">
            <?php if (isset($errors['password'])): ?>
                <p class="text-bordeaux-600 text-xs mt-1"><?php echo htmlspecialchars($errors['password']); ?></p>
            <?php endif; ?>
        </div>

        <button type="submit"
                class="w-full bg-navy-800 hover:bg-navy-900 text-white font-medium py-2 rounded-md transition">
            Se connecter
        </button>
    </form>
</div>

</body>
</html>
