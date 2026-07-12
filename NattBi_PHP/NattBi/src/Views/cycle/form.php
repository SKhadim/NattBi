<?php
$cycle = $cycle ?? null;
$errors = $errors ?? [];
$old = $old ?? [];
$membres = $membres ?? [];
$beneficiairePrevu = $beneficiairePrevu ?? null;
$isEdit = $cycle !== null;
?>

<div class="max-w-lg mx-auto">
    <h1 class="text-2xl font-bold text-navy-800 mb-6">
        <?php echo $isEdit ? "Modifier le cycle" : "Créer un nouveau cycle"; ?>
    </h1>

    <form action="<?php echo $isEdit ? '/cycle/update' : '/cycle/create'; ?>" method="POST"
          class="bg-white shadow-md rounded-lg p-6 space-y-4 border border-slate-200">

        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?php echo $cycle->getId(); ?>">
        <?php endif; ?>

        <?php if (!$isEdit): ?>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Numéro du cycle</label>
                <input type="number" name="numero"
                       value="<?php echo htmlspecialchars($old['numero'] ?? ''); ?>"
                       class="w-full rounded-md border <?php echo isset($errors['numero']) ? 'border-bordeaux-400' : 'border-slate-300'; ?> px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-navy-500">
                <?php if (isset($errors['numero'])): ?>
                    <p class="text-bordeaux-600 text-xs mt-1"><?php echo htmlspecialchars($errors['numero']); ?></p>
                <?php endif; ?>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Date de début</label>
                    <input type="date" name="date_debut"
                           value="<?php echo htmlspecialchars($old['date_debut'] ?? ''); ?>"
                           class="w-full rounded-md border <?php echo isset($errors['date_debut']) ? 'border-bordeaux-400' : 'border-slate-300'; ?> px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-navy-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Date de fin</label>
                    <input type="date" name="date_fin"
                           value="<?php echo htmlspecialchars($old['date_fin'] ?? ''); ?>"
                           class="w-full rounded-md border <?php echo isset($errors['date_fin']) ? 'border-bordeaux-400' : 'border-slate-300'; ?> px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-navy-500">
                </div>
            </div>
        <?php endif; ?>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Montant cible</label>
            <input type="number" step="0.01" name="montant_cible"
                   value="<?php echo htmlspecialchars($old['montant_cible'] ?? ($cycle?->getMontantCible() ?? '')); ?>"
                   class="w-full rounded-md border <?php echo isset($errors['montant_cible']) ? 'border-bordeaux-400' : 'border-slate-300'; ?> px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-navy-500">
            <?php if (isset($errors['montant_cible'])): ?>
                <p class="text-bordeaux-600 text-xs mt-1"><?php echo htmlspecialchars($errors['montant_cible']); ?></p>
            <?php endif; ?>
        </div>

        <?php if ($isEdit): ?>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Bénéficiaire du tour</label>
                <?php if ($beneficiairePrevu !== null): ?>
                    <p class="text-xs text-navy-800 mb-1">
                        Suggestion du tournus : <?php echo htmlspecialchars($beneficiairePrevu->getPrenom() . ' ' . $beneficiairePrevu->getNom()); ?>
                    </p>
                <?php endif; ?>
                <select name="beneficiaire_id"
                        class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-navy-500">
                    <option value="">— Aucun —</option>
                    <?php foreach ($membres as $m): ?>
                        <?php
                            $estDejaChoisi = $cycle->getBeneficiaire() && $cycle->getBeneficiaire()->getId() === $m->getId();
                            $estSuggere = !$cycle->getBeneficiaire() && $beneficiairePrevu !== null && $beneficiairePrevu->getId() === $m->getId();
                        ?>
                        <option value="<?php echo $m->getId(); ?>"
                            <?php echo ($estDejaChoisi || $estSuggere) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($m->getPrenom() . ' ' . $m->getNom()); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>

        <div class="flex gap-3 pt-2">
            <button type="submit"
                    class="bg-navy-800 hover:bg-navy-900 text-white font-medium px-4 py-2 rounded-md transition">
                <?php echo $isEdit ? "Enregistrer" : "Créer"; ?>
            </button>
            <a href="/cycle/list" class="text-slate-500 hover:text-slate-700 px-4 py-2 text-sm">Annuler</a>
        </div>
    </form>
</div>
