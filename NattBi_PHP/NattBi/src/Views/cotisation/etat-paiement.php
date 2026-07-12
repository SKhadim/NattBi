<h1 class="text-2xl font-bold text-navy-800 mb-6">État de paiement</h1>

<?php if ($cycle === null): ?>
    <div class="bg-white shadow-md rounded-lg border border-slate-200 p-6 text-center text-slate-500">
        Aucun cycle actif pour le moment.
    </div>
<?php else: ?>
    <p class="text-slate-600 mb-4">Cycle n°<?php echo $cycle->getNumero(); ?> — Montant cible : <?php echo number_format($cycle->getMontantCible(), 0, ',', ' '); ?> FCFA</p>

    <div class="grid sm:grid-cols-2 gap-6">
        <div class="bg-white shadow-md rounded-lg border border-slate-200 p-5">
            <h2 class="font-semibold text-navy-900 mb-3">Ont payé (<?php echo count($payes); ?>)</h2>
            <ul class="divide-y divide-slate-100 text-sm">
                <?php foreach ($payes as $cotisation): ?>
                    <li class="py-2 flex justify-between">
                        <span><?php echo htmlspecialchars($cotisation->getMembre()->getPrenom() . ' ' . $cotisation->getMembre()->getNom()); ?></span>
                        <span class="text-navy-600"><?php echo number_format($cotisation->getMontant(), 0, ',', ' '); ?> FCFA</span>
                    </li>
                <?php endforeach; ?>
                <?php if (empty($payes)): ?>
                    <li class="py-2 text-slate-400">Personne n'a encore payé</li>
                <?php endif; ?>
            </ul>
        </div>

        <div class="bg-white shadow-md rounded-lg border border-slate-200 p-5">
            <h2 class="font-semibold text-bordeaux-600 mb-3">N'ont pas payé (<?php echo count($nonPayes); ?>)</h2>
            <ul class="divide-y divide-slate-100 text-sm">
                <?php foreach ($nonPayes as $membre): ?>
                    <li class="py-2"><?php echo htmlspecialchars($membre->getPrenom() . ' ' . $membre->getNom()); ?></li>
                <?php endforeach; ?>
                <?php if (empty($nonPayes)): ?>
                    <li class="py-2 text-slate-400">Tout le monde est à jour 🎉</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
<?php endif; ?>
