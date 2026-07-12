<div class="max-w-lg mx-auto">
    <h1 class="text-2xl font-bold text-navy-800 mb-6">Mon profil</h1>

    <div class="bg-white shadow-md rounded-lg border border-slate-200 p-6 space-y-4">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-full bg-navy-800 text-white flex items-center justify-center text-2xl font-bold">
                <?php echo strtoupper(substr($membre->getPrenom(), 0, 1)); ?>
            </div>
            <div>
                <p class="text-lg font-semibold"><?php echo htmlspecialchars($membre->getPrenom() . ' ' . $membre->getNom()); ?></p>
                <p class="text-sm text-slate-500"><?php echo htmlspecialchars($membre->getUser()->getEmail()); ?></p>
            </div>
        </div>

        <hr class="border-slate-200">

        <dl class="grid grid-cols-2 gap-y-3 text-sm">
            <dt class="text-slate-500">Téléphone</dt>
            <dd class="font-medium"><?php echo htmlspecialchars($membre->getTelephone()); ?></dd>

            <dt class="text-slate-500">Adresse</dt>
            <dd class="font-medium"><?php echo htmlspecialchars($membre->getAdresse() ?? '—'); ?></dd>

            <dt class="text-slate-500">Date d'adhésion</dt>
            <dd class="font-medium"><?php echo htmlspecialchars($membre->getDateAdhesion()); ?></dd>

            <dt class="text-slate-500">Statut</dt>
            <dd>
                <?php if ($membre->isActif()): ?>
                    <span class="bg-navy-100 text-navy-800 text-xs px-2 py-1 rounded-full">Actif</span>
                <?php else: ?>
                    <span class="bg-slate-200 text-slate-500 text-xs px-2 py-1 rounded-full">Inactif</span>
                <?php endif; ?>
            </dd>
        </dl>
    </div>
</div>
