<h1 class="text-2xl font-bold text-navy-800 mb-6">Tableau de bord</h1>

<?php if ($cycle === null): ?>
    <div class="bg-white shadow-md rounded-lg border border-slate-200 p-6 text-center text-slate-500">
        Aucun cycle actif pour le moment.
        <a href="/cycle/form" class="text-navy-800 hover:underline">Créer un cycle</a>
    </div>
<?php else: ?>

    <div class="grid sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white shadow-md rounded-lg border border-slate-200 p-5">
            <p class="text-sm text-slate-500">Cycle en cours</p>
            <p class="text-xl font-bold text-navy-800">n°<?php echo $cycle->getNumero(); ?></p>
        </div>
        <div class="bg-white shadow-md rounded-lg border border-slate-200 p-5">
            <p class="text-sm text-slate-500">Montant cible</p>
            <p class="text-xl font-bold text-navy-800"><?php echo number_format($cycle->getMontantCible(), 0, ',', ' '); ?> FCFA</p>
        </div>
        <div class="bg-white shadow-md rounded-lg border border-slate-200 p-5">
            <p class="text-sm text-slate-500">À jour / en retard</p>
            <p class="text-xl font-bold"><span class="text-navy-800"><?php echo count($payes); ?></span> / <span class="text-bordeaux-600"><?php echo count($nonPayes); ?></span></p>
        </div>
    </div>

    <?php if ($cycle->getBeneficiaire() === null && $beneficiairePrevu !== null): ?>
        <div class="bg-bordeaux-50 border border-bordeaux-200 rounded-lg p-4 mb-6 text-sm text-bordeaux-800">
            Bénéficiaire prévu par le tournus : <span class="font-semibold"><?php echo htmlspecialchars($beneficiairePrevu->getPrenom() . ' ' . $beneficiairePrevu->getNom()); ?></span>
            — à confirmer dans <a href="/cycle/form?id=<?php echo $cycle->getId(); ?>" class="underline">le formulaire du cycle</a>.
        </div>
    <?php endif; ?>

    <form action="/cycle/cloturer" method="POST" onsubmit="return confirm('Clôturer le cycle en cours ?');" class="mb-6">
        <button type="submit" class="bg-bordeaux-600 hover:bg-bordeaux-500 text-white font-medium px-4 py-2 rounded-md transition">
            Clôturer ce cycle
        </button>
    </form>

    <div class="grid sm:grid-cols-2 gap-6">
        <div class="bg-white shadow-md rounded-lg border border-slate-200 p-5">
            <h2 class="font-semibold text-navy-900 mb-3">Ont payé</h2>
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
            <h2 class="font-semibold text-bordeaux-600 mb-3">N'ont pas payé</h2>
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
