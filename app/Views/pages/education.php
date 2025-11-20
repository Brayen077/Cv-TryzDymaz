<div class="max-w-4xl">
    <h2 class="text-4xl font-bold text-white mb-8 border-b border-slate-700 pb-4">Riwayat Pendidikan</h2>
    
    <div class="relative border-l-2 border-slate-700 ml-4 space-y-12">
        <?php foreach($educations as $edu): ?>
        <div class="relative pl-8 group">
            <div class="absolute -left-[9px] top-2 w-4 h-4 bg-indigo-500 rounded-full border-4 border-slate-900 group-hover:bg-white transition-colors"></div>
            
            <div class="glass p-6 rounded-xl hover:bg-slate-800/40 transition-all duration-300 transform hover:-translate-y-1">
                <span class="inline-block px-3 py-1 bg-indigo-500/20 text-indigo-300 text-xs font-bold rounded-full mb-2">
                    <?= $edu['tahun_masuk'] ?> - <?= $edu['tahun_lulus'] ?>
                </span>
                <h3 class="text-2xl font-bold text-white"><?= $edu['institusi'] ?></h3>
                <h4 class="text-xl text-slate-400 mb-2"><?= $edu['jurusan'] ?></h4>
                <p class="text-slate-300 text-sm leading-relaxed"><?= $edu['deskripsi'] ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>