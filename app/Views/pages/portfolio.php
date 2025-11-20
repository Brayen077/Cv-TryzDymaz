<div class="max-w-5xl">
    <h2 class="text-4xl font-bold text-white mb-8 border-b border-slate-700 pb-4">Portofolio</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php foreach($portfolios as $port): ?>
        <div class="group relative rounded-xl overflow-hidden glass hover:shadow-2xl hover:shadow-indigo-500/20 transition-all duration-300">
            <div class="h-48 overflow-hidden">
                <img src="<?= $port['gambar_url'] ?: 'https://via.placeholder.com/400x300' ?>" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
            </div>
            <div class="p-6">
                <span class="text-xs text-indigo-400 font-bold uppercase"><?= $port['kategori'] ?></span>
                <h3 class="text-xl font-bold text-white mt-2 mb-2"><?= $port['judul_proyek'] ?></h3>
                <p class="text-slate-400 text-sm line-clamp-3"><?= $port['deskripsi'] ?></p>
                <a href="<?= $port['link_proyek'] ?>" target="_blank" class="inline-block mt-4 text-white border-b border-indigo-500 pb-1 hover:text-indigo-400 transition">Lihat Proyek &rarr;</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>