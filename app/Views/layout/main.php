<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        /* Custom Animation */
        .fade-in-up { animation: fadeInUp 0.8s ease-out forwards; opacity: 0; transform: translateY(20px); }
        @keyframes fadeInUp { to { opacity: 1; transform: translateY(0); } }
        
        /* Glassmorphism Card */
        .glass {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="bg-slate-900 text-slate-200 min-h-screen overflow-hidden flex">

    <aside class="w-1/4 h-screen bg-slate-950 border-r border-slate-800 flex flex-col justify-between p-8 relative z-20 shadow-2xl">
        <div class="text-center">
            <div class="w-32 h-32 mx-auto rounded-full overflow-hidden border-4 border-indigo-500 shadow-lg mb-6 relative group">
                <img src="<?= $bio['foto_url'] ?: 'https://ui-avatars.com/api/?name='.urlencode($bio['nama_lengkap']) ?>" 
                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
            </div>
            <h1 class="text-2xl font-bold text-white tracking-tight"><?= $bio['nama_lengkap'] ?></h1>
            <p class="text-indigo-400 text-sm mt-1 uppercase tracking-widest"><?= $bio['role'] ?></p>
        </div>

        <nav class="space-y-2 mt-8">
            <?php 
                $navs = [
                    '/' => 'Profil', 
                    '/education' => 'Pendidikan', 
                    '/experience' => 'Pengalaman', 
                    '/skills' => 'Keahlian', 
                    '/portfolio' => 'Portofolio'
                ];
            ?>
            <?php foreach($navs as $link => $text): ?>
                <a href="<?= base_url($link) ?>" 
                   class="block px-6 py-3 rounded-xl transition-all duration-300 
                   <?= current_url() == base_url($link) || (current_url() == base_url() && $link == '/') 
                      ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/30 translate-x-2' 
                      : 'hover:bg-slate-800 hover:text-white hover:translate-x-1' ?>">
                   <?= $text ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="text-xs text-slate-500 text-center">
            &copy; <?= date('Y') ?> CV Pribadi.
        </div>
    </aside>

    <main class="w-3/4 h-screen overflow-y-auto relative bg-gradient-to-br from-slate-900 via-slate-900 to-indigo-950">
        <div class="absolute top-0 left-0 w-96 h-96 bg-indigo-600 rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-blob"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-purple-600 rounded-full mix-blend-multiply filter blur-3xl opacity-10 animate-blob animation-delay-2000"></div>

        <div class="relative z-10 p-12 fade-in-up">
            <?= $this->include("pages/$page") ?>
        </div>
    </main>

</body>
</html>