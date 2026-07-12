<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold text-navy-800">Membres</h1>
    <a href="/membre/form"
       class="bg-bordeaux-600 hover:bg-bordeaux-500 text-white font-medium px-4 py-2 rounded-md transition">
        + Ajouter un membre
    </a>
</div>

<div class="bg-white shadow-md rounded-lg border border-slate-200 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-navy-50 text-navy-900 uppercase text-xs">
            <tr>
                <th class="px-4 py-3">Nom</th>
                <th class="px-4 py-3">Téléphone</th>
                <th class="px-4 py-3">Adresse</th>
                <th class="px-4 py-3">Statut</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <?php foreach ($membres as $membre): ?>
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-medium"><?php echo htmlspecialchars($membre->getPrenom() . ' ' . $membre->getNom()); ?></td>
                    <td class="px-4 py-3"><?php echo htmlspecialchars($membre->getTelephone()); ?></td>
                    <td class="px-4 py-3 text-slate-500"><?php echo htmlspecialchars($membre->getAdresse() ?? '—'); ?></td>
                    <td class="px-4 py-3">
                        <?php if ($membre->isActif()): ?>
                            <span class="bg-navy-100 text-navy-800 text-xs px-2 py-1 rounded-full">Actif</span>
                        <?php else: ?>
                            <span class="bg-slate-200 text-slate-500 text-xs px-2 py-1 rounded-full">Inactif</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <a href="/membre/form?id=<?php echo $membre->getId(); ?>"
                           class="text-navy-800 hover:underline">Modifier</a>
                        <?php if ($membre->isActif()): ?>
                            <form action="/membre/delete" method="POST" class="inline"
                                  onsubmit="return confirm('Désactiver ce membre ?');">
                                <input type="hidden" name="id" value="<?php echo $membre->getId(); ?>">
                                <button type="submit" class="text-bordeaux-600 hover:underline">Désactiver</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php if (empty($membres)): ?>
                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-slate-400">Aucun membre enregistré</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
