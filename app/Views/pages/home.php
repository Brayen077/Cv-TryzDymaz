<div class="max-w-3xl">
    <h2 class="text-4xl font-bold text-white mb-6 border-b border-slate-700 pb-4">Tentang Saya</h2>
    <div class="glass p-8 rounded-2xl shadow-xl">
        <p class="text-lg leading-relaxed text-slate-300 mb-6">
            <?= $bio['deskripsi'] ?>
        </p>
        
        <div class="grid grid-cols-2 gap-6 mt-8">
            <div class="p-4 bg-slate-800/50 rounded-lg">
                <span class="text-xs text-indigo-400 uppercase font-bold">Email</span>
                <p class="text-white mt-1"><?= $bio['email'] ?></p>
            </div>
            <div class="p-4 bg-slate-800/50 rounded-lg">
                <span class="text-xs text-indigo-400 uppercase font-bold">Telepon</span>
                <p class="text-white mt-1"><?= $bio['telepon'] ?></p>
            </div>
            <div class="col-span-2 p-4 bg-slate-800/50 rounded-lg">
                <span class="text-xs text-indigo-400 uppercase font-bold">Alamat</span>
                <p class="text-white mt-1"><?= $bio['alamat'] ?></p>
            </div>
        </div>

        <div class="mt-8 flex gap-4">
            <a href="<?= $bio['linkedin_url'] ?>" class="px-6 py-2 bg-blue-700 text-white rounded-full hover:bg-blue-600 transition">LinkedIn</a>
            <a href="<?= $bio['github_url'] ?>" class="px-6 py-2 bg-gray-700 text-white rounded-full hover:bg-gray-600 transition">GitHub</a>
        </div>
    </div>
</div>