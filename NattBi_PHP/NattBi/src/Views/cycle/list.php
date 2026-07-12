<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-navy-800">
        <?php echo isAdmin() ? "Cycles" : "Calendrier des cycles"; ?>
    </h1>
    <?php if (isAdmin()): ?>
        <a href="/cycle/form"
           class="bg-bordeaux-600 hover:bg-bordeaux-500 text-white font-medium px-4 py-2 rounded-md transition">
            + Créer un cycle
        </a>
    <?php endif; ?>
</div>

<div class="grid gap-4 sm:grid-cols-2">
    <?php foreach ($cycles as $cycle): ?>
        <div class="bg-white shadow-md rounded-lg border border-slate-200 p-5">
            <div class="flex items-center justify-between mb-2">
                <h2 class="font-semibold text-navy-900">Cycle n°<?php echo $cycle->getNumero(); ?></h2>
                <?php if ($cycle->isEnCours()): ?>
                    <span class="bg-navy-100 text-navy-800 text-xs px-2 py-1 rounded-full">En cours</span>
                <?php else: ?>
                    <span class="bg-slate-200 text-slate-500 text-xs px-2 py-1 rounded-full">Fermé</span>
                <?php endif; ?>
            </div>
            <p class="text-sm text-slate-500">Du <?php echo htmlspecialchars($cycle->getDateDebut()); ?> au <?php echo htmlspecialchars($cycle->getDateFin()); ?></p>
            <p class="text-sm text-slate-700 mt-1">Montant cible : <span class="font-medium"><?php echo number_format($cycle->getMontantCible(), 0, ',', ' '); ?> FCFA</span></p>
            <p class="text-sm text-slate-700">Bénéficiaire :
                <span class="font-medium">
                    <?php echo $cycle->getBeneficiaire() ? htmlspecialchars($cycle->getBeneficiaire()->getPrenom() . ' ' . $cycle->getBeneficiaire()->getNom()) : '—'; ?>
                </span>
            </p>

            <?php if (isAdmin()): ?>
                <div class="mt-3 flex gap-3 text-sm">
                    <a href="/cycle/form?id=<?php echo $cycle->getId(); ?>" class="text-navy-800 hover:underline">Modifier</a>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>

    <?php if (empty($cycles)): ?>
        <p class="text-slate-400 col-span-2 text-center py-6">Aucun cycle enregistré</p>
    <?php endif; ?>
</div>
