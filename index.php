<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MASJID ASY-SYUHADA' Sawojajar Malang | Pusat Ibadah & Kegiatan Islami</title>

    <!-- SEO Meta Tags -->
    <meta name="description"
        content="Masjid Asy-Syuhada' Sawojajar Malang - Pusat ibadah, kajian, TPQ, dan kegiatan Islami. Jadwal sholat, kajian rutin, dan program unggulan untuk umat.">
    <meta name="keywords"
        content="Masjid Asy-Syuhada, masjid sawojajar, masjid malang, jadwal sholat malang, kajian islam malang, TPQ malang, masjid jawa timur">
    <meta name="author" content="Masjid Asy-Syuhada' Sawojajar Malang">
    <meta name="robots" content="index, follow">
    <meta name="googlebot" content="index, follow">
    <link rel="canonical" href="https://asy-syuhada.pojoktic.my.id/">
    <link rel="icon" type="image/png" sizes="32x32" href="img/favicon-32.png">
    <link rel="icon" type="image/png" sizes="48x48" href="img/favicon-48.png">
    <link rel="icon" type="image/png" sizes="96x96" href="img/favicon-96.png">
    <link rel="icon" type="image/png" sizes="192x192" href="img/favicon-192.png">
    <link rel="apple-touch-icon" sizes="180x180" href="img/apple-touch-icon.png">
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#064e3b">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://asy-syuhada.pojoktic.my.id/">
    <meta property="og:title" content="MASJID ASY-SYUHADA' Sawojajar Malang">
    <meta property="og:description"
        content="Pusat ibadah, kajian, TPQ, dan kegiatan Islami di Sawojajar Malang. Jadwal sholat, kajian rutin, dan program unggulan.">
    <meta property="og:image" content="https://asy-syuhada.pojoktic.my.id/img/jumat1.jpeg">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="Masjid Asy-Syuhada'">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="https://asy-syuhada.pojoktic.my.id/">
    <meta name="twitter:title" content="MASJID ASY-SYUHADA' Sawojajar Malang">
    <meta name="twitter:description" content="Pusat ibadah, kajian, TPQ, dan kegiatan Islami di Sawojajar Malang.">
    <meta name="twitter:image" content="https://asy-syuhada.pojoktic.my.id/img/jumat1.jpeg">

    <!-- JSON-LD Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Mosque",
        "name": "Masjid Asy-Syuhada'",
        "alternateName": "Masjid Asy-Syuhada Sawojajar",
        "description": "Masjid Asy-Syuhada' didirikan pada tahun 1990 sebagai pusat ibadah dan kegiatan keagamaan di Sawojajar Malang.",
        "url": "https://asy-syuhada.pojoktic.my.id",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Sawojajar",
            "addressLocality": "Malang",
            "addressRegion": "Jawa Timur",
            "postalCode": "65139",
            "addressCountry": "ID"
        },
        "geo": {
            "@type": "GeoCoordinates",
            "latitude": "-7.9666",
            "longitude": "112.6500"
        },
        "openingHours": "Mo-Su 00:00-23:59",
        "telephone": "+6282146214846",
        "sameAs": [
            "https://instagram.com/masjid_asysyuhada_sawojajar",
            "https://youtube.com/@MasjidAsySyuhadaSawojajar"
        ]
    }
    </script>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#064e3b', /* Emerald 900 */
                        'primary-dark': '#022c22',
                        'dark-bg': '#020617', /* Slate 950 */
                        'dark-card': '#0f172a', /* Slate 900 */
                        gold: '#d4af37',
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        serif: ['Amiri', 'serif'],
                    },
                    animation: {
                        'ken-burns': 'kenBurns 20s infinite alternate',
                    },
                    keyframes: {
                        kenBurns: {
                            '0%': { transform: 'scale(1)' },
                            '100%': { transform: 'scale(1.1)' },
                        }
                }
                }
            }
        }
    </script>
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Amiri:wght@400;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow: hidden;
        }

        /* Font Arab */
        .font-arabic {
            font-family: 'Amiri', serif;
        }

        /* --- BACKGROUND GRADIENTS --- */
        .bg-gradient-light {
            background: linear-gradient(135deg, #ecfdf5 0%, #ffffff 50%, #f7fee7 100%);
        }

        .bg-gradient-dark {
            background: linear-gradient(135deg, #022c22 0%, #0f172a 60%, #1e1b4b 100%);
        }

        /* --- TRANSISI HALUS (SMOOTH SPA) --- */
        .page-section {
            display: none;
            height: 100vh;
            width: 100%;
            overflow-y: auto;
            opacity: 0;
            transform: translateY(20px);
            transition: opacity 0.8s cubic-bezier(0.4, 0, 0.2, 1), transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Section selain home butuh padding atas agar tidak tertutup navbar */
        .page-section:not(#home) {
            padding-top: 90px;
        }

        .page-section.active {
            display: block;
        }

        .page-section.fade-in {
            opacity: 1;
            transform: translateY(0);
        }

        /* Navigasi */
        .nav-item {
            cursor: pointer;
            position: relative;
            font-weight: 700;
            transition: 0.3s;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .nav-item:hover,
        .nav-item.active-nav {
            color: #10b981;
        }

        .nav-item.active-nav::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 2px;
            bottom: -4px;
            left: 0;
            background: #10b981;
        }

        /* Kartu & Elemen */
        .feature-card {
            transition: all 0.4s ease;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            border-color: #fbbf24;
        }

        /* Glass Header */
        .glass-header {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .dark .glass-header {
            background: rgba(2, 6, 23, 0.7);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        /* Badge Nomor Surat */
        .nomor-badge {
            width: 40px;
            height: 40px;
            min-width: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-weight: 800;
            font-size: 14px;
            flex-shrink: 0;
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #059669;
            border-radius: 10px;
        }

        .dark ::-webkit-scrollbar-thumb {
            background: #fbbf24;
        }

        /* Drop Cap Presisi */
        .drop-cap {
            float: left;
            font-size: 4.5rem;
            line-height: 0.8;
            font-weight: 900;
            margin-right: 0.75rem;
            margin-top: 0.2rem;
            font-family: 'Amiri', serif;
        }

        /* Footer Sosmed */
        .footer-sosmed {
            padding: 3rem 0;
            margin-top: 4rem;
        }

        .dark .footer-sosmed {
            background: rgba(15, 23, 42, 0.8);
            border-radius: 2rem;
            margin-left: 1rem;
            margin-right: 1rem;
        }

        .sosmed-link {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            font-weight: 600;
            transition: all 0.3s;
            padding: 8px 16px;
            border-radius: 50px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .sosmed-link:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        /* --- ORGANIZATIONAL TREE CSS --- */
        .org-tree ul {
            padding-top: 20px;
            position: relative;
            transition: all 0.5s;
            display: flex;
            justify-content: center;
        }

        .org-tree li {
            float: left;
            text-align: center;
            list-style-type: none;
            position: relative;
            padding: 20px 5px 0 5px;
            transition: all 0.5s;
        }

        /* Garis Vertikal */
        .org-tree li::before,
        .org-tree li::after {
            content: '';
            position: absolute;
            top: 0;
            right: 50%;
            border-top: 2px solid #cbd5e1;
            width: 50%;
            height: 20px;
        }

        .org-tree li::after {
            right: auto;
            left: 50%;
            border-left: 2px solid #cbd5e1;
        }

        .org-tree li:only-child::after,
        .org-tree li:only-child::before {
            display: none;
        }

        .org-tree li:only-child {
            padding-top: 0;
        }

        .org-tree li:first-child::before,
        .org-tree li:last-child::after {
            border: 0 none;
        }

        .org-tree li:last-child::before {
            border-right: 2px solid #cbd5e1;
            border-radius: 0 5px 0 0;
        }

        .org-tree li:first-child::after {
            border-radius: 5px 0 0 0;
        }

        .org-tree ul ul::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            border-left: 2px solid #cbd5e1;
            width: 0;
            height: 20px;
        }

        /* Mode Gelap untuk Garis */
        .dark .org-tree li::before,
        .dark .org-tree li::after,
        .dark .org-tree ul ul::before {
            border-color: #475569;
        }

        /* Kotak Jabatan (Node) */
        .org-node {
            display: inline-block;
            padding: 10px;
            border-radius: 12px;
            background: white;
            border: 1px solid #e2e8f0;
            transition: all 0.3s;
            min-width: 130px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            position: relative;
            z-index: 10;
        }

        .org-node:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            border-color: #064e3b;
        }

        .dark .org-node {
            background: #1e293b;
            border-color: #334155;
        }

        /* Foto Profil Abu-abu */
        .profile-img-gray {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 50%;
            margin: 0 auto 5px auto;
            border: 2px solid #e2e8f0;
            background-color: #e2e8f0;
            /* Fallback */
            /* Filter grayscale tidak diperlukan jika gambar sumbernya sudah abu-abu, 
               tapi kita tambahkan untuk memastikan */
            filter: grayscale(100%);
        }
    </style>
</head>

<body class="bg-gradient-light dark:bg-gradient-dark text-slate-800 dark:text-slate-200 transition-colors duration-700">

    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <?php
    $norek_bsi = "7321373881";
    $an_rekening = "ASY SYUHADA";
    $kontak_wa = "6281234567890";
    $link_maps = "https://www.google.com/maps/search/?api=1&query=Masjid+Asy-Syuhada+Sawojajar+Malang";
    ?>

    <nav class="fixed top-0 w-full z-50 glass-header shadow-sm h-[80px] flex items-center transition-all duration-300">
        <div class="container mx-auto px-6 flex justify-between items-center">
            <div class="flex items-center gap-3 cursor-pointer" onclick="switchPage('home')">
                <img src="img/Logo Masjid Asy Syuhada (1).png" alt="Logo Masjid"
                    class="w-12 h-12 object-contain rounded-xl hover:rotate-6 transition duration-300">
                <div class="leading-none">
                    <h1 class="text-lg font-black text-primary dark:text-gold tracking-tight uppercase">Asy-Syuhada'
                    </h1>
                    <p class="text-[10px] font-bold text-gold dark:text-slate-400 tracking-[0.2em] uppercase mt-1">
                        Sawojajar • Malang</p>
                </div>
            </div>

            <div class="hidden lg:flex items-center gap-8">
                <a href="#home" onclick="switchPage('home')" class="nav-item active-nav text-slate-600 dark:text-slate-300"
                    id="nav-home">Beranda</a>
                <a href="#profil" onclick="switchPage('profil')" class="nav-item text-slate-600 dark:text-slate-300"
                    id="nav-profil">Profil</a>
                <a href="#kegiatan" onclick="switchPage('kegiatan')" class="nav-item text-slate-600 dark:text-slate-300"
                    id="nav-kegiatan">Kegiatan</a>
                <a href="#fasilitas" onclick="switchPage('fasilitas')" class="nav-item text-slate-600 dark:text-slate-300"
                    id="nav-fasilitas">Fasilitas</a>
                <a href="#quran" onclick="switchPage('quran')" class="nav-item text-slate-600 dark:text-slate-300"
                    id="nav-quran">Al-Qur'an</a>
                <a href="#infaq" onclick="switchPage('infaq')" class="nav-item text-gold font-bold" id="nav-infaq">Infaq & Kontak</a>
            </div>

            <div class="flex items-center gap-4">
                <button onclick="toggleTheme()"
                    class="w-10 h-10 rounded-full bg-gray-100 dark:bg-white/10 text-slate-600 dark:text-gold hover:scale-110 transition flex items-center justify-center shadow-sm border border-gray-200 dark:border-white/10">
                    <i class="fas fa-sun dark:hidden"></i>
                    <i class="fas fa-moon hidden dark:block"></i>
                </button>
                <button class="lg:hidden text-2xl text-slate-700 dark:text-white"
                    onclick="document.getElementById('mobileNav').classList.toggle('hidden')">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </nav>

    <div id="mobileNav"
        class="hidden fixed top-[80px] left-0 w-full bg-white dark:bg-dark-card z-40 border-b dark:border-white/10 shadow-xl lg:hidden">
        <div class="flex flex-col p-4 space-y-2 font-bold text-slate-600 dark:text-slate-300 text-sm uppercase">
            <a href="#home" onclick="switchPage('home'); toggleMobile()"
                class="p-3 hover:bg-green-50 dark:hover:bg-white/5 rounded cursor-pointer">Beranda</a>
            <a href="#profil" onclick="switchPage('profil'); toggleMobile()"
                class="p-3 hover:bg-green-50 dark:hover:bg-white/5 rounded cursor-pointer">Profil</a>
            <a href="#kegiatan" onclick="switchPage('kegiatan'); toggleMobile()"
                class="p-3 hover:bg-green-50 dark:hover:bg-white/5 rounded cursor-pointer">Kegiatan</a>
            <a href="#fasilitas" onclick="switchPage('fasilitas'); toggleMobile()"
                class="p-3 hover:bg-green-50 dark:hover:bg-white/5 rounded cursor-pointer">Fasilitas</a>
            <a href="#quran" onclick="switchPage('quran'); toggleMobile()"
                class="p-3 hover:bg-green-50 dark:hover:bg-white/5 rounded cursor-pointer">Al-Qur'an</a>
            <a href="#infaq" onclick="switchPage('infaq'); toggleMobile()"
                class="p-3 hover:bg-green-50 dark:hover:bg-white/5 rounded cursor-pointer text-gold">Infaq & Kontak</a>
        </div>
    </div>

    <section id="home" class="page-section fade-in active w-full h-screen relative overflow-hidden">

        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1542310503-623996773539?q=80&w=2000"
                class="w-full h-full object-cover animate-ken-burns">
            <div class="absolute inset-0 bg-gradient-to-t from-white via-white/50 to-white/10 dark:hidden z-10"></div>
            <div
                class="absolute inset-0 bg-gradient-to-t from-black via-primary-dark/60 to-black/30 hidden dark:block z-10">
            </div>
        </div>

        <div
            class="relative z-20 container mx-auto px-6 h-full flex flex-col justify-center items-center text-center mt-10">
            <div class="animate-fade-up max-w-4xl">
                <div
                    class="inline-flex items-center gap-2 px-6 py-2 bg-white/30 dark:bg-black/30 backdrop-blur-md rounded-full border border-white/40 dark:border-white/10 mb-8 shadow-xl">
                    <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                    <span class="text-xs font-bold uppercase tracking-[0.25em] text-primary dark:text-green-300">Ahlan
                        Wa Sahlan</span>
                </div>

                <h1 class="text-6xl md:text-8xl font-black leading-tight mb-6 drop-shadow-2xl font-serif">
                    <span class="text-slate-800 dark:text-white">Masjid</span>
                    <br class="md:hidden" />
                    <span
                        class="text-transparent bg-clip-text bg-gradient-to-r from-primary via-green-600 to-gold dark:from-green-400 dark:via-yellow-400 dark:to-gold">
                        Asy-Syuhada'
                    </span>
                </h1>

                <p
                    class="text-xl md:text-2xl text-slate-700 dark:text-slate-200 font-medium mb-12 leading-relaxed max-w-3xl mx-auto drop-shadow-md">
                    Pusat peribadatan dan pemberdayaan umat di jantung Sawojajar. Mari makmurkan masjid, damaikan hati.
                </p>

                <div class="flex flex-wrap justify-center gap-5">
                    <a href="<?= $link_maps; ?>" target="_blank"
                        class="group bg-primary hover:bg-primary-dark dark:bg-gold dark:hover:bg-yellow-500 text-white dark:text-primary-dark px-10 py-5 rounded-2xl font-bold uppercase text-xs tracking-widest shadow-xl shadow-green-900/30 transition transform hover:-translate-y-1 flex items-center gap-3">
                        <i class="fas fa-map-marked-alt text-xl group-hover:animate-bounce"></i>
                        <span>Lokasi Masjid</span>
                    </a>
                    <button onclick="switchPage('infaq')"
                        class="group bg-white/80 dark:bg-white/10 backdrop-blur-md border border-white/50 dark:border-white/20 text-primary dark:text-white hover:bg-white dark:hover:bg-white/20 px-10 py-5 rounded-2xl font-bold uppercase text-xs tracking-widest shadow-xl transition transform hover:-translate-y-1 flex items-center gap-3">
                        <i class="fas fa-hand-holding-heart text-xl text-gold"></i>
                        <span>Salurkan Infaq</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <section id="profil" class="page-section">
        <div class="container mx-auto px-6 py-10 max-w-7xl">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-black text-primary dark:text-gold uppercase tracking-tight">Profil & Sejarah
                </h2>
                <div class="w-24 h-1.5 bg-gradient-to-r from-primary to-gold mx-auto mt-4 rounded-full"></div>
            </div>

            <div class="grid md:grid-cols-2 gap-12 items-center mb-20">
                <div
                    class="space-y-6 text-slate-600 dark:text-white leading-relaxed text-justify text-lg dark:bg-slate-800/50 dark:p-6 dark:rounded-2xl">
                    <div>
                        <span class="drop-cap text-primary dark:text-gold">M</span>
                        <p class="dark:text-white">
                            asjid Asy-Syuhada’ didirikan pada tahun 1990 sebagai wujud kepedulian masyarakat terhadap
                            kebutuhan sarana ibadah di lingkungan perumahan yang saat itu belum memiliki tempat ibadah
                            berjamaah. Masjid ini dibangun atas prakarsa para tokoh masyarakat yang merupakan para
                            pejuang, sehingga diberi nama Masjid Asy-Syuhada’, yang bermakna penghormatan terhadap
                            semangat perjuangan dan pengorbanan mereka.

                            Pada masa awal pendiriannya, masjid dibangun dalam bentuk sederhana dengan ukuran yang
                            relatif kecil. Ketua pengelola pada saat itu adalah Bapak Yusuf Toyyib, yang berperan
                            penting dalam mengoordinasikan pembangunan masjid bersama masyarakat sekitar. Seluruh
                            pendanaan pembangunan masjid berasal dari swadaya masyarakat setempat, mencerminkan semangat
                            kebersamaan, gotong royong, dan keikhlasan dalam beribadah.

                            Seiring berjalannya waktu dan meningkatnya jumlah jamaah, bangunan masjid tidak lagi mampu
                            menampung aktivitas ibadah secara optimal. Oleh karena itu, pada tahun 2000 dilakukan
                            renovasi dan perluasan masjid di bawah kepemimpinan Bapak M. Yusuf sebagai ketua. Renovasi
                            ini bertujuan untuk meningkatkan kenyamanan dan daya tampung jamaah, sehingga masjid dapat
                            berfungsi lebih layak dan representatif.

                            Hingga saat ini, Masjid Asy-Syuhada’ tidak hanya menjadi tempat pelaksanaan ibadah, tetapi
                            juga berperan sebagai pusat kegiatan keagamaan dan sosial masyarakat, serta menjadi simbol
                            persatuan, perjuangan, dan kebersamaan umat.
                        </p>
                    </div>
                    <p class="dark:text-white">Kami berkomitmen menjadikan masjid bukan hanya tempat ritual, tapi pusat
                        peradaban yang nyaman,
                        ramah anak, dan memberdayakan umat.</p>
                    <div class="flex gap-4 mt-6">
                        <div
                            class="flex-1 bg-white dark:bg-dark-card p-4 rounded-xl border-l-4 border-primary shadow-sm">
                            <h5 class="font-bold text-slate-900 dark:text-white uppercase text-xs">Visi</h5>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Menjadi pusat ibadah dan
                                pendidikan Islam yang mampu menampung masyarakat dalam kegiatan berjamaah serta
                                membentuk generasi anak-anak yang berakhlak mulia dan berlandaskan nilai-nilai Islam.
                            </p>
                        </div>
                        <div class="flex-1 bg-white dark:bg-dark-card p-4 rounded-xl border-l-4 border-gold shadow-sm">
                            <h5 class="font-bold text-slate-900 dark:text-white uppercase text-xs">Misi</h5>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Menyediakan sarana ibadah yang
                                nyaman dan representatif bagi masyarakat untuk melaksanakan ibadah secara berjamaah
                                sekaligus menyelenggarakan pendidikan serta pembinaan keislaman bagi anak-anak sejak
                                usia dini.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col gap-6 h-full">
                    <div
                        class="relative group h-80 md:h-[374px] rounded-[2rem] overflow-hidden shadow-xl border-4 border-white dark:border-white/10">
                        <img src="img/prof1.jpeg"
                            class="w-full h-full object-cover transition duration-700 group-hover:scale-110"
                            alt="Profil Masjid 1">
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition duration-500"></div>
                    </div>

                    <div
                        class="relative group h-80 md:h-[374px] rounded-[2rem] overflow-hidden shadow-xl border-4 border-white dark:border-white/10">
                        <img src="img/prof2.jpeg"
                            class="w-full h-full object-cover transition duration-700 group-hover:scale-110"
                            alt="Profil Masjid 2">
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition duration-500"></div>
                    </div>
                </div>

            </div>

            <div class="overflow-x-auto pb-20 pt-10 px-4">
                <h3 class="text-2xl font-black text-center text-slate-900 dark:text-white uppercase mb-10">Struktur
                    Takmir Masjid</h3>
                <div class="org-tree w-max mx-auto md:w-auto min-w-[1000px]">
                    <ul>
                        <li>
                            <div class="org-node"><img src="img/ketrw.jpeg" class="profile-img-gray">
                                <h6 class="text-xs font-bold text-slate-800 dark:text-white">Ketua RW 14</h6>
                                <p class="text-[9px] text-slate-500 font-bold uppercase">Pelindung</p>
                            </div>
                            <ul>
                                <li>
                                    <div class="flex gap-4 justify-center">
                                        <div class="org-node"><img src="img/pen1.jpeg" class="profile-img-gray">
                                            <h6 class="text-xs font-bold text-slate-800 dark:text-white">H. M. Yusuf
                                            </h6>
                                            <p class="text-[9px] text-slate-500 font-bold uppercase">Penasehat</p>
                                        </div>
                                        <div class="org-node"><img src="img/pen2.jpeg" class="profile-img-gray">
                                            <h6 class="text-xs font-bold text-slate-800 dark:text-white">H. Gus Edi N.
                                            </h6>
                                            <p class="text-[9px] text-slate-500 font-bold uppercase">Penasehat</p>
                                        </div>
                                    </div>
                                    <ul>
                                        <li>
                                            <div
                                                class="org-node bg-green-50 dark:bg-green-900/20 border-green-200 dark:border-green-800">
                                                <img src="img/pk wido.jpeg" class="profile-img-gray">
                                                <h6 class="text-sm font-bold text-primary dark:text-green-400">Soerjo
                                                    Wido M.</h6>
                                                <p class="text-[10px] uppercase font-black">Ketua Takmir</p>
                                            </div>
                                            <ul>
                                                <li>
                                                    <div class="org-node"><img src="img/waket.jpeg"
                                                            class="profile-img-gray">
                                                        <h6 class="text-xs font-bold text-slate-800 dark:text-white">H.
                                                            Dandit S.</h6>
                                                        <p class="text-[9px] text-slate-500 font-bold uppercase">Wakil
                                                            Ketua</p>
                                                    </div>
                                                    <ul>
                                                        <li>
                                                            <div class="flex gap-2">
                                                                <div class="org-node"><img src="img/puguh.jpeg"
                                                                        class="profile-img-gray">
                                                                    <h6 class="text-xs font-bold dark:text-white">H.
                                                                        Puguh</h6>
                                                                    <p class="text-[9px] font-bold">Sekretaris 1</p>
                                                                </div>
                                                                <div class="org-node"><img
                                                                        src="https://via.placeholder.com/150/CCCCCC?text=User"
                                                                        class="profile-img-gray">
                                                                    <h6 class="text-xs font-bold dark:text-white">H.
                                                                        Sutejo</h6>
                                                                    <p class="text-[9px] font-bold">Sekretaris 2</p>
                                                                </div>
                                                            </div>
                                                            <ul>
                                                                <li>
                                                                    <div
                                                                        class="org-node bg-blue-50 dark:bg-blue-900/10">
                                                                        <h6
                                                                            class="text-[10px] font-bold dark:text-white">
                                                                            PERIBADATAN</h6>
                                                                        <p class="text-[9px]">H. Sucipto • Rindang</p>
                                                                    </div>
                                                                    <ul class="flex flex-col gap-4 mt-4">
                                                                        <li>
                                                                            <div class="org-node">
                                                                                <h6
                                                                                    class="text-[10px] font-bold dark:text-white">
                                                                                    PEMBANGUNAN</h6>
                                                                                <p class="text-[9px]">H. Suprapto • H.
                                                                                    Abdullah • Hariadi</p>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="org-node">
                                                                                <h6
                                                                                    class="text-[10px] font-bold dark:text-white">
                                                                                    PEMBINAAN MUSLIMAH</h6>
                                                                                <p class="text-[9px]">Hj. Sri Fatmawati
                                                                                    Asri</p>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="org-node">
                                                                                <h6
                                                                                    class="text-[10px] font-bold dark:text-white">
                                                                                    KONSUMSI</h6>
                                                                                <p class="text-[9px]">Hj. Aini K. • Hj.
                                                                                    Titik I. • Kanti</p>
                                                                            </div>
                                                                        </li>
                                                                    </ul>
                                                                </li>
                                                                <li>
                                                                    <div
                                                                        class="org-node bg-yellow-50 dark:bg-yellow-900/10">
                                                                        <h6
                                                                            class="text-[10px] font-bold dark:text-white">
                                                                            PENDIDIKAN</h6>
                                                                        <p class="text-[9px]">Nurul Huda • Alfa</p>
                                                                    </div>
                                                                    <ul class="flex flex-col gap-4 mt-4">
                                                                        <li>
                                                                            <div class="org-node">
                                                                                <h6
                                                                                    class="text-[10px] font-bold dark:text-white">
                                                                                    PEMELIHARAAN & INV.</h6>
                                                                                <p class="text-[9px]">M. Agus • Hendro •
                                                                                    Pujianto</p>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="org-node">
                                                                                <h6
                                                                                    class="text-[10px] font-bold dark:text-white">
                                                                                    KEAMANAN</h6>
                                                                                <p class="text-[9px]">H. M. Asri •
                                                                                    Lingga W.</p>
                                                                            </div>
                                                                        </li>
                                                                    </ul>
                                                                </li>
                                                            </ul>
                                                        </li>

                                                        <li>
                                                            <div class="flex gap-2">
                                                                <div class="org-node"><img src="img/bend1.jpeg"
                                                                        class="profile-img-gray">
                                                                    <h6 class="text-xs font-bold dark:text-white">H.
                                                                        Handri P.</h6>
                                                                    <p class="text-[9px] font-bold">Bendahara 1</p>
                                                                </div>
                                                                <div class="org-node"><img src="img/bend2.jpeg"
                                                                        class="profile-img-gray">
                                                                    <h6 class="text-xs font-bold dark:text-white">Kukuk
                                                                    </h6>
                                                                    <p class="text-[9px] font-bold">Bendahara 2</p>
                                                                </div>
                                                            </div>
                                                            <ul>
                                                                <li>
                                                                    <div
                                                                        class="org-node bg-purple-50 dark:bg-purple-900/10">
                                                                        <h6
                                                                            class="text-[10px] font-bold dark:text-white">
                                                                            PEMUDA MASJID</h6>
                                                                        <p class="text-[9px]">Aji • Rizal</p>
                                                                    </div>
                                                                    <ul class="flex flex-col gap-4 mt-4">
                                                                        <li>
                                                                            <div class="org-node">
                                                                                <h6
                                                                                    class="text-[10px] font-bold dark:text-white">
                                                                                    SARPRAS</h6>
                                                                                <p class="text-[9px]">Heru • Nur Chozin
                                                                                    • Dodik P.</p>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="org-node">
                                                                                <h6
                                                                                    class="text-[10px] font-bold dark:text-white">
                                                                                    HUMAS & SOSIAL</h6>
                                                                                <p class="text-[9px]">M. Iksan • Dimas •
                                                                                    Nurwulan • Yanuarto</p>
                                                                            </div>
                                                                        </li>
                                                                    </ul>
                                                                </li>
                                                                <li>
                                                                    <div
                                                                        class="org-node bg-pink-50 dark:bg-pink-900/10">
                                                                        <h6
                                                                            class="text-[10px] font-bold dark:text-white">
                                                                            PEMBINAAN ANAK</h6>
                                                                        <p class="text-[9px]">Hj. Chusnul. K • Sitonah
                                                                        </p>
                                                                    </div>
                                                                    <ul class="flex flex-col gap-4 mt-4">
                                                                        <li>
                                                                            <div class="org-node">
                                                                                <h6
                                                                                    class="text-[10px] font-bold dark:text-white">
                                                                                    KEBERSIHAN</h6>
                                                                                <p class="text-[9px]">Sunir • Agus
                                                                                    Rifa'i</p>
                                                                            </div>
                                                                        </li>
                                                                        <li>
                                                                            <div class="org-node">
                                                                                <h6
                                                                                    class="text-[10px] font-bold dark:text-white">
                                                                                    KESEHATAN</h6>
                                                                                <p class="text-[9px]">Sukemi • Imam. S•
                                                                                    Roni</p>
                                                                            </div>
                                                                        </li>
                                                                    </ul>
                                                                </li>
                                                            </ul>
                                                        </li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="footer-sosmed">
            <div class="container mx-auto px-6 text-center">
                <h4 class="text-sm font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-6">Ikuti
                    Media Sosial Kami</h4>
                <div class="flex justify-center gap-4 flex-wrap">
                    <a href="https://wa.me/<?= $kontak_wa; ?>" target="_blank"
                        class="sosmed-link bg-white dark:bg-white/5 dark:text-slate-300"><i
                            class="fab fa-whatsapp sosmed-icon text-green-600"></i> +62 821-4621-4846</a>
                    <a href="https://www.instagram.com/masjid_asysyuhada_sawojajar?igsh=OTVyazR6NTZzem52"
                        target="_blank" class="sosmed-link bg-white dark:bg-white/5 dark:text-slate-300"><i
                            class="fab fa-instagram sosmed-icon text-pink-600"></i> masjid_asysyuhada_sawojajar</a>
                    <a href="https://youtube.com/@masjidasysyuhadasawojajar?si=Jc_KYomYS_34ys_q" target="_blank"
                        class="sosmed-link bg-white dark:bg-white/5 dark:text-slate-300"><i
                            class="fab fa-youtube sosmed-icon text-red-600"></i> Masjid Asy Syuhada Sawojajar</a>
                </div>
                <p class="text-xs text-slate-400 dark:text-slate-300 mt-8 font-medium">© 2026 Masjid Asy-Syuhada'
                    Malang.</p>
            </div>
        </div>
    </section>

    <section id="kegiatan" class="page-section">
        <div class="container mx-auto px-6 py-6 min-h-[calc(100vh-140px)]">
            <div
                class="bg-primary dark:bg-dark-card rounded-[2.5rem] p-8 mb-16 text-white shadow-2xl relative overflow-hidden border border-white/10">
                <div
                    class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10">
                </div>
                <div class="relative z-10 text-center">
                    <h3
                        class="text-xl font-bold mb-8 uppercase tracking-widest text-gold flex justify-center items-center gap-2">
                        <i class="far fa-clock"></i> Jadwal Sholat Hari Ini
                    </h3>
                    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                        <div class="bg-white/10 backdrop-blur-sm p-4 rounded-2xl">
                            <p class="text-[10px] uppercase font-bold text-gray-400">Subuh</p>
                            <h4 class="text-2xl font-black mt-1" id="subuh">--:--</h4>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm p-4 rounded-2xl">
                            <p class="text-[10px] uppercase font-bold text-gray-400">Dzuhur</p>
                            <h4 class="text-2xl font-black mt-1" id="dzuhur">--:--</h4>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm p-4 rounded-2xl">
                            <p class="text-[10px] uppercase font-bold text-gray-400">Ashar</p>
                            <h4 class="text-2xl font-black mt-1" id="ashar">--:--</h4>
                        </div>
                        <div
                            class="bg-white/10 backdrop-blur-sm p-4 rounded-2xl border-2 border-gold transform scale-105 shadow-lg">
                            <p class="text-[10px] uppercase font-bold text-gold">Maghrib</p>
                            <h4 class="text-2xl font-black mt-1" id="maghrib">--:--</h4>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm p-4 rounded-2xl">
                            <p class="text-[10px] uppercase font-bold text-gray-400">Isya</p>
                            <h4 class="text-2xl font-black mt-1" id="isya">--:--</h4>
                        </div>
                    </div>
                    <p class="mt-6 text-[10px] font-bold text-slate-400 uppercase tracking-widest" id="current-date">
                        Memuat Tanggal...</p>
                </div>
            </div>

            <div class="text-center mb-10 dark:bg-slate-800/50 dark:p-4 dark:rounded-2xl dark:mx-4">
                <h3 class="text-3xl font-black text-slate-900 dark:text-white uppercase">Kegiatan Rutinan</h3>
                <p class="text-slate-500 dark:text-slate-200 mt-2 text-sm">Klik ikon untuk melihat dokumentasi.</p>
            </div>

            <div
                class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 max-w-6xl mx-auto pb-16 border-b border-slate-200 dark:border-white/10 mb-16">
                <div onclick="openActivityDetail('istighosah')"
                    class="feature-card bg-white dark:bg-dark-card p-8 rounded-[2rem] shadow-sm border border-slate-100 dark:border-white/5 hover:border-primary dark:hover:border-gold cursor-pointer text-center group">
                    <div
                        class="w-16 h-16 bg-green-100 dark:bg-primary/20 text-primary dark:text-gold rounded-2xl flex items-center justify-center text-3xl mb-6 mx-auto group-hover:scale-110 transition">
                        <i class="fas fa-hands-praying"></i>
                    </div>
                    <h4 class="font-bold text-lg text-slate-800 dark:text-white mb-1">Istighosah</h4>
                    <span
                        class="text-xs font-bold text-primary bg-green-50 dark:bg-primary/20 dark:text-primary-light px-3 py-1 rounded-full">Rabu
                        Malam</span>
                </div>
                <div onclick="openActivityDetail('yasin')"
                    class="feature-card bg-white dark:bg-dark-card p-8 rounded-[2rem] shadow-sm border border-slate-100 dark:border-white/5 hover:border-blue-500 cursor-pointer text-center group">
                    <div
                        class="w-16 h-16 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded-2xl flex items-center justify-center text-3xl mb-6 mx-auto group-hover:scale-110 transition">
                        <i class="fas fa-users-rays"></i>
                    </div>
                    <h4 class="font-bold text-lg text-slate-800 dark:text-white mb-1">Yasin & Tahlil</h4>
                    <span
                        class="text-xs font-bold text-blue-600 bg-blue-50 dark:bg-blue-900/30 dark:text-blue-300 px-3 py-1 rounded-full">Kamis
                        Malam</span>
                </div>
                <div onclick="openActivityDetail('ibu')"
                    class="feature-card bg-white dark:bg-dark-card p-8 rounded-[2rem] shadow-sm border border-slate-100 dark:border-white/5 hover:border-pink-500 cursor-pointer text-center group">
                    <div
                        class="w-16 h-16 bg-pink-100 dark:bg-pink-900/30 text-pink-700 dark:text-pink-400 rounded-2xl flex items-center justify-center text-3xl mb-6 mx-auto group-hover:scale-110 transition">
                        <i class="fas fa-female"></i>
                    </div>
                    <h4 class="font-bold text-lg text-slate-800 dark:text-white mb-1">Kajian Muslimah</h4>
                    <span
                        class="text-xs font-bold text-pink-600 bg-pink-50 dark:bg-pink-900/30 dark:text-pink-300 px-3 py-1 rounded-full">Jumat
                        Sore</span>
                </div>
                <div onclick="openActivityDetail('subuh')"
                    class="feature-card bg-white dark:bg-dark-card p-8 rounded-[2rem] shadow-sm border border-slate-100 dark:border-white/5 hover:border-gold cursor-pointer text-center group">
                    <div
                        class="w-16 h-16 bg-orange-100 dark:bg-orange-900/30 text-orange-700 dark:text-orange-400 rounded-2xl flex items-center justify-center text-3xl mb-6 mx-auto group-hover:scale-110 transition">
                        <i class="fab fa-youtube"></i>
                    </div>
                    <h4 class="font-bold text-lg text-slate-800 dark:text-white mb-1">Kajian Subuh</h4>
                    <span
                        class="text-xs font-bold text-orange-600 bg-orange-50 dark:bg-orange-900/30 dark:text-orange-300 px-3 py-1 rounded-full">Sabtu
                        & Ahad</span>
                </div>
            </div>

            <div class="text-center mb-10 dark:bg-slate-800/50 dark:p-4 dark:rounded-2xl max-w-6xl mx-auto">
                <h3 class="text-2xl font-black text-slate-900 dark:text-white uppercase">Program Unggulan</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 max-w-6xl mx-auto">
                <div onclick="openActivityDetail('tpq')"
                    class="feature-card bg-white dark:bg-dark-card p-6 rounded-3xl shadow-sm border border-slate-100 dark:border-white/5 hover:border-blue-500 transition group flex flex-col items-center text-center cursor-pointer">
                    <div
                        class="w-16 h-16 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 rounded-2xl flex items-center justify-center text-2xl group-hover:scale-110 transition mb-4">
                        <i class="fas fa-child"></i>
                    </div>
                    <h4 class="font-bold text-lg text-slate-800 dark:text-white">Taman Pendidikan Al-Qur’an</h4>
                    <span
                        class="text-[10px] font-bold text-blue-600 bg-blue-50 dark:bg-slate-700 dark:text-blue-400 px-2 py-1 rounded inline-block">Senin-Kamis,
                        16.00</span>
                </div>
                <div onclick="openActivityDetail('jumat')"
                    class="feature-card bg-white dark:bg-dark-card p-6 rounded-3xl shadow-sm border border-slate-100 dark:border-white/5 hover:border-orange-500 transition group flex flex-col items-center text-center cursor-pointer">
                    <div
                        class="w-16 h-16 bg-orange-100 dark:bg-orange-900/30 text-orange-700 dark:text-orange-400 rounded-2xl flex items-center justify-center text-2xl group-hover:scale-110 transition mb-4">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>
                    <h4 class="font-bold text-lg text-slate-800 dark:text-white">Jumat Berkah</h4>
                    <span
                        class="text-[10px] font-bold text-orange-600 bg-orange-50 dark:bg-slate-700 dark:text-orange-400 px-2 py-1 rounded mt-2 inline-block">Jumat,
                        11.00</span>
                </div>
                <div onclick="openActivityDetail('phbi')"
                    class="feature-card bg-white dark:bg-dark-card p-6 rounded-3xl shadow-sm border border-slate-100 dark:border-white/5 hover:border-purple-500 transition group flex flex-col items-center text-center cursor-pointer">
                    <div
                        class="w-16 h-16 bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-400 rounded-2xl flex items-center justify-center text-2xl group-hover:scale-110 transition mb-4">
                        <i class="fas fa-star-and-crescent"></i>
                    </div>
                    <h4 class="font-bold text-lg text-slate-800 dark:text-white">PHBI</h4>
                    <span
                        class="text-[10px] font-bold text-purple-600 bg-purple-50 dark:bg-slate-700 dark:text-purple-400 px-2 py-1 rounded inline-block">Insidental</span>
                </div>
                <div onclick="openActivityDetail('khitan')"
                    class="feature-card bg-white dark:bg-dark-card p-6 rounded-3xl shadow-sm border border-slate-100 dark:border-white/5 hover:border-red-500 transition group flex flex-col items-center text-center cursor-pointer">
                    <div
                        class="w-16 h-16 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 rounded-2xl flex items-center justify-center text-2xl group-hover:scale-110 transition mb-4">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <h4 class="font-bold text-lg text-slate-800 dark:text-white">Khitanan Massal</h4>
                    <span
                        class="text-[10px] font-bold text-red-600 bg-red-50 dark:bg-slate-700 dark:text-red-400 px-2 py-1 rounded inline-block">Tahunan</span>
                </div>
            </div>
        </div>

        <div class="footer-sosmed">
            <div class="container mx-auto px-6 text-center">
                <h4 class="text-sm font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-6">Ikuti
                    Media Sosial Kami</h4>
                <div class="flex justify-center gap-4 flex-wrap">
                    <a href="https://wa.me/<?= $kontak_wa; ?>" target="_blank"
                        class="sosmed-link bg-white dark:bg-white/5 dark:text-slate-300"><i
                            class="fab fa-whatsapp sosmed-icon text-green-600"></i> +62 821-4621-4846</a>
                    <a href="https://www.instagram.com/masjid_asysyuhada_sawojajar?igsh=OTVyazR6NTZzem52"
                        target="_blank" class="sosmed-link bg-white dark:bg-white/5 dark:text-slate-300"><i
                            class="fab fa-instagram sosmed-icon text-pink-600"></i> masjid_asysyuhada_sawojajar</a>
                    <a href="https://youtube.com/@masjidasysyuhadasawojajar?si=Jc_KYomYS_34ys_q" target="_blank"
                        class="sosmed-link bg-white dark:bg-white/5 dark:text-slate-300"><i
                            class="fab fa-youtube sosmed-icon text-red-600"></i> Masjid Asy Syuhada Sawojajar</a>
                </div>
                <p class="text-xs text-slate-400 dark:text-slate-300 mt-8 font-medium">© 2026 Masjid Asy-Syuhada'
                    Malang.</p>
            </div>
        </div>
    </section>

    <section id="fasilitas" class="page-section">
        <div class="container mx-auto px-6 py-10 min-h-[calc(100vh-140px)]">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-black text-primary dark:text-green-400 uppercase tracking-tight">Fasilitas
                    Masjid</h2>
                <div class="w-24 h-1.5 bg-gold mx-auto mt-4 rounded-full"></div>
                <p class="text-slate-500 dark:text-slate-400 mt-4 font-medium">Klik pada ikon untuk melihat detail
                    fasilitas.</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div onclick="openFasilitas('ac')"
                    class="feature-card bg-white dark:bg-dark-card p-8 rounded-3xl text-center cursor-pointer group border-slate-100 dark:border-white/5">
                    <i class="fas fa-kaaba text-4xl text-green-600 mb-4 block group-hover:scale-110 transition"></i>
                    <h3 class="font-bold text-sm text-slate-800 dark:text-white">Ruang Utama AC</h3>
                </div>
                <div onclick="openFasilitas('parkir')"
                    class="feature-card bg-white dark:bg-dark-card p-8 rounded-3xl text-center cursor-pointer group border-slate-100 dark:border-white/5">
                    <i
                        class="fas fa-parking text-4xl text-slate-600 dark:text-slate-400 mb-4 block group-hover:scale-110 transition"></i>
                    <h3 class="font-bold text-sm text-slate-800 dark:text-white">Parkir Luas</h3>
                </div>
                <div onclick="openFasilitas('perpus')"
                    class="feature-card bg-white dark:bg-dark-card p-8 rounded-3xl text-center cursor-pointer group border-slate-100 dark:border-white/5">
                    <i class="fas fa-book text-4xl text-yellow-600 mb-4 block group-hover:scale-110 transition"></i>
                    <h3 class="font-bold text-sm text-slate-800 dark:text-white">Perpustakaan</h3>
                </div>
                <div onclick="openFasilitas('wifi')"
                    class="feature-card bg-white dark:bg-dark-card p-8 rounded-3xl text-center cursor-pointer group border-slate-100 dark:border-white/5">
                    <i class="fas fa-wifi text-4xl text-blue-600 mb-4 block group-hover:scale-110 transition"></i>
                    <h3 class="font-bold text-sm text-slate-800 dark:text-white">Free WiFi</h3>
                </div>
                <div onclick="openFasilitas('air')"
                    class="feature-card bg-white dark:bg-dark-card p-8 rounded-3xl text-center cursor-pointer group border-slate-100 dark:border-white/5">
                    <i class="fas fa-tint text-4xl text-cyan-500 mb-4 block group-hover:scale-110 transition"></i>
                    <h3 class="font-bold text-sm text-slate-800 dark:text-white">Air Minum Gratis</h3>
                </div>
                <div onclick="openFasilitas('toilet')"
                    class="feature-card bg-white dark:bg-dark-card p-8 rounded-3xl text-center cursor-pointer group border-slate-100 dark:border-white/5">
                    <i
                        class="fas fa-restroom text-4xl text-slate-500 dark:text-slate-400 mb-4 block group-hover:scale-110 transition"></i>
                    <h3 class="font-bold text-sm text-slate-800 dark:text-white">Toilet Bersih</h3>
                </div>
                <div onclick="openFasilitas('akses')"
                    class="feature-card bg-white dark:bg-dark-card p-8 rounded-3xl text-center cursor-pointer group border-slate-100 dark:border-white/5">
                    <i class="fas fa-wheelchair text-4xl text-red-500 mb-4 block group-hover:scale-110 transition"></i>
                    <h3 class="font-bold text-sm text-slate-800 dark:text-white">Akses Disabilitas</h3>
                </div>
                <div onclick="openFasilitas('koperasi')"
                    class="feature-card bg-white dark:bg-dark-card p-8 rounded-3xl text-center cursor-pointer group border-slate-100 dark:border-white/5">
                    <i class="fas fa-store text-4xl text-orange-500 mb-4 block group-hover:scale-110 transition"></i>
                    <h3 class="font-bold text-sm text-slate-800 dark:text-white">Koperasi Umat</h3>
                </div>
            </div>
        </div>

        <div class="footer-sosmed">
            <div class="container mx-auto px-6 text-center">
                <h4 class="text-sm font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-6">Ikuti
                    Media Sosial Kami</h4>
                <div class="flex justify-center gap-4 flex-wrap">
                    <a href="https://wa.me/<?= $kontak_wa; ?>" target="_blank"
                        class="sosmed-link bg-white dark:bg-white/5 dark:text-slate-300"><i
                            class="fab fa-whatsapp sosmed-icon text-green-600"></i> +62 821-4621-4846</a>
                    <a href="https://www.instagram.com/masjid_asysyuhada_sawojajar?igsh=OTVyazR6NTZzem52"
                        target="_blank" class="sosmed-link bg-white dark:bg-white/5 dark:text-slate-300"><i
                            class="fab fa-instagram sosmed-icon text-pink-600"></i> masjid_asysyuhada_sawojajar</a>
                    <a href="https://youtube.com/@masjidasysyuhadasawojajar?si=Jc_KYomYS_34ys_q" target="_blank"
                        class="sosmed-link bg-white dark:bg-white/5 dark:text-slate-300"><i
                            class="fab fa-youtube sosmed-icon text-red-600"></i> Masjid Asy Syuhada Sawojajar</a>
                </div>
                <p class="text-xs text-slate-400 dark:text-slate-300 mt-8 font-medium">© 2026 Masjid Asy-Syuhada'
                    Malang.</p>
            </div>
        </div>
    </section>

    <section id="quran" class="page-section bg-white dark:bg-dark-bg px-6 py-10">
        <div class="container mx-auto">
            <div class="text-center mb-6">
                <h2 class="text-3xl font-black text-primary dark:text-green-400 uppercase">Al-Qur'an Digital</h2>
            </div>

            <div class="max-w-md mx-auto mb-10 relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-search text-gray-400"></i>
                </div>
                <input type="text" id="searchQuran" onkeyup="filterQuran()" placeholder="Cari surat (contoh: Yasin)..."
                    class="block w-full pl-10 pr-3 py-3 border border-gray-200 dark:border-slate-700 rounded-xl leading-5 bg-white dark:bg-slate-800 dark:text-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-primary focus:border-primary sm:text-sm shadow-sm transition">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 max-w-7xl mx-auto h-[600px] overflow-y-auto p-2 custom-scroll"
                id="quranList">
                <?php
                $data_quran = @file_get_contents('https://equran.id/api/v2/surat');
                $surat_list = [];
                if ($data_quran) {
                    $json = json_decode($data_quran, true);
                    if (isset($json['data']) && is_array($json['data'])) {
                        $surat_list = $json['data'];
                    } elseif (is_array($json)) {
                        $surat_list = $json;
                    }
                }
                if (!empty($surat_list)) {
                    foreach ($surat_list as $s):
                        if (!is_array($s))
                            continue;
                        $nomor = $s['nomor'] ?? 0;
                        $namaLatin = $s['namaLatin'] ?? 'Surat';
                        $namaArab = $s['nama'] ?? '';
                        $arti = $s['arti'] ?? '';
                        $ayat = $s['jumlahAyat'] ?? 0;
                        ?>
                                        <div onclick="bacaSurat(<?= $nomor; ?>, '<?= addslashes($namaLatin); ?>')"
                                            class="feature-card surat-item bg-white dark:bg-dark-card border-slate-200 dark:border-white/5 p-4 rounded-xl cursor-pointer group flex items-center gap-3"
                                            data-name="<?= strtolower($namaLatin); ?>">
                                            <div
                                                class="nomor-badge bg-green-50 dark:bg-slate-700 text-green-700 dark:text-green-400 border-green-100 dark:border-slate-600">
                                                <?= $nomor; ?>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <h4 class="font-bold text-slate-800 dark:text-slate-200 text-sm truncate"><?= $namaLatin; ?>
                                                </h4>
                                                <p class="text-[10px] text-slate-500 dark:text-slate-400 uppercase truncate"><?= $arti; ?></p>
                                            </div>
                                            <div class="text-right flex-shrink-0">
                                                <span class="font-arabic text-lg text-primary dark:text-green-400"><?= $namaArab; ?></span>
                                                <p class="text-[9px] font-bold text-slate-400"><?= $ayat; ?> Ay</p>
                                            </div>
                                        </div>
                            <?php endforeach;
                } else {
                    echo "<div class='col-span-full text-center py-20 text-red-500 font-bold'>Gagal memuat data. Cek koneksi internet.</div>";
                }
                ?>
            </div>
        </div>
    </section>

    <section id="infaq" class="page-section">
        <div class="container mx-auto px-6 py-10 max-w-5xl min-h-[calc(100vh-140px)]">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-black text-primary dark:text-green-400 uppercase">Infaq & Kontak</h2>
                <p class="text-slate-500 dark:text-slate-400">Salurkan donasi Anda & hubungi kami untuk informasi lebih
                    lanjut.</p>
            </div>

            <div class="grid md:grid-cols-2 gap-8">
                <div
                    class="bg-white dark:bg-dark-card p-8 rounded-[2.5rem] shadow-lg border border-slate-100 dark:border-white/10">
                    <h3
                        class="text-xl font-black text-slate-900 dark:text-white uppercase mb-6 flex items-center gap-3">
                        <i class="fas fa-donate text-gold"></i> Rekening Donasi
                    </h3>
                    <div class="space-y-8">
                        <div
                            class="bg-slate-50 dark:bg-white/5 p-6 rounded-3xl border border-slate-200 dark:border-white/5 text-center">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/a/a0/Bank_Syariah_Indonesia.svg"
                                class="h-8 mx-auto mb-4 bg-white p-1 rounded">
                            <p class="text-3xl font-mono font-black text-slate-800 dark:text-white tracking-widest">
                                <?= $norek_bsi; ?>
                            </p>
                            <p class="text-xs text-slate-500 dark:text-slate-400 font-bold mt-2 uppercase">a.n
                                <?= $an_rekening; ?>
                            </p>
                            <button onclick="navigator.clipboard.writeText('<?= $norek_bsi ?>'); alert('Tersalin!')"
                                class="mt-4 text-xs font-bold text-white bg-primary px-4 py-2 rounded-full hover:bg-green-700 transition">SALIN
                                NOMOR</button>
                        </div>

                        <div class="text-center">
                            <div class="bg-white p-4 border rounded-3xl shadow-md inline-block mb-4">
                                <img src="img/qris.jpeg" class="w-64 h-64 object-contain">
                            </div>
                            <h4 class="font-bold text-slate-800 dark:text-white text-sm">Scan QRIS Infaq</h4>
                        </div>
                    </div>
                </div>

                <div
                    class="bg-primary-dark p-10 rounded-[2.5rem] shadow-2xl text-white relative overflow-hidden flex flex-col justify-center">
                    <div
                        class="absolute top-0 right-0 p-40 bg-green-500 rounded-full blur-3xl opacity-20 -mr-20 -mt-20">
                    </div>
                    <h3 class="text-2xl font-black uppercase mb-8 flex items-center gap-3 relative z-10">
                        <i class="fas fa-map-location-dot text-gold"></i> Lokasi Kami
                    </h3>

                    <div class="space-y-8 relative z-10">
                        <div class="flex items-start gap-4">
                            <div
                                class="w-12 h-12 bg-white/10 rounded-full flex items-center justify-center flex-shrink-0 text-xl">
                                <i class="fas fa-map-marker-alt text-gold"></i>
                            </div>
                            <div>
                                <h5 class="font-bold text-base">Alamat Lengkap</h5>
                                <p class="text-sm text-slate-300 leading-relaxed mt-1">
                                    Jl. Danau Limboto A No. 5, Sawojajar, Kec. Kedungkandang, Kota Malang, Jawa Timur
                                    65154.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div
                                class="w-12 h-12 bg-white/10 rounded-full flex items-center justify-center flex-shrink-0 text-xl">
                                <i class="fab fa-whatsapp text-green-400"></i>
                            </div>
                            <div>
                                <h5 class="font-bold text-base">WhatsApp Center</h5>
                                <p class="text-sm text-slate-300 mt-1 mb-2">Konfirmasi Donasi & Layanan Umat</p>
                                <a href="https://wa.me/<?= $kontak_wa ?>" target="_blank"
                                    class="inline-block bg-green-600 hover:bg-green-500 px-6 py-2 rounded-xl text-xs font-bold transition shadow-lg">
                                    Hubungi Admin
                                </a>
                            </div>
                        </div>

                        <div class="h-48 rounded-2xl overflow-hidden shadow-lg border-2 border-white/20 mt-6">
                            <iframe
                                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3951.213662913464!2d112.65626531477393!3d-7.976824994254881!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd6285c5c1b68b5%3A0x6c6c6c6c6c6c6c6c!2sSawojajar%2C%20Malang!5e0!3m2!1sid!2sid!4v1620000000000!5m2!1sid!2sid"
                                width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-sosmed">
            <div class="container mx-auto px-6 text-center">
                <h4 class="text-sm font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-6">Ikuti
                    Media Sosial Kami</h4>
                <div class="flex justify-center gap-4 flex-wrap">
                    <a href="https://wa.me/<?= $kontak_wa; ?>" target="_blank"
                        class="sosmed-link bg-white dark:bg-white/5 dark:text-slate-300"><i
                            class="fab fa-whatsapp sosmed-icon text-green-600"></i> +62 821-4621-4846</a>
                    <a href="https://www.instagram.com/masjid_asysyuhada_sawojajar?igsh=OTVyazR6NTZzem52"
                        target="_blank" class="sosmed-link bg-white dark:bg-white/5 dark:text-slate-300"><i
                            class="fab fa-instagram sosmed-icon text-pink-600"></i> masjid_asysyuhada_sawojajar</a>
                    <a href="https://youtube.com/@masjidasysyuhadasawojajar?si=Jc_KYomYS_34ys_q" target="_blank"
                        class="sosmed-link bg-white dark:bg-white/5 dark:text-slate-300"><i
                            class="fab fa-youtube sosmed-icon text-red-600"></i> Masjid Asy Syuhada Sawojajar</a>
                </div>
                <p class="text-xs text-slate-400 dark:text-slate-300 mt-8 font-medium">© 2026 Masjid Asy-Syuhada'
                    Malang.</p>
            </div>
        </div>
    </section>

    <div id="modalBaca" class="fixed inset-0 z-[100] hidden bg-white dark:bg-dark-card flex flex-col">
        <div
            class="h-[80px] bg-white dark:bg-dark-card border-b dark:border-white/5 flex items-center justify-between px-6 shadow-sm flex-shrink-0">
            <div>
                <h3 id="judulSurat" class="text-xl font-black text-slate-800 dark:text-white">Nama Surat</h3>
                <p class="text-xs text-green-600 font-bold uppercase">Mode Baca</p>
            </div>
            <button onclick="document.getElementById('modalBaca').classList.add('hidden')"
                class="w-10 h-10 bg-slate-100 dark:bg-white/10 hover:bg-red-100 dark:hover:bg-red-900 hover:text-red-500 rounded-full flex items-center justify-center transition">
                <i class="fas fa-times dark:text-white"></i>
            </button>
        </div>
        <div id="isiAyat" class="flex-1 overflow-y-auto p-6 md:p-12 bg-slate-50 dark:bg-black/20 space-y-8"></div>
    </div>

    <div id="modalKegiatan" class="fixed inset-0 z-[100] hidden bg-white dark:bg-dark-card flex flex-col">
        <div
            class="h-[80px] bg-white dark:bg-dark-card border-b dark:border-white/5 flex items-center justify-between px-6 shadow-sm flex-shrink-0">
            <div>
                <h3 id="judulKegiatan" class="text-xl font-black text-slate-800 dark:text-white">Nama Kegiatan</h3>
                <p class="text-xs text-green-600 font-bold uppercase">Dokumentasi</p>
            </div>
            <button id="modalCloseBtn" onclick="document.getElementById('modalKegiatan').classList.add('hidden')"
                class="w-10 h-10 bg-slate-100 dark:bg-white/10 hover:bg-red-100 dark:hover:bg-red-900 hover:text-red-500 rounded-full flex items-center justify-center transition">
                <i class="fas fa-times dark:text-white"></i>
            </button>
        </div>
        <div class="flex-1 overflow-y-auto p-6 bg-slate-50 dark:bg-black/20 custom-scroll">
            <div class="container mx-auto max-w-5xl">
                <div id="galeriKegiatan" class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8"></div>
                <div id="deskripsiContainer"
                    class="bg-white dark:bg-dark-card p-8 rounded-3xl shadow-sm border border-slate-100 dark:border-white/5">
                    <h4 class="font-bold text-lg text-slate-800 dark:text-white mb-2">Deskripsi Kegiatan</h4>
                    <p id="deskripsiKegiatan"
                        class="text-slate-600 dark:text-slate-300 text-sm leading-relaxed mb-6 text-justify whitespace-pre-line">
                    </p>
                    <div id="youtubeContainer" class="hidden">
                        <a href="https://youtube.com/@masjidasysyuhadasawojajar?si=Jc_KYomYS_34ys_q" target="_blank"
                            class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white px-6 py-3 rounded-xl font-bold uppercase text-xs tracking-widest transition shadow-lg">
                            <i class="fab fa-youtube text-lg"></i> Tonton di YouTube
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="modalFasilitas" class="fixed inset-0 z-[100] hidden bg-white dark:bg-dark-card flex flex-col">
        <div
            class="h-[80px] bg-white dark:bg-dark-card border-b dark:border-white/5 flex items-center justify-between px-6 shadow-sm flex-shrink-0">
            <div>
                <h3 id="judulFasilitas" class="text-xl font-black text-slate-800 dark:text-white">Nama Fasilitas</h3>
                <p class="text-xs text-green-600 font-bold uppercase">Detail Fasilitas</p>
            </div>
            <button onclick="document.getElementById('modalFasilitas').classList.add('hidden')"
                class="w-10 h-10 bg-slate-100 dark:bg-white/10 hover:bg-red-100 dark:hover:bg-red-900 hover:text-red-500 rounded-full flex items-center justify-center transition">
                <i class="fas fa-times dark:text-white"></i>
            </button>
        </div>
        <div
            class="flex-1 overflow-y-auto p-6 md:p-10 bg-slate-50 dark:bg-black/20 custom-scroll flex items-center justify-center">
            <div class="container max-w-5xl w-full">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 h-auto md:h-[500px]">
                    <div
                        class="md:col-span-2 h-64 md:h-full rounded-[2rem] overflow-hidden shadow-xl group zoom-hover relative">
                        <img id="imgFasilitas1" src="" class="w-full h-full object-cover">
                        <div class="absolute bottom-0 left-0 w-full bg-gradient-to-t from-black/70 to-transparent p-8">
                            <h4 class="text-white font-black text-2xl" id="fasilitasTitleMain"></h4>
                            <p class="text-slate-200 text-sm mt-2" id="fasilitasDescMain"></p>
                        </div>
                    </div>
                    <div class="flex flex-col gap-6 h-full">
                        <div class="flex-1 rounded-[2rem] overflow-hidden shadow-lg group zoom-hover relative">
                            <img id="imgFasilitas2" src="" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 rounded-[2rem] overflow-hidden shadow-lg group zoom-hover relative">
                            <img id="imgFasilitas3" src="" class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // 0. THEME TOGGLE
        function toggleTheme() {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.theme = 'light';
            } else {
                document.documentElement.classList.add('dark');
                localStorage.theme = 'dark';
            }
        }

        // 1. SPA Navigation (Smooth)
        function switchPage(pageId) {
            document.querySelectorAll('.page-section').forEach(el => {
                el.classList.remove('active');
                el.classList.remove('fade-in');
            });

            const target = document.getElementById(pageId);
            if (target) {
                target.classList.add('active');
                setTimeout(() => {
                    target.classList.add('fade-in');
                    target.scrollTop = 0;
                }, 10);
            }

            document.querySelectorAll('.nav-item').forEach(el => el.classList.remove('active-nav'));
            const activeNav = document.getElementById('nav-' + pageId);
            if (activeNav) activeNav.classList.add('active-nav');
        }

        function toggleMobile() { document.getElementById('mobileNav').classList.toggle('hidden'); }

        // 2. Search Quran Function
        function filterQuran() {
            let input = document.getElementById('searchQuran').value.toLowerCase();
            let cards = document.querySelectorAll('.surat-item');

            cards.forEach(card => {
                let name = card.getAttribute('data-name');
                if (name.indexOf(input) > -1) {
                    card.style.display = "";
                } else {
                    card.style.display = "none";
                }
            });
        }

        // 3. Fasilitas Modal (Bento Grid)
        const fasilitasData = {
            'ac': { title: 'Ruang Utama', desc: 'Nyaman dan Sejuk dengan AC Central', imgs: ['https://images.unsplash.com/photo-1590076215667-875d4ef2d979?q=80&w=800', 'https://images.unsplash.com/photo-1542310503-623996773539?q=80&w=400', 'https://images.unsplash.com/photo-1519817650390-64a93db51149?q=80&w=400'] },
            'parkir': { title: 'Parkir Luas', desc: 'Aman dengan CCTV 24 Jam', imgs: ['https://images.unsplash.com/photo-1590674899505-1c5c41951f89?q=80&w=800', 'https://images.unsplash.com/photo-1470224114660-3f6686c562eb?q=80&w=400', 'https://images.unsplash.com/photo-1506521781263-d8422e82f27a?q=80&w=400'] },
            'perpus': { title: 'Perpustakaan', desc: 'Koleksi Kitab & Buku Islami', imgs: ['https://images.unsplash.com/photo-1507842217153-e52fbc5f0f7c?q=80&w=800', 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?q=80&w=400', 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?q=80&w=400'] },
            'wifi': { title: 'Free WiFi', desc: 'Akses Internet Cepat untuk Jamaah', imgs: ['https://images.unsplash.com/photo-1563013544-824ae1b704d3?q=80&w=800', 'https://images.unsplash.com/photo-1544197150-b99a580bb7a8?q=80&w=400', 'https://images.unsplash.com/photo-1558655146-d09347e92766?q=80&w=400'] },
            'air': { title: 'Air Minum', desc: 'Air Mineral Gratis & Segar', imgs: ['https://images.unsplash.com/photo-1548839140-29a749e1cf4d?q=80&w=800', 'https://images.unsplash.com/photo-1523362628408-3c7cdd45764c?q=80&w=400', 'https://images.unsplash.com/photo-1616118132534-381148898bb4?q=80&w=400'] },
            'toilet': { title: 'Toilet Bersih', desc: 'Terpisah Pria & Wanita, Higienis', imgs: ['https://images.unsplash.com/photo-1584622050111-993a426fbf0a?q=80&w=800', 'https://images.unsplash.com/photo-1507979944810-30514232266f?q=80&w=400', 'https://images.unsplash.com/photo-1631679706909-1844bbd07221?q=80&w=400'] },
            'akses': { title: 'Akses Disabilitas', desc: 'Ramah Kursi Roda & Lansia', imgs: ['https://images.unsplash.com/photo-1573497620053-ea5300f94f21?q=80&w=800', 'https://images.unsplash.com/photo-1613243555988-66d11630983c?q=80&w=400', 'https://images.unsplash.com/photo-1586775490184-b7913be163a9?q=80&w=400'] },
            'koperasi': { title: 'Koperasi Umat', desc: 'Menyediakan Kebutuhan Harian & Ibadah', imgs: ['https://images.unsplash.com/photo-1604719312566-b7e60926039c?q=80&w=800', 'https://images.unsplash.com/photo-1578916171728-46686eac8d58?q=80&w=400', 'https://images.unsplash.com/photo-1534452203293-494d7ddbf7e0?q=80&w=400'] }
        };

        function openFasilitas(id) {
            const data = fasilitasData[id];
            if (!data) return;

            document.getElementById('judulFasilitas').innerText = data.title;
            document.getElementById('fasilitasTitleMain').innerText = data.title;
            document.getElementById('fasilitasDescMain').innerText = data.desc;

            // Set Images
            document.getElementById('imgFasilitas1').src = data.imgs[0];
            document.getElementById('imgFasilitas2').src = data.imgs[1];
            document.getElementById('imgFasilitas3').src = data.imgs[2];

            document.getElementById('modalFasilitas').classList.remove('hidden');
        }


        // 4. Jadwal Sholat API
        async function getJadwal() {
            try {
                const d = new Date();
                const response = await fetch(`https://api.myquran.com/v2/sholat/jadwal/1633/${d.getFullYear()}/${d.getMonth() + 1}/${d.getDate()}`);
                const res = await response.json();
                const j = res.data.jadwal;
                const ids = ['subuh', 'dzuhur', 'ashar', 'maghrib', 'isya'];
                ids.forEach(id => { const el = document.getElementById(id); if (el) el.innerText = j[id]; });
                if (document.getElementById('current-date')) document.getElementById('current-date').innerText = j.tanggal;
            } catch (e) { console.log('Err Jadwal'); }
        }
        getJadwal();

        // 5. Baca Quran
        async function bacaSurat(nomor, nama) {
            const modal = document.getElementById('modalBaca');
            const container = document.getElementById('isiAyat');
            const judul = document.getElementById('judulSurat');
            modal.classList.remove('hidden');
            judul.innerText = `QS. ${nama}`;
            container.innerHTML = `<div class="text-center py-20"><i class="fas fa-spinner animate-spin text-3xl text-green-600"></i><p class="mt-2 text-xs font-bold text-slate-400">Memuat...</p></div>`;
            try {
                const res = await fetch(`https://equran.id/api/v2/surat/${nomor}`);
                const json = await res.json();
                const ayat = json.data.ayat;
                let html = '';
                if (nomor != 1 && nomor != 9) html += `<div class="text-center mb-10"><p class="font-arabic text-3xl text-slate-800 dark:text-white">بِسْمِ اللَّهِ الرَّحْمَنِ الرَّحِيمِ</p></div>`;
                ayat.forEach(a => {
                    html += `<div class="bg-white dark:bg-dark-card p-6 rounded-3xl border border-slate-100 dark:border-white/5 shadow-sm relative overflow-hidden mb-4"><div class="absolute top-0 left-0 bg-green-50 dark:bg-white/10 w-12 h-12 rounded-br-3xl flex items-center justify-center font-bold text-green-700 dark:text-green-400 text-sm">${a.nomorAyat}</div><div class="mt-4 mb-4 text-right"><p class="font-arabic text-3xl md:text-4xl leading-[2.5] text-slate-900 dark:text-white" dir="rtl">${a.teksArab}</p></div><div class="pt-4 border-t border-dashed border-slate-200 dark:border-white/10"><p class="text-sm text-slate-600 dark:text-slate-300 italic">"${a.teksIndonesia}"</p></div></div>`;
                });
                container.innerHTML = html;
            } catch (e) { container.innerHTML = `<div class="text-center py-20 text-red-500 font-bold">Gagal memuat ayat.</div>`; }
        }

        // 6. Data Kegiatan & Modal
        const kegiatanData = {
            'istighosah': {
                title: 'Istighosah Rutin',
                desc: `Istighosah rutin merupakan kegiatan keagamaan yang dilaksanakan setiap hari Rabu malam setelah salat Magrib sebagai upaya mendekatkan diri kepada Allah SWT melalui dzikir, istighfar, shalawat, dan doa bersama. Kegiatan ini menjadi sarana spiritual bagi jamaah untuk memohon pertolongan, ampunan, serta rahmat Allah SWT dalam menghadapi berbagai persoalan kehidupan.

Istighosah mengajarkan umat Islam untuk senantiasa kembali kepada Allah SWT, mengakui kelemahan diri, serta memperkuat sikap tawakal dan keikhlasan. Dengan berkumpul dan berdoa bersama, diharapkan jamaah memperoleh ketenangan hati, memperkuat iman, serta mempererat ukhuwah Islamiyah di lingkungan masjid dan masyarakat sekitar.

Kegiatan ini terbuka untuk seluruh jamaah dan masyarakat umum, dan diharapkan dapat menjadi amal ibadah yang membawa keberkahan, keselamatan, serta kebaikan bagi pribadi, keluarga, dan umat Islam secara luas.

“Dan mintalah pertolongan kepada Allah dengan sabar dan salat. Dan sesungguhnya yang demikian itu sungguh berat, kecuali bagi orang-orang yang khusyuk.”
(QS. Al-Baqarah: 45)`,
                youtube: false,
                images: Array(8).fill('https://images.unsplash.com/photo-1609599006353-e629aaabfeae?q=80&w=400')
            },
            'yasin': {
                title: 'Yasin & Tahlil',
                desc: `Kegiatan Yasin dan Tahlil rutin dilaksanakan setiap malam Jumat (Kamis malam) setelah salat Magrib sebagai bentuk ibadah bersama untuk meningkatkan keimanan serta mempererat ukhuwah Islamiyah di lingkungan masjid dan masyarakat sekitar. Kegiatan ini diisi dengan pembacaan Surat Yasin, tahlil, tahmid, tasbih, shalawat, serta doa bersama yang dipanjatkan dengan penuh kekhusyukan.

Melalui kegiatan Yasin dan Tahlil, jamaah diajak untuk senantiasa mengingat Allah SWT, mendoakan kaum muslimin dan muslimat, khususnya para leluhur dan keluarga yang telah wafat, serta memohon keberkahan, ampunan, dan rahmat Allah SWT. Kegiatan ini juga menjadi sarana untuk menanamkan nilai kebersamaan, kepedulian sosial, dan semangat beribadah secara berjamaah.

Yasin dan Tahlil terbuka untuk seluruh jamaah dan masyarakat umum, dan diharapkan dapat menjadi wasilah turunnya ketenangan hati, keberkahan hidup, serta memperkuat ikatan spiritual dan sosial antar sesama umat Islam.

“Bacalah apa yang telah diwahyukan kepadamu, yaitu Kitab (Al-Qur’an), dan dirikanlah salat. Sesungguhnya salat itu mencegah dari perbuatan keji dan mungkar. Dan sungguh, mengingat Allah itu lebih besar (keutamaannya).”
(QS. Al-‘Ankabut: 45)`,
                youtube: false,
                images: Array(8).fill('https://images.unsplash.com/photo-1621252179027-94459d27d3ee?q=80&w=400')
            },
            'ibu': {
                title: 'Kajian Muslimah',
                desc: `Kajian Jamaah Ibu-Ibu merupakan kegiatan keagamaan yang dilaksanakan secara rutin setiap hari Jumat sore di masjid. Kegiatan ini diisi dengan pembacaan Surat Yasin, tahlil, dzikir bersama, serta kajian keislaman yang bertujuan untuk menambah pemahaman agama dan memperkuat keimanan jamaah ibu-ibu.

Melalui kajian ini, para jamaah diajak untuk meningkatkan kualitas ibadah, memperdalam ilmu agama, serta mempererat silaturahmi antar sesama. Selain sebagai sarana menuntut ilmu, kegiatan ini juga menjadi wadah untuk saling mendoakan, khususnya bagi keluarga, kaum muslimin dan muslimat, serta para leluhur yang telah wafat.

Kajian Jamaah Ibu-Ibu diharapkan dapat menjadi ruang yang nyaman dan penuh keberkahan bagi para ibu untuk memperkuat spiritualitas, membentuk akhlak mulia dalam keluarga, serta menanamkan nilai-nilai keislaman dalam kehidupan sehari-hari.

“Dan orang-orang yang datang setelah mereka berkata: ‘Ya Tuhan kami, ampunilah kami dan saudara-saudara kami yang telah beriman lebih dahulu dari kami.’”
(QS. Al-Hasyr: 10)`,
                youtube: false,
                images: ["img/kaj1.jpeg", "img/kaj2.jpeg", "img/kaj3.jpeg", "img/kaj4.jpeg", "img/kaj5.jpeg", "img/kaj6.jpeg", "img/kaj7.jpeg", "img/kaj8.jpeg"]
            },
            'subuh': {
                title: 'Kajian Subuh',
                desc: `Kajian Subuh Kitab Kuning merupakan kegiatan keilmuan yang dilaksanakan secara rutin setiap hari Sabtu dan Ahad pagi setelah salat Subuh. Kegiatan ini bertujuan untuk memperdalam pemahaman jamaah terhadap khazanah keilmuan Islam klasik melalui pembahasan kitab-kitab kuning yang menjadi rujukan para ulama dalam bidang akidah, fikih, akhlak, dan tasawuf.

Dalam kajian ini, kitab yang dibahas berganti setiap pekan, sehingga jamaah memperoleh wawasan keislaman yang beragam dan menyeluruh. Materi disampaikan secara bertahap dan disesuaikan dengan kebutuhan jamaah, dengan penjelasan yang mudah dipahami namun tetap berlandaskan pada sumber-sumber keilmuan yang otoritatif.

Kajian Subuh ini diharapkan dapat menjadi sarana menumbuhkan semangat menuntut ilmu, membiasakan diri mengawali hari dengan majelis ilmu, serta membentuk pribadi muslim yang berilmu, berakhlak mulia, dan istiqamah dalam beribadah. Kegiatan ini terbuka untuk seluruh jamaah dan masyarakat umum yang ingin menambah ilmu dan memperdalam pemahaman agama Islam.

“Menuntut ilmu itu wajib bagi setiap muslim.”
(HR. Ibnu Majah)`,
                youtube: true,
                images: ['img/kajian 1.jpeg', 'img/kajian 2.jpeg', 'img/kajian 3.jpeg', 'img/kajian 4.jpeg', 'img/kajian 5.jpeg', 'img/kajian 6.jpeg', 'img/kajian 7.jpeg', 'img/kajian 8.jpeg']
            },
            'tpq': {
                title: 'Taman Pendidikan Al-Qur’an',
                desc: `TPQ (Taman Pendidikan Al-Qur’an) merupakan kegiatan pendidikan keagamaan bagi anak-anak yang dilaksanakan secara rutin setiap hari Senin sampai Kamis pada pukul 15.30 WIB (setengah empat sore). Kegiatan ini bertujuan untuk menanamkan kecintaan terhadap Al-Qur’an sejak usia dini serta membentuk karakter anak yang berakhlak mulia dan berlandaskan nilai-nilai Islam.

Dalam kegiatan TPQ, anak-anak dibimbing untuk belajar membaca Al-Qur’an sesuai kaidah tajwid, menghafal doa-doa harian, surat-surat pendek, serta mengenal dasar-dasar akidah dan akhlak Islam. Pembelajaran disampaikan secara bertahap, menyenangkan, dan disesuaikan dengan usia serta kemampuan masing-masing santri.

TPQ diharapkan menjadi sarana yang positif dan aman bagi anak-anak untuk mengisi waktu sore dengan kegiatan yang bermanfaat, sekaligus sebagai bekal pembentukan generasi Qur’ani yang cerdas, beriman, dan berakhlak baik. Kegiatan ini terbuka bagi anak-anak dari lingkungan sekitar masjid dan masyarakat umum.

“Dan sungguh, telah Kami mudahkan Al-Qur’an untuk peringatan, maka adakah orang yang mau mengambil pelajaran?”
(QS. Al-Qamar: 17)`,
                youtube: false,
                images: ['img/tpq1.jpeg', 'img/tpq2.jpeg', 'img/tpq3.jpeg', 'img/tpq4.jpeg', 'img/tpq5.jpeg', 'img/tpq6.jpeg', 'img/tpq7.jpeg', 'img/tpq8.jpeg']
            },
            'jumat': {
                title: 'Jumat Berkah',
                desc: `Jumat Berkah merupakan kegiatan sosial keagamaan yang dilaksanakan setiap hari Jumat dengan membagikan makanan dan minuman kepada jamaah setelah pelaksanaan salat Jumat. Kegiatan ini bertujuan untuk menumbuhkan semangat berbagi, kepedulian sosial, serta mempererat ukhuwah Islamiyah di tengah masyarakat.

Melalui kegiatan Jumat Berkah, jamaah diajak untuk saling membantu dan berbagi rezeki sebagai bentuk rasa syukur atas nikmat yang telah Allah SWT berikan. Selain memberikan manfaat secara langsung kepada jamaah, kegiatan ini juga menjadi sarana untuk menghidupkan nilai-nilai kebaikan, sedekah, dan kepedulian terhadap sesama, khususnya di hari Jumat yang penuh keberkahan.

Diharapkan kegiatan Jumat Berkah dapat menjadi amal jariyah yang terus mengalir pahalanya, membawa keberkahan bagi para donatur, panitia, dan penerima, serta menjadi budaya kebaikan yang tumbuh dan berkelanjutan di lingkungan masjid.

“Perumpamaan orang-orang yang menginfakkan hartanya di jalan Allah adalah seperti sebutir biji yang menumbuhkan tujuh tangkai, pada tiap-tiap tangkai terdapat seratus biji. Allah melipatgandakan bagi siapa yang Dia kehendaki.”
(QS. Al-Baqarah: 261)`,
                youtube: false,
                images: ['img/jumat1.jpeg', 'img/jumat2.jpeg', 'img/jumat6.jpeg', 'img/jumat4.jpeg', 'img/jumat5.jpeg', 'img/jumat8.jpeg', 'img/jumat7.jpeg', 'img/jumat3.jpeg']
            },
            'phbi': {
                title: 'Peringatan Hari Besar Islam (PHBI)',
                desc: 'Pilih acara PHBI untuk melihat dokumentasi.',
                youtube: false,
                isMenu: true
            },
            'maulid': {
                title: 'Maulid Nabi',
                desc: `Peringatan Maulid Nabi Muhammad SAW merupakan kegiatan keagamaan yang diselenggarakan untuk mengenang kelahiran Rasulullah SAW sekaligus meneladani akhlak, perjuangan, dan ajaran beliau. Kegiatan ini menjadi momentum bagi jamaah untuk meningkatkan kecintaan kepada Nabi Muhammad SAW serta mengamalkan sunnah-sunnah beliau dalam kehidupan sehari-hari.

Peringatan Maulid Nabi biasanya diisi dengan pembacaan shalawat, ceramah keagamaan, doa bersama, serta pengajian yang mengangkat kisah keteladanan Rasulullah SAW. Melalui kegiatan ini diharapkan jamaah dapat memperkuat iman, membentuk akhlak mulia, dan mempererat ukhuwah Islamiyah di lingkungan masjid dan masyarakat.

“Sesungguhnya aku diutus untuk menyempurnakan akhlak yang mulia.”
(HR. Ahmad)`,
                images: ['img/Maulid 1.jpeg', 'img/Maulid 2.jpeg', 'img/Maulid 3.jpeg', 'img/Maulid 4.jpeg', 'img/Maulid 5.jpeg', 'img/Maulid 6.jpeg', 'img/Maulid 7.jpeg', 'img/Maulid 8.jpeg']
            },
            'isra': {
                title: 'Isra Mi\'raj',
                desc: `Peringatan Isra’ Mi’raj Nabi Muhammad SAW merupakan kegiatan keagamaan untuk mengenang peristiwa perjalanan agung Rasulullah SAW yang menjadi dasar perintah salat lima waktu. Kegiatan ini bertujuan untuk menumbuhkan kesadaran jamaah akan pentingnya salat sebagai tiang agama dan sarana mendekatkan diri kepada Allah SWT.

Isra’ Mi’raj diisi dengan pengajian dan ceramah yang menjelaskan makna, hikmah, serta nilai-nilai keimanan yang terkandung dalam peristiwa tersebut. Diharapkan melalui peringatan ini, jamaah dapat meningkatkan kualitas ibadah salat dan mengamalkannya secara istiqamah dalam kehidupan sehari-hari.

“Mahasuci Allah yang telah memperjalankan hamba-Nya pada suatu malam dari Masjidil Haram ke Masjidil Aqsa.”
(QS. Al-Isra’: 1)`,
                images: ["img/isra' mi'raj 1.jpeg", "img/isra' mi'raj 2.jpeg", "img/isra' mi'raj 3.jpeg", "img/isra' mi'raj 4.jpeg"]
            },
            'nuzulul': {
                title: 'Nuzulul Quran',
                desc: `Peringatan Nuzulul Qur’an dilaksanakan untuk memperingati turunnya Al-Qur’an sebagai pedoman hidup bagi umat Islam. Kegiatan ini menjadi sarana untuk meningkatkan kecintaan jamaah terhadap Al-Qur’an serta mendorong semangat membaca, memahami, dan mengamalkan isi kandungannya.

Peringatan Nuzulul Qur’an biasanya diisi dengan tadarus Al-Qur’an, kajian tafsir, ceramah keagamaan, serta doa bersama. Melalui kegiatan ini diharapkan jamaah dapat menjadikan Al-Qur’an sebagai sumber petunjuk dalam setiap aspek kehidupan.

“Sebaik-baik kalian adalah orang yang mempelajari Al-Qur’an dan mengajarkannya.”
(HR. Bukhari)`,
                images: ["img/nuz1.jpeg", "img/nuz2.jpeg", "img/nuz3.jpeg", "img/nuz4.jpeg", "img/nuz5.jpeg", "img/nuz6.jpeg", "img/nuz7.jpeg", "img/nuz8.jpeg"]
            },
            'fitri': {
                title: 'Idul Fitri',
                desc: `Idul Fitri merupakan hari raya umat Islam yang menandai berakhirnya ibadah puasa Ramadan dan menjadi momentum kemenangan bagi kaum muslimin. Kegiatan Idul Fitri di masjid meliputi pelaksanaan salat Id, khutbah, serta kegiatan silaturahmi dan saling memaafkan antar jamaah.

Idul Fitri mengajarkan nilai kesucian, kebersamaan, dan kepedulian sosial. Melalui peringatan ini diharapkan jamaah dapat kembali kepada fitrah, memperbaiki hubungan antar sesama, serta meningkatkan ketakwaan kepada Allah SWT.

“Orang yang berpuasa memiliki dua kebahagiaan: ketika berbuka dan ketika bertemu Tuhannya.”
(HR. Muslim)`,
                images: Array(8).fill('https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?q=80&w=400')
            },
            'adha': {
                title: 'Idul Adha',
                desc: `Idul Adha merupakan hari raya yang memperingati keteladanan Nabi Ibrahim AS dan Nabi Ismail AS dalam ketaatan dan keikhlasan kepada Allah SWT. Kegiatan Idul Adha di masjid meliputi pelaksanaan salat Id, khutbah, serta penyembelihan dan pendistribusian hewan kurban kepada masyarakat yang membutuhkan.

Melalui Idul Adha, jamaah diajak untuk menumbuhkan sikap ikhlas, rela berkorban, dan kepedulian sosial. Diharapkan kegiatan ini dapat mempererat solidaritas umat serta menumbuhkan rasa kebersamaan dan kepedulian di lingkungan masjid.

“Maka dirikanlah salat karena Tuhanmu dan berkurbanlah.”
(QS. Al-Kautsar: 2)`,
                images: [
                    'img/idul adha 1.jpeg', 'img/idul adha 2.jpeg', 'img/idul adha 3.jpeg', 'img/idul adha 4.jpeg',
                    'img/idul adha 5.jpeg', 'img/idul adha 6.jpeg', 'img/idul adha 7.jpeg', 'img/idul adha 8.jpeg'
                ]
            },
            'khitan': {
                title: 'Khitanan Massal',
                desc: `Khitanan Massal merupakan kegiatan sosial dan keagamaan yang diselenggarakan oleh masjid sebagai bentuk kepedulian terhadap kesehatan serta pelaksanaan syariat Islam, khususnya bagi anak-anak. Kegiatan ini bertujuan untuk membantu masyarakat dalam melaksanakan khitan dengan aman, tertib, dan sesuai dengan ketentuan agama serta medis.

Pelaksanaan khitanan massal dilakukan dengan melibatkan tenaga medis yang profesional dan berpengalaman, sehingga proses khitan berjalan secara higienis dan memperhatikan keselamatan serta kenyamanan peserta. Selain itu, kegiatan ini juga disertai dengan edukasi kepada orang tua dan anak mengenai perawatan pascakhitan serta pentingnya menjaga kebersihan dan kesehatan.

Melalui kegiatan khitanan massal, diharapkan dapat meringankan beban masyarakat, mempererat ukhuwah Islamiyah, serta menumbuhkan semangat gotong royong dan kepedulian sosial. Kegiatan ini menjadi wujud nyata peran masjid sebagai pusat ibadah, pendidikan, dan pelayanan sosial bagi umat.“Fitrah itu ada lima: khitan, mencukur bulu kemaluan, memotong kuku, mencabut bulu ketiak, dan memendekkan kumis.”
(HR. Bukhari dan Muslim)`,
                images: [
                    'img/khitan1.jpeg', 'img/khitan2.jpeg', 'img/khitan3.jpeg', 'img/khitan4.jpeg', 'img/khitan5.jpeg', 'img/khitan6.jpeg', 'img/khitan7.jpeg', 'img/khitan8.jpeg'
                ]
            }
        };

        function openActivityDetail(id) {
            const data = kegiatanData[id];
            if (!data) return;
            document.getElementById('judulKegiatan').innerText = data.title;
            const descElem = document.getElementById('deskripsiKegiatan');
            const galeri = document.getElementById('galeriKegiatan');
            const ytBtn = document.getElementById('youtubeContainer');
            const deskripsiContainer = document.getElementById('deskripsiContainer');
            const closeBtn = document.getElementById('modalCloseBtn');

            if (data.isMenu) {
                deskripsiContainer.classList.add('hidden');
                ytBtn.classList.add('hidden');
                closeBtn.onclick = function () { document.getElementById('modalKegiatan').classList.add('hidden'); };
                galeri.innerHTML = '';
                const subItems = [
                    { id: 'maulid', name: 'Maulid Nabi', icon: 'fa-star-and-crescent' },
                    { id: 'isra', name: 'Isra Mi\'raj', icon: 'fa-mosque' },
                    { id: 'nuzulul', name: 'Nuzulul Quran', icon: 'fa-book-quran' },
                    { id: 'fitri', name: 'Idul Fitri', icon: 'fa-moon' },
                    { id: 'adha', name: 'Idul Adha', icon: 'fa-cow' }
                ];
                subItems.forEach(item => {
                    galeri.innerHTML += `<div onclick="openActivityDetail('${item.id}')" class="bg-white dark:bg-dark-card p-6 rounded-2xl shadow-sm border border-slate-100 dark:border-white/5 hover:border-purple-500 transition group flex flex-col items-center text-center cursor-pointer"><div class="w-16 h-16 bg-purple-100 text-purple-700 rounded-2xl flex items-center justify-center text-2xl group-hover:scale-110 transition mb-4"><i class="fas ${item.icon}"></i></div><h4 class="font-bold text-lg text-slate-800 dark:text-white">${item.name}</h4></div>`;
                });
            } else {
                deskripsiContainer.classList.remove('hidden');
                descElem.innerText = data.desc;
                if (data.youtube) ytBtn.classList.remove('hidden'); else ytBtn.classList.add('hidden');
                galeri.innerHTML = '';
                if (data.images) {
                    data.images.forEach(imgUrl => { galeri.innerHTML += `<div class="h-32 bg-gray-200 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition"><img src="${imgUrl}" class="w-full h-full object-cover hover:scale-110 transition duration-500"></div>`; });
                }
                if (['maulid', 'isra', 'nuzulul', 'fitri', 'adha'].includes(id)) {
                    closeBtn.onclick = function () { openActivityDetail('phbi'); };
                    closeBtn.innerHTML = '<i class="fas fa-arrow-left"></i>';
                } else {
                    closeBtn.onclick = function () { document.getElementById('modalKegiatan').classList.add('hidden'); };
                    closeBtn.innerHTML = '<i class="fas fa-times"></i>';
                }
            }
            document.getElementById('modalKegiatan').classList.remove('hidden');
        }
    </script>
</body>

</html>
