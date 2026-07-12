<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-navy-800">Historique des cotisations</h1>
    <a href="/cotisation/form"
       class="bg-bordeaux-600 hover:bg-bordeaux-500 text-white font-medium px-4 py-2 rounded-md transition">
        + Enregistrer une cotisation
    </a>
</div>

<div class="bg-white shadow-md rounded-lg border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-navy-50 text-navy-900 uppercase text-xs">
            <tr>
                <th class="px-4 py-3">Membre</th>
                <th class="px-4 py-3">Cycle</th>
                <th class="px-4 py-3">Montant</th>
                <th class="px-4 py-3">Date</th>
                <th class="px-4 py-3">Statut</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <?php foreach ($cotisations as $cotisation): ?>
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-medium"><?php echo htmlspecialchars($cotisation->getMembre()->getPrenom() . ' ' . $cotisation->getMembre()->getNom()); ?></td>
                    <td class="px-4 py-3">n°<?php echo $cotisation->getCycle()->getNumero(); ?></td>
                    <td class="px-4 py-3"><?php echo number_format($cotisation->getMontant(), 0, ',', ' '); ?> FCFA</td>
                    <td class="px-4 py-3 text-slate-500"><?php echo htmlspecialchars($cotisation->getDatePaiement()); ?></td>
                    <td class="px-4 py-3">
                        <span class="bg-navy-100 text-navy-800 text-xs px-2 py-1 rounded-full">
                            <?php echo $cotisation->getStatut()->value; ?>
                        </span>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php if (empty($cotisations)): ?>
                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-slate-400">Aucune cotisation enregistrée</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
