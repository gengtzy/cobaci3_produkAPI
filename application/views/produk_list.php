<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen p-10 text-gray-800">

    <div class="bg-white rounded-t-lg shadow-sm border border-gray-200 p-6 flex flex-col md:flex-row justify-between items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Daftar Produk</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola data produk dan status inventory.</p>
        </div>
        
        <div class="flex gap-3">
            <a href="<?= site_url('produk/import') ?>" 
               class="flex items-center gap-2 px-4 py-2 bg-indigo-50 text-indigo-600 rounded-lg hover:bg-indigo-100 font-medium transition duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                Import API
            </a>

            <a href="<?= site_url('produk/form') ?>" 
               class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium shadow-md hover:shadow-lg transition duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Baru
            </a>
        </div>
    </div>

    <div class="bg-white rounded-b-lg shadow-sm border-x border-b border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama Produk</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Kategori</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Harga</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php if(empty($produk)): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">
                                Data masih kosong. Silakan Import API atau Tambah Manual.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($produk as $p): ?>
                        <tr class="hover:bg-gray-50 transition duration-150 group">
                            <td class="px-6 py-4 font-medium text-gray-900">
                                <?= $p->nama_produk ?>
                            </td>
                            
                            <td class="px-6 py-4 text-gray-600">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">
                                    <?= $p->nama_kategori ?>
                                </span>
                            </td>
                            
                            <td class="px-6 py-4 text-gray-700 font-mono text-sm">
                                Rp <?= number_format($p->harga, 0, ',', '.') ?>
                            </td>
                            
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 border border-green-200">
                                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full mr-1.5"></span>
                                    <?= $p->nama_status ?>
                                </span>
                            </td>
                            
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="<?= site_url('produk/form/'.$p->id_produk) ?>" 
                                   class="inline-block text-sm font-medium text-amber-600 hover:text-amber-800 transition">
                                    Edit
                                </a>
                                <span class="text-gray-300">|</span>
                                <a href="<?= site_url('produk/hapus/'.$p->id_produk) ?>" 
                                   onclick="return confirm('Yakin ingin menghapus produk <?= $p->nama_produk ?>?')"
                                   class="inline-block text-sm font-medium text-red-600 hover:text-red-800 transition">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 text-xs text-gray-500 flex justify-between">
            <span>Total Produk: <strong><?= count($produk) ?></strong></span>
            <span>Data diambil dari Database</span>
        </div>
    </div>

</body>
</html>