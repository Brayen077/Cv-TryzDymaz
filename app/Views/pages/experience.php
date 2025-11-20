<div class="max-w-4xl">
    <h2 class="text-4xl font-bold text-white mb-8 border-b border-slate-700 pb-4">Pengalaman Profesional</h2>
    
    <div class="space-y-6">
        <?php foreach($experiences as $exp): ?>
        <div class="glass p-6 rounded-xl border-l-4 border-indigo-500 hover:border-indigo-300 transition-all">
            <div class="flex justify-between items-start mb-2">
                <div>
                    <h3 class="text-2xl font-bold text-white"><?= $exp['posisi'] ?></h3>
                    <p class="text-indigo-400 text-lg"><?= $exp['perusahaan'] ?></p>
                </div>
                <div class="text-right">
                    <span class="block text-xs text-slate-500 uppercase font-bold"><?= $exp['tipe'] ?></span>
                    <span class="text-sm text-slate-300"><?= $exp['tahun_mulai'] ?> s/d <?= $exp['tahun_selesai'] ?? 'Sekarang' ?></span>
                </div>
            </div>
            <p class="text-slate-300 mt-4 leading-relaxed border-t border-slate-700/50 pt-4">
                <?= $exp['deskripsi'] ?>
            </p>
        </div>
        <?php endforeach; ?>
    </div>
</div>