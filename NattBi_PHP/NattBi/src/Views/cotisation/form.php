<?php
$errors = $errors ?? [];
?>

<div class="max-w-lg mx-auto">
    <h1 class="text-2xl font-bold text-navy-800 mb-6">Enregistrer une cotisation</h1>

    <form action="/cotisation/create" method="POST"
          class="bg-white shadow-md rounded-lg p-6 space-y-4 border border-slate-200">

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Membre</label>
            <select name="membre_id"
                    class="w-full rounded-md border <?php echo isset($errors['membre_id']) ? 'border-bordeaux-400' : 'border-slate-300'; ?> px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-navy-500">
                <option value="">— Choisir —</option>
                <?php foreach ($membres as $m): ?>
                    <option value="<?php echo $m->getId(); ?>"><?php echo htmlspecialchars($m->getPrenom() . ' ' . $m->getNom()); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Cycle</label>
            <select name="cycle_id"
                    class="w-full rounded-md border <?php echo isset($errors['cycle_id']) ? 'border-bordeaux-400' : 'border-slate-300'; ?> px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-navy-500">
                <option value="">— Choisir —</option>
                <?php foreach ($cycles as $c): ?>
                    <option value="<?php echo $c->getId(); ?>">Cycle n°<?php echo $c->getNumero(); ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Montant</label>
            <input type="number" step="0.01" name="montant"
                   class="w-full rounded-md border <?php echo isset($errors['montant']) ? 'border-bordeaux-400' : 'border-slate-300'; ?> px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-navy-500">
            <?php if (isset($errors['montant'])): ?>
                <p class="text-bordeaux-600 text-xs mt-1"><?php echo htmlspecialchars($errors['montant']); ?></p>
            <?php endif; ?>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit"
                    class="bg-navy-800 hover:bg-navy-900 text-white font-medium px-4 py-2 rounded-md transition">
                Enregistrer
            </button>
            <a href="/cotisation/list" class="text-slate-500 hover:text-slate-700 px-4 py-2 text-sm">Annuler</a>
        </div>
    </form>
</div>
