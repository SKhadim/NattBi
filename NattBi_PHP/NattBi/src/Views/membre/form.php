<?php
$membre = $membre ?? null;
$errors = $errors ?? [];
$old = $old ?? [];
$isEdit = $membre !== null;
?>

<div class="max-w-lg mx-auto">
    <h1 class="text-2xl font-bold text-navy-800 mb-6">
        <?php echo $isEdit ? "Modifier le membre" : "Ajouter un membre"; ?>
    </h1>

    <form action="<?php echo $isEdit ? '/membre/update' : '/membre/create'; ?>" method="POST"
          class="bg-white shadow-md rounded-lg p-6 space-y-4 border border-slate-200">

        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?php echo $membre->getId(); ?>">
        <?php endif; ?>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nom</label>
                <input type="text" name="nom"
                       value="<?php echo htmlspecialchars($old['nom'] ?? ($membre?->getNom() ?? '')); ?>"
                       class="w-full rounded-md border <?php echo isset($errors['nom']) ? 'border-bordeaux-400' : 'border-slate-300'; ?> px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-navy-500">
                <?php if (isset($errors['nom'])): ?>
                    <p class="text-bordeaux-600 text-xs mt-1"><?php echo htmlspecialchars($errors['nom']); ?></p>
                <?php endif; ?>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Prénom</label>
                <input type="text" name="prenom"
                       value="<?php echo htmlspecialchars($old['prenom'] ?? ($membre?->getPrenom() ?? '')); ?>"
                       class="w-full rounded-md border <?php echo isset($errors['prenom']) ? 'border-bordeaux-400' : 'border-slate-300'; ?> px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-navy-500">
                <?php if (isset($errors['prenom'])): ?>
                    <p class="text-bordeaux-600 text-xs mt-1"><?php echo htmlspecialchars($errors['prenom']); ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Téléphone</label>
            <input type="text" name="telephone"
                   value="<?php echo htmlspecialchars($old['telephone'] ?? ($membre?->getTelephone() ?? '')); ?>"
                   class="w-full rounded-md border <?php echo isset($errors['telephone']) ? 'border-bordeaux-400' : 'border-slate-300'; ?> px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-navy-500">
            <?php if (isset($errors['telephone'])): ?>
                <p class="text-bordeaux-600 text-xs mt-1"><?php echo htmlspecialchars($errors['telephone']); ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Adresse</label>
            <input type="text" name="adresse"
                   value="<?php echo htmlspecialchars($old['adresse'] ?? ($membre?->getAdresse() ?? '')); ?>"
                   class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-navy-500">
        </div>

        <?php if (!$isEdit): ?>
            <hr class="border-slate-200">
            <p class="text-xs text-slate-500">Compte de connexion du membre</p>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="text" name="email"
                       value="<?php echo htmlspecialchars($old['email'] ?? ''); ?>"
                       class="w-full rounded-md border <?php echo isset($errors['email']) ? 'border-bordeaux-400' : 'border-slate-300'; ?> px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-navy-500">
                <?php if (isset($errors['email'])): ?>
                    <p class="text-bordeaux-600 text-xs mt-1"><?php echo htmlspecialchars($errors['email']); ?></p>
                <?php endif; ?>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Mot de passe</label>
                <input type="password" name="password"
                       class="w-full rounded-md border <?php echo isset($errors['password']) ? 'border-bordeaux-400' : 'border-slate-300'; ?> px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-navy-500">
                <?php if (isset($errors['password'])): ?>
                    <p class="text-bordeaux-600 text-xs mt-1"><?php echo htmlspecialchars($errors['password']); ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="flex gap-3 pt-2">
            <button type="submit"
                    class="bg-navy-800 hover:bg-navy-900 text-white font-medium px-4 py-2 rounded-md transition">
                <?php echo $isEdit ? "Enregistrer" : "Ajouter"; ?>
            </button>
            <a href="/membre/list" class="text-slate-500 hover:text-slate-700 px-4 py-2 text-sm">Annuler</a>
        </div>
    </form>
</div>
