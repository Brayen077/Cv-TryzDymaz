<div class="max-w-4xl">
    <h2 class="text-4xl font-bold text-white mb-8 border-b border-slate-700 pb-4">Keahlian</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <?php foreach(['Hard Skill', 'Soft Skill', 'Tools'] as $cat): ?>
        <div class="glass p-6 rounded-xl">
            <h3 class="text-xl font-bold text-indigo-400 mb-6 uppercase tracking-wider"><?= $cat ?></h3>
            <div class="space-y-4">
                <?php foreach($skills as $skill): ?>
                    <?php if($skill['kategori'] == $cat): ?>
                    <div>
                        <div class="flex justify-between mb-1">
                            <span class="text-white font-medium"><?= $skill['nama_skill'] ?></span>
                            <span class="text-slate-400 text-sm"><?= $skill['level'] ?>%</span>
                        </div>
                        <div class="w-full bg-slate-700 rounded-full h-2.5 overflow-hidden">
                            <div class="bg-gradient-to-r from-indigo-500 to-purple-500 h-2.5 rounded-full" style="width: <?= $skill['level'] ?>%"></div>
                        </div>
                    </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>