<div class="max-w-lg mx-auto text-center">
    <h1 class="text-2xl font-bold text-navy-800 mb-6">Mon tour</h1>

    <?php if ($cycle === null): ?>
        <div class="bg-white shadow-md rounded-lg border border-slate-200 p-8 text-slate-500">
            Aucun cycle actif pour le moment.
        </div>
    <?php elseif ($estBeneficiaire): ?>
        <div class="bg-navy-50 border border-navy-300 rounded-lg p-8">
            <p class="text-4xl mb-3">🎉</p>
            <p class="text-navy-900 font-semibold text-lg">
                C'est votre tour de bénéficier du fonds pour le cycle n°<?php echo $cycle->getNumero(); ?> !
            </p>
        </div>
    <?php elseif ($estPrevu): ?>
        <div class="bg-bordeaux-50 border border-bordeaux-200 rounded-lg p-8">
            <p class="text-4xl mb-3">⏳</p>
            <p class="text-bordeaux-800 font-semibold text-lg">
                D'après le tournus, c'est vous qui êtes prévu comme bénéficiaire du cycle n°<?php echo $cycle->getNumero(); ?>.
            </p>
            <p class="text-bordeaux-700 text-sm mt-2">Cette prévision doit encore être confirmée par l'Admin à la clôture du cycle.</p>
        </div>
    <?php else: ?>
        <div class="bg-white shadow-md rounded-lg border border-slate-200 p-8">
            <p class="text-slate-600">
                Ce n'est pas encore votre tour pour le cycle n°<?php echo $cycle->getNumero(); ?>.
            </p>
        </div>
    <?php endif; ?>
</div>
