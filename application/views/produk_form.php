<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $item ? 'Edit Produk' : 'Tambah Produk' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white rounded-xl shadow-lg w-full max-w-lg overflow-hidden border border-gray-100">
        
        <div class="bg-white px-8 py-6 border-b border-gray-100">
            <h2 class="text-xl font-bold text-gray-800">
                <?= $item ? 'Edit Data Produk' : 'Tambah Produk Baru' ?>
            </h2>
            <p class="text-sm text-gray-500 mt-1">Silakan isi form di bawah ini dengan lengkap.</p>
        </div>

        <div class="p-8">
            <?php if(validation_errors()): ?>
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded text-sm" role="alert">
                    <p class="font-bold">Terjadi Kesalahan:</p>
                    <?= validation_errors() ?>
                </div>
            <?php endif; ?>

            <form method="post" class="space-y-5">
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
                    <input type="text" name="nama_produk" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"
                           placeholder="Contoh: Tinta Printer Epson"
                           value="<?= $item ? $item->nama_produk : '' ?>">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 sm:text-sm">Rp</span>
                        </div>
                        <input type="number" name="harga" 
                               class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition duration-200"
                               placeholder="0"
                               value="<?= $item ? $item->harga : '' ?>">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select name="kategori_id" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white transition duration-200">
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach($kategori as $k): ?>
                            <option value="<?= $k->id_kategori ?>" 
                                <?= ($item && $item->kategori_id == $k->id_kategori) ? 'selected' : '' ?>>
                                <?= $k->nama_kategori ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Produk</label>
                    <select name="status_id" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none bg-white transition duration-200">
                        <?php foreach($status as $s): ?>
                            <option value="<?= $s->id_status ?>" 
                                <?= ($item && $item->status_id == $s->id_status) ? 'selected' : '' ?>>
                                <?= $s->nama_status ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="pt-4 flex flex-col gap-3">
                    <button type="submit" 
                            class="w-full bg-blue-600 text-white font-semibold py-2.5 rounded-lg hover:bg-blue-700 shadow-md transition duration-200">
                        Simpan Data
                    </button>
                    
                    <a href="<?= site_url('produk') ?>" 
                       class="w-full text-center text-gray-500 font-medium py-2 rounded-lg hover:bg-gray-100 hover:text-gray-700 transition duration-200">
                        Batal & Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>

</body>
</html>