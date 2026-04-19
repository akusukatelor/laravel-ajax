<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Praktikum Laravel AJAX</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .fade-in { animation: fadeIn 0.5s ease-in; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body class="bg-slate-50 font-sans antialiased">

    <div class="max-w-4xl mx-auto py-12 px-4">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-extrabold text-slate-800 mb-2">Daftar Mahasiswa</h1>
            <p class="text-slate-500">Tugas Praktikum Laravel + AJAX</p>
        </div>

        <div class="flex justify-center mb-8">
            <button id="btnTampilkan" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-8 rounded-full shadow-lg transition duration-300 transform hover:scale-105 focus:outline-none">
                Tampilkan Data
            </button>
        </div>

        <div id="loading" class="hidden text-center text-indigo-600 font-medium mb-4">Memuat data...</div>
        
        <div id="dataContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            </div>
    </div>

    <script>
        document.getElementById('btnTampilkan').addEventListener('click', function() {
            const container = document.getElementById('dataContainer');
            const loading = document.getElementById('loading');

            loading.classList.remove('hidden');
            container.innerHTML = '';

            fetch("{{ route('mahasiswa.data') }}")
                .then(response => response.json())
                .then(data => {
                    loading.classList.add('hidden');
                    
                    data.forEach(mhs => {
                        const card = `
                            <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:shadow-md transition-shadow fade-in">
                                <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center mb-4 text-indigo-600 font-bold">
                                    ${mhs.nama.charAt(0)}
                                </div>
                                <h3 class="text-lg font-bold text-slate-800">${mhs.nama}</h3>
                                <p class="text-sm text-slate-500 mb-4">${mhs.nim}</p>
                                <div class="space-y-1 border-t pt-4">
                                    <p class="text-xs text-slate-400 uppercase font-semibold">Kelas & Prodi</p>
                                    <p class="text-sm text-slate-700 font-medium">${mhs.kelas} - ${mhs.prodi}</p>
                                </div>
                            </div>
                        `;
                        container.innerHTML += card;
                    });
                })
                .catch(error => {
                    loading.classList.add('hidden');
                    console.error('Error:', error);
                    alert('Gagal mengambil data.');
                });
        });
    </script>
</body>
</html>