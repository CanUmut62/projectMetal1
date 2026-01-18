<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yönetim Paneli - Yenikent Metal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;700&display=swap" rel="stylesheet">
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
                        sans: ['Heebo', 'sans-serif']
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-gray-100 font-sans antialiased">

    <div class="min-h-screen flex flex-col md:flex-row">

        <aside class="bg-primary text-gray-400 w-full md:w-64 flex-shrink-0">
            <div class="h-16 flex items-center justify-center border-b border-gray-800">
                <h1 class="text-white font-bold text-xl tracking-wider">YENIKENT <span class="text-accent">PANEL</span>
                </h1>
            </div>
            <nav class="p-4 space-y-2">
                <a href="#"
                    class="block py-2.5 px-4 rounded transition duration-200 bg-gray-800 text-white hover:bg-gray-700">
                    <i class="fas fa-tachometer-alt mr-2 w-6"></i> Kontrol Paneli
                </a>
                <a href="#"
                    class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-800 hover:text-white text-accent font-bold bg-gray-800/50">
                    <i class="fas fa-images mr-2 w-6"></i> Projeler / Galeri
                </a>
                <a href="#"
                    class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-800 hover:text-white">
                    <i class="fas fa-tags mr-2 w-6"></i> Kategoriler
                </a>
                <a href="#"
                    class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-800 hover:text-white">
                    <i class="fas fa-cogs mr-2 w-6"></i> Site Ayarları
                </a>
                <div class="border-t border-gray-800 mt-6 pt-6">
                    <a href="#"
                        class="block py-2.5 px-4 rounded transition duration-200 hover:bg-red-600 hover:text-white text-red-400">
                        <i class="fas fa-sign-out-alt mr-2 w-6"></i> Çıkış Yap
                    </a>
                </div>
            </nav>
        </aside>

        <main class="flex-1">
            <header class="bg-white shadow h-16 flex justify-between items-center px-6">
                <h2 class="text-xl font-bold text-gray-700">Galeri Yönetimi</h2>
                <div class="flex items-center gap-3">
                    <span class="text-sm text-gray-600">Hoşgeldin, <strong>Admin</strong></span>
                    <img src="https://ui-avatars.com/api/?name=Admin&background=d97706&color=fff"
                        class="h-8 w-8 rounded-full">
                </div>
            </header>

            <div class="p-6">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div
                        class="bg-white rounded-lg shadow p-5 border-l-4 border-accent flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Toplam Proje</p>
                            <h3 class="text-2xl font-bold text-primary">19</h3>
                        </div>
                        <div class="bg-orange-100 p-3 rounded-full text-accent"><i class="fas fa-image text-xl"></i>
                        </div>
                    </div>
                    <div
                        class="bg-white rounded-lg shadow p-5 border-l-4 border-blue-500 flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Kategori Sayısı</p>
                            <h3 class="text-2xl font-bold text-primary">4</h3>
                        </div>
                        <div class="bg-blue-100 p-3 rounded-full text-blue-500"><i class="fas fa-list text-xl"></i>
                        </div>
                    </div>
                    <div
                        class="bg-white rounded-lg shadow p-5 border-l-4 border-green-500 flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Site Durumu</p>
                            <h3 class="text-lg font-bold text-green-600">Aktif</h3>
                        </div>
                        <div class="bg-green-100 p-3 rounded-full text-green-500"><i class="fas fa-check text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <div class="p-4 border-b border-gray-200 flex justify-between items-center">
                        <h3 class="font-bold text-gray-700">Tüm Projeler</h3>
                        <button onclick="toggleModal('addProjectModal')"
                            class="bg-accent hover:bg-orange-700 text-white px-4 py-2 rounded-lg text-sm font-bold transition shadow">
                            <i class="fas fa-plus mr-1"></i> Yeni Proje Ekle
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3">Görsel</th>
                                    <th class="px-6 py-3">Başlık</th>
                                    <th class="px-6 py-3">Kategori</th>
                                    <th class="px-6 py-3">Ref No</th>
                                    <th class="px-6 py-3 text-right">İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="bg-white border-b hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <img src="assets/1.jpg" class="w-12 h-12 object-cover rounded shadow-sm">
                                    </td>
                                    <td class="px-6 py-4 font-medium text-gray-900">Fabrika Çelik Çatı</td>
                                    <td class="px-6 py-4"><span
                                            class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">Çelik
                                            Çatı</span></td>
                                    <td class="px-6 py-4">#YM-101</td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="#" class="text-blue-600 hover:text-blue-900 mr-3"><i
                                                class="fas fa-edit"></i></a>
                                        <a href="#" class="text-red-600 hover:text-red-900"><i
                                                class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                                <tr class="bg-white border-b hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <img src="assets/3.jpg" class="w-12 h-12 object-cover rounded shadow-sm">
                                    </td>
                                    <td class="px-6 py-4 font-medium text-gray-900">Ferforje Bahçe Kapısı</td>
                                    <td class="px-6 py-4"><span
                                            class="bg-purple-100 text-purple-800 text-xs font-medium px-2.5 py-0.5 rounded">Ferforje</span>
                                    </td>
                                    <td class="px-6 py-4">#YM-103</td>
                                    <td class="px-6 py-4 text-right">
                                        <a href="#" class="text-blue-600 hover:text-blue-900 mr-3"><i
                                                class="fas fa-edit"></i></a>
                                        <a href="#" class="text-red-600 hover:text-red-900"><i
                                                class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="p-4 border-t border-gray-200 flex justify-end">
                        <nav class="inline-flex rounded-md shadow">
                            <a href="#"
                                class="px-3 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">Önceki</a>
                            <a href="#"
                                class="px-3 py-2 bg-accent text-white border border-accent text-sm font-medium">1</a>
                            <a href="#"
                                class="px-3 py-2 border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">2</a>
                            <a href="#"
                                class="px-3 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">Sonraki</a>
                        </nav>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <div id="addProjectModal"
        class="fixed inset-0 z-50 hidden bg-black bg-opacity-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-lg overflow-hidden transform transition-all">
            <div class="bg-gray-50 px-6 py-4 border-b flex justify-between items-center">
                <h3 class="text-lg font-bold text-gray-900">Yeni Proje Ekle</h3>
                <button onclick="toggleModal('addProjectModal')" class="text-gray-400 hover:text-gray-500"><i
                        class="fas fa-times"></i></button>
            </div>

            <form action="#" class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Proje Başlığı</label>
                    <input type="text"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring focus:ring-accent/50 p-2 border"
                        placeholder="Örn: Fabrika Yangın Merdiveni">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                        <select
                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring focus:ring-accent/50 p-2 border">
                            <option>Çelik Çatı Sistemleri</option>
                            <option>Ferforje İşleri</option>
                            <option>Demir Doğrama</option>
                            <option>Özel İmalat</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Referans No (Otomatik)</label>
                        <input type="text"
                            class="w-full rounded-md border-gray-300 bg-gray-100 p-2 border text-gray-500"
                            value="#YM-120" disabled>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Görsel Yükle</label>
                    <div
                        class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:border-accent cursor-pointer transition">
                        <div class="space-y-1 text-center">
                            <i class="fas fa-cloud-upload-alt text-4xl text-gray-400"></i>
                            <div class="flex text-sm text-gray-600">
                                <label for="file-upload"
                                    class="relative cursor-pointer bg-white rounded-md font-medium text-accent hover:text-orange-600 focus-within:outline-none">
                                    <span>Dosya Seç</span>
                                    <input id="file-upload" name="file-upload" type="file" class="sr-only">
                                </label>
                                <p class="pl-1">veya sürükle bırak</p>
                            </div>
                            <p class="text-xs text-gray-500">PNG, JPG, GIF (Max 10MB)</p>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Açıklama (Opsiyonel)</label>
                    <textarea rows="3"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-accent focus:ring focus:ring-accent/50 p-2 border"
                        placeholder="Proje detayları..."></textarea>
                </div>

                <div class="pt-4 flex justify-end gap-3">
                    <button type="button" onclick="toggleModal('addProjectModal')"
                        class="px-4 py-2 bg-white text-gray-700 border border-gray-300 rounded-md hover:bg-gray-50 transition">İptal</button>
                    <button type="submit"
                        class="px-4 py-2 bg-accent text-white rounded-md hover:bg-orange-700 transition shadow">Projeyi
                        Kaydet</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Modal Aç/Kapa
        function toggleModal(modalID) {
            document.getElementById(modalID).classList.toggle("hidden");
        }

        // 1. Projeleri Listele
        async function loadProjects() {
            const response = await fetch('api.php');
            const projects = await response.json();
            const tbody = document.querySelector('tbody');
            tbody.innerHTML = '';

            projects.forEach(project => {
                const tr = document.createElement('tr');
                tr.className = 'bg-white border-b hover:bg-gray-50';
                tr.innerHTML = `
                <td class="px-6 py-4"><img src="${project.image_path}" class="w-12 h-12 object-cover rounded shadow-sm"></td>
                <td class="px-6 py-4 font-medium text-gray-900">${project.title}</td>
                <td class="px-6 py-4"><span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">${project.category_name || 'Genel'}</span></td>
                <td class="px-6 py-4">${project.ref_no}</td>
                <td class="px-6 py-4 text-right">
                    <button onclick="deleteProject(${project.id})" class="text-red-600 hover:text-red-900"><i class="fas fa-trash"></i></button>
                </td>
            `;
                tbody.appendChild(tr);
            });
        }

        // 2. Yeni Proje Ekle
        document.querySelector('form').addEventListener('submit', async function(e) {
            e.preventDefault();

            const formData = new FormData();
            formData.append('title', document.querySelector('input[placeholder="Örn: Fabrika Yangın Merdiveni"]').value);

            // Kategori ID'si (Manuel eşleştirme veya select value'su category_id olmalı)
            // Selectbox'taki optionlara value="1", value="2" gibi veritabanındaki ID'leri vermelisin.
            const categorySelect = document.querySelector('select');
            formData.append('category_id', categorySelect.selectedIndex + 1); // Basit çözüm: index+1

            formData.append('ref_no', document.querySelector('input[disabled]').value);
            formData.append('description', document.querySelector('textarea').value);
            formData.append('image', document.getElementById('file-upload').files[0]);

            const response = await fetch('api.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();
            if (result.status === 'success') {
                alert('Proje eklendi!');
                toggleModal('addProjectModal');
                loadProjects(); // Tabloyu yenile
            } else {
                alert('Hata: ' + result.message);
            }
        });

        // 3. Proje Sil
        async function deleteProject(id) {
            if (confirm('Bu projeyi silmek istediğinize emin misiniz?')) {
                await fetch(`api.php?id=${id}`, {
                    method: 'DELETE'
                });
                loadProjects();
            }
        }

        // Sayfa açılınca yükle
        loadProjects();
    </script>
</body>

</html>