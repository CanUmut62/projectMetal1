<!DOCTYPE html>
<html lang="tr" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projelerimiz - Yenikent Metal</title>
    <meta name="description" content="Yenikent Metal referans projeler. Kategori bazlı iş örneklerimiz.">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;700&family=Lato:wght@400;700&display=swap"
        rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1a1a1a',
                        accent: '#d97706',
                        secondary: '#f3f4f6'
                    },
                    fontFamily: {
                        sans: ['Heebo', 'sans-serif'],
                        body: ['Lato', 'sans-serif']
                    }
                }
            }
        }
    </script>
</head>

<body class="font-body text-gray-700 antialiased bg-gray-50">

    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center h-24">
                <div class="flex-shrink-0">
                    <a href="index.php">
                        <img src="assets/logo.png" alt="Yenikent Metal Logo" class="h-16 w-auto object-contain">
                    </a>
                </div>
                <nav class="hidden lg:flex space-x-8 items-center font-sans font-bold text-primary">
                    <a href="index.php" class="hover:text-accent transition">ANA SAYFA</a>

                    <a href="galeri.php" class="text-accent transition">GALERİ</a>
                    <a href="iletisim.php" class="hover:text-accent transition">İLETİŞİM</a>
                </nav>
                <div class="lg:hidden">
                    <button id="mobile-menu-btn" class="text-primary hover:text-accent focus:outline-none"><i
                            class="fas fa-bars text-2xl"></i></button>
                </div>
            </div>
        </div>
        <div id="mobile-menu" class="hidden lg:hidden bg-white border-t">
            <nav class="flex flex-col p-4 space-y-4 font-bold text-primary text-center">
                <a href="index.php" class="py-2 border-b">ANA SAYFA</a>
                <a href="galeri.php" class="py-2 text-accent">GALERİ</a>
                <a href="iletisim.php" class="py-2">İLETİŞİM</a>
            </nav>
        </div>
    </header>

    <section class="bg-primary text-white py-16">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl font-bold mb-4">Projelerimiz</h1>
            <p class="text-gray-400 max-w-2xl mx-auto">Kategorilere ayrılmış tamamlanan işlerimiz.</p>
        </div>
    </section>

    <section class="py-16">
        <div class="container mx-auto px-4" id="gallery-sections">
        </div>
    </section>

    <div id="lightbox"
        class="fixed inset-0 z-[60] bg-black/95 hidden flex justify-center items-center p-0 md:p-8 backdrop-blur-md transition-opacity duration-300">

        <button onclick="closeLightbox()"
            class="absolute top-4 right-4 text-white/60 hover:text-white text-4xl transition z-50 focus:outline-none">
            <i class="fas fa-times"></i>
        </button>

        <div class="bg-white w-full max-w-6xl h-full md:h-auto md:max-h-[90vh] rounded-none md:rounded-2xl overflow-hidden shadow-2xl flex flex-col md:flex-row relative"
            onclick="event.stopPropagation()">

            <div
                class="w-full md:w-2/3 h-1/2 md:h-auto bg-gray-100 flex items-center justify-center relative group overflow-hidden">
                <button onclick="changeImage(-1)"
                    class="absolute left-4 top-1/2 -translate-y-1/2 bg-white/20 hover:bg-white/80 text-white hover:text-primary w-10 h-10 rounded-full backdrop-blur-sm transition flex items-center justify-center z-20">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button onclick="changeImage(1)"
                    class="absolute right-4 top-1/2 -translate-y-1/2 bg-white/20 hover:bg-white/80 text-white hover:text-primary w-10 h-10 rounded-full backdrop-blur-sm transition flex items-center justify-center z-20">
                    <i class="fas fa-chevron-right"></i>
                </button>

                <img id="lightbox-img" src="" alt="Proje Detayı"
                    class="w-full h-full object-contain md:object-cover transition-transform duration-700 hover:scale-105">
            </div>

            <div class="w-full md:w-1/3 bg-white flex flex-col h-1/2 md:h-auto border-l border-gray-100">

                <div class="p-6 md:p-8 overflow-y-auto flex-grow">
                    <div class="flex items-center gap-2 mb-3">
                        <span id="lightbox-category"
                            class="bg-accent/10 text-accent text-xs font-bold px-2 py-1 rounded uppercase tracking-wider">Kategori</span>
                        <span
                            class="bg-gray-100 text-gray-500 text-xs font-mono px-2 py-1 rounded border border-gray-200">Ref:
                            <span id="lightbox-ref">000</span></span>
                    </div>

                    <h3 id="lightbox-title" class="text-2xl md:text-3xl font-bold text-gray-900 mb-3 leading-tight">
                        Proje Başlığı</h3>
                    <p id="lightbox-desc" class="text-gray-600 text-sm leading-relaxed mb-6">Proje açıklaması buraya
                        gelecek.</p>

                    <div class="h-px w-full bg-gray-100 mb-6"></div>

                    <div
                        class="bg-[#e5ddd5] p-4 rounded-lg relative overflow-hidden bg-opacity-30 border border-gray-100">
                        <div class="absolute inset-0 opacity-5 pointer-events-none"
                            style="background-image: url('https://user-images.githubusercontent.com/15075759/28719144-86dc0f70-73b1-11e7-911d-60d70fcded21.png'); background-size: 300px;">
                        </div>

                        <div class="relative z-10">
                            <p class="text-[10px] text-gray-500 text-center mb-2 font-medium uppercase">Önizleme Mesajı
                            </p>

                            <div
                                class="bg-white p-3 rounded-lg rounded-tl-none shadow-sm text-sm text-gray-800 relative inline-block max-w-[90%]">
                                <p>Merhaba, <span id="msg-ref-preview" class="font-bold text-green-600"></span>
                                    referanslı, <span id="msg-title-preview" class="font-bold"></span> projeniz hakkında
                                    fiyat bilgisi almak istiyorum.</p>
                                <span class="text-[10px] text-gray-400 float-right mt-1 ml-2">14:30 <i
                                        class="fas fa-check-double text-blue-400 ml-1"></i></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-6 border-t border-gray-100 bg-gray-50">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="relative">
                            <img src="assets/logo.png"
                                class="w-10 h-10 rounded-full border border-gray-200 object-contain bg-white p-1">
                            <div
                                class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-white rounded-full">
                            </div>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-gray-900">Yenikent Metal</p>
                            <p class="text-xs text-green-600 font-medium">Şimdi Çevrimiçi</p>
                        </div>
                    </div>

                    <a id="whatsapp-btn" href="#" target="_blank"
                        class="group w-full bg-[#25D366] hover:bg-[#128C7E] text-white font-bold py-4 px-4 rounded-xl transition-all shadow-lg hover:shadow-green-500/30 flex items-center justify-center gap-3 transform active:scale-95">
                        <i class="fab fa-whatsapp text-2xl group-hover:scale-110 transition-transform"></i>
                        <div class="flex flex-col items-start leading-none">
                            <span class="text-xs font-normal opacity-90">WhatsApp ile</span>
                            <span class="text-lg">Fiyat Teklifi Al</span>
                        </div>
                        <i
                            class="fas fa-arrow-right ml-auto opacity-70 group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>

            </div>
        </div>
    </div>

    <footer class="bg-[#070707] text-gray-300 py-8 border-t border-gray-800 text-center">
        <p>&copy; 2026 Yenikent Metal. Tüm hakları saklıdır.</p>
    </footer>

    <script>
        // Mobil Menü
        document.getElementById('mobile-menu-btn').addEventListener('click', () => {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });

        // --- GALERİ VERİLERİ (Önemli Kısım) ---
        // 'category' kısmını Türkçe başlıklar olarak yazıyoruz ki direk başlık olsun.
        const projects = [{
                id: 1,
                category: "Çelik Çatı Sistemleri",
                title: "Fabrika Çelik Çatı",
                desc: "Endüstriyel çatı kaplama sistemi."
            },
            {
                id: 2,
                category: "Demir Doğrama",
                title: "Yangın Merdiveni",
                desc: "Yönetmeliğe uygun yangın merdiveni."
            },
            {
                id: 3,
                category: "Ferforje İşleri",
                title: "Ferforje Bahçe Kapısı",
                desc: "Özel lazer kesim motifli kapı."
            },
            {
                id: 4,
                category: "Ferforje İşleri",
                title: "Balkon Korkuluğu",
                desc: "Paslanmaz şık korkuluk."
            },
            {
                id: 5,
                category: "Çelik Çatı Sistemleri",
                title: "Ahır Çatısı",
                desc: "Besi çiftliği çelik konstrüksiyon."
            },
            {
                id: 6,
                category: "Özel İmalat",
                title: "Asma Kat",
                desc: "Depo içi yük asma katı."
            },
            {
                id: 7,
                category: "Demir Doğrama",
                title: "Pencere Korkuluğu",
                desc: "Güvenlik demiri."
            },
            {
                id: 8,
                category: "Çelik Çatı Sistemleri",
                title: "Sundurma",
                desc: "Kapı önü pratik sundurma."
            },
            // ... Diğer resimler için rastgele doldurma (Sen elle doldurabilirsin) ...
        ];

        // 9-19 arasını rastgele dolduralım (Test için)
        const dummyCategories = ["Çelik Çatı Sistemleri", "Ferforje İşleri", "Demir Doğrama", "Özel İmalat"];
        for (let i = 9; i <= 19; i++) {
            projects.push({
                id: i,
                category: dummyCategories[i % 4],
                title: `Referans Proje ${i}`,
                desc: "Yenikent Metal Kalitesi"
            });
        }

        // --- KATEGORİLERİ GRUPLAMA VE SAYFAYA BASMA ---
        const gallerySection = document.getElementById('gallery-sections');

        // Benzersiz kategorileri bul
        const categories = [...new Set(projects.map(p => p.category))];

        categories.forEach(categoryName => {
            // 1. Kategori Başlığı Oluştur
            const sectionTitle = document.createElement('div');
            sectionTitle.className = "mb-6 mt-12 flex items-center";
            sectionTitle.innerHTML = `
                <div class="h-8 w-1 bg-accent mr-3 rounded"></div>
                <h2 class="text-2xl md:text-3xl font-bold text-primary">${categoryName}</h2>
                <div class="flex-grow h-px bg-gray-200 ml-6"></div>
            `;
            gallerySection.appendChild(sectionTitle);

            // 2. O kategoriye ait Grid Container Oluştur
            const gridContainer = document.createElement('div');
            // 'grid-cols-2 md:grid-cols-4' -> Mobilde 2, PC'de 4 yan yana
            gridContainer.className = "grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6";

            // 3. O kategorideki projeleri bul ve grid'e ekle
            const categoryProjects = projects.filter(p => p.category === categoryName);

            categoryProjects.forEach(project => {
                const item = document.createElement('div');
                item.className = "group relative cursor-pointer overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-all duration-300";
                item.onclick = function() {
                    openLightbox(project.id);
                };

                item.innerHTML = `
    <img src="assets/${project.id}.jpg" alt="${project.title}" class="w-full h-64 object-cover transform transition duration-700 group-hover:scale-105">
    
    <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-center items-center gap-4">
        
        <div class="text-center transform -translate-y-4 group-hover:translate-y-0 transition duration-500">
            <h3 class="text-white text-lg font-bold">${project.title}</h3>
            <span class="text-gray-300 text-xs tracking-widest uppercase">Ref No: #TR-${project.id + 100}</span>
        </div>

        <div class="flex gap-3 transform translate-y-4 group-hover:translate-y-0 transition duration-500 delay-100">
            <button onclick="openLightbox(${project.id})" class="bg-white text-primary w-10 h-10 rounded-full flex items-center justify-center hover:bg-accent hover:text-white transition shadow-lg" title="Büyüt">
                <i class="fas fa-search-plus"></i>
            </button>

            
        </div>
    </div>
`;
                gridContainer.appendChild(item);
            });

            gallerySection.appendChild(gridContainer);
        });


        // --- LIGHTBOX FONKSİYONLARI (Aynı Mantık) ---
        let currentProjectId = 1;

        function openLightbox(id) {
            currentProjectId = id;
            updateLightboxContent();
            document.getElementById('lightbox').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            document.getElementById('lightbox').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        // --- JS GÜNCELLEMESİ ---

        function updateLightboxContent() {
            const project = projects.find(p => p.id === currentProjectId);
            if (!project) return;

            // 1. Görsel ve Temel Bilgiler
            document.getElementById('lightbox-img').src = `assets/${project.id}.jpg`;
            document.getElementById('lightbox-category').innerText = project.category || "Genel";
            document.getElementById('lightbox-title').innerText = project.title;
            document.getElementById('lightbox-desc').innerText = project.desc;

            // 2. Referans Numarası Oluşturma (Örn: #YM-105)
            // 100 ekleyerek numarayı biraz daha "kod" gibi gösteriyoruz.
            const refNo = `#YM-${100 + project.id}`;

            // HTML'deki ilgili yerlere yazma
            document.getElementById('lightbox-ref').innerText = refNo;
            document.getElementById('msg-ref-preview').innerText = refNo;
            document.getElementById('msg-title-preview').innerText = project.title;

            // 3. WhatsApp Linkini Oluşturma
            const phone = "905404628548"; // Sizin numaranız

            // Gönderilecek Mesajın Şablonu
            // \n işareti yeni satıra geçer.
            const text = `Merhaba Yenikent Metal,\n\nWeb sitenizdeki şu projeyi inceledim:\n*Referans:* ${refNo}\n*Proje:* ${project.title}\n\nBu iş için fiyat/detaylı bilgi alabilir miyim?`;

            // URL'yi oluştur ve butona ata
            const url = `https://wa.me/${phone}?text=${encodeURIComponent(text)}`;
            document.getElementById('whatsapp-btn').href = url;
        }

        function changeImage(dir) {
            let currentIndex = projects.findIndex(p => p.id === currentProjectId);
            let nextIndex = currentIndex + dir;
            if (nextIndex >= projects.length) nextIndex = 0;
            if (nextIndex < 0) nextIndex = projects.length - 1;
            currentProjectId = projects[nextIndex].id;
            updateLightboxContent();
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowRight') changeImage(1);
            if (e.key === 'ArrowLeft') changeImage(-1);
        });
        document.getElementById('lightbox').addEventListener('click', (e) => {
            if (e.target.id === 'lightbox') closeLightbox();
        });
    </script>
</body>

</html>