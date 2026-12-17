<html>
    <head>
        <title> Table Item</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    </head>
    <body class="container mx-auto p-5">
        <?php echo $__env->make('navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="flex gap-2 mb-5">
            <button onclick="toggle_modal()" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Tambah Item 
            </button>
            <a href="<?php echo e(route('products.pdf')); ?>" class="bg-red-500 text-white font-medium px-4 py-2 rounded flex items-center gap-1 hover:bg-red-700 transition">
                <span class="material-icons text-sm">picture_as_pdf</span>Simpan Sebagai Pdf
            </a>
        </div>
        
       
        <table class="table-auto border-collapse border border-slate-400 mt-5">
            <thead>
                <tr class="bg-gray-300">
                    <th class="border border-slate-400 px-4 py-2">Nama Item</th>
                    <th class="border border-slate-400 px-4 py-2">Harga</th>
                    <th class="border border-slate-400 px-4 py-2">Stok</th>
                    <th class="border border-slate-400 px-4 py-2">Deskripsi</th>
                    <th class="border border-slate-400 px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td class="border p-2"><?php echo e($p->nama_barang); ?></td>
                    <td class="border p-2">RP <?php echo e(number_format($p->harga,0,',','.')); ?></td>
                    <td class="border p-2"><?php echo e($p->stok); ?></td>
                    <td class="border p-2"><?php echo e($p->deskripsi); ?></td>
                    <td class="border p-2 text-center">
                        <div class="flex items-center justify-center gap-4">
                            <button
                                type="button"
                                onclick="toggle_edit(this)"
                                data-id="<?php echo e($p->id); ?>"
                                data-nama-barang="<?php echo e($p->nama_barang); ?>"
                                data-harga="<?php echo e($p->harga); ?>"
                                data-stok="<?php echo e($p->stok); ?>"
                                data-deskripsi="<?php echo e($p->deskripsi); ?>"
                                class="text-blue-500 font-medium"
                            >
                                <span class="material-icons">edit</span>
                            </button>
                            <button type="button" onclick="if(confirm('Apakah Anda yakin ingin menghapus item ini?')) { document.getElementById('form-delete-<?php echo e($p->id); ?>').submit(); }" class="text-red-500 font-medium">
                                <span class="material-icons">delete</span>
                            </button>
                            <form id="form-delete-<?php echo e($p->id); ?>" action="<?php echo e(route('products.destroy', $p->id)); ?>" method="post" class="hidden">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                            </form>

                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
            
        </table>
        
        <div id="modal-tambah-item" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center">
            <div class="bg-white p-6 rounded-2xl shadow-lg w-96 ">
                <h2 class="text-lg font-bold mb-4">Tambah Item Baru</h2>
                <form action="<?php echo e(route('products.store')); ?>" method="post">
                    <?php echo csrf_field(); ?> 
                    <label for="nama_barang" class="block mb-2">Nama Barang</label>
                    <input type="text" name="nama_barang" class="w-full border p-2 mb-3 rounded" required>
                    <label for="harga" class="block mb-2">Harga</label>
                    <input type="number" name="harga" class="w-full border p-2 mb-3 rounded" required>
                    <label for="stok" class="block mb-2">Stok</label>
                    <input type="number" name="stok" class="w-full border p-2 mb-3 rounded" required>
                    <label for="deskripsi" class="block mb-2">Deskripsi</label>
                    <textarea name="deskripsi" class="w-full border p-2 mb-3 rounded" required></textarea>

                    <div class="flex justify-end gap-3 mt-2">
                        <button type="button" onclick="toggle_modal()" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Batal</button>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Simpan</button>

                    </div>
                </form>

            </div>

        </div>
        <div id="modal-edit-item" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center">
            <div class="bg-white p-6 rounded-2xl shadow-lg w-96 ">
                <h2 class="text-lg font-bold mb-4">Edit Item</h2>
                <form id="form-edit" method="post">
                    <?php echo csrf_field(); ?> 
                    <?php echo method_field('PUT'); ?>
                    <label for="nama_barang" class="block mb-2">Nama Barang</label>
                    <input type="text" id="edit_nama_barang" name="nama_barang" class="w-full border p-2 mb-3 rounded" required>
                    <label for="harga" class="block mb-2">Harga</label>
                    <input type="number" id="edit_harga" name="harga" class="w-full border p-2 mb-3 rounded" required>
                    <label for="stok" class="block mb-2">Stok</label>
                    <input type="number" id="edit_stok" name="stok" class="w-full border p-2 mb-3 rounded" required>
                    <label for="deskripsi" class="block mb-2">Deskripsi</label>
                    <textarea id="edit_deskripsi" name="deskripsi" class="w-full border p-2 mb-3 rounded" required></textarea>

                    <div class="flex justify-end gap-3 mt-2">
                        <button type="button" onclick="document.getElementById('modal-edit-item').classList.replace('flex','hidden')" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Batal</button>
                        <button type="submit" class="bg-green-500  text-white font-bold py-2 px-4 rounded-2xl">Update</button>

                    </div>
                </form>

            </div>

        </div>
        <script>
            function toggle_modal() {
                const modal = document.getElementById('modal-tambah-item');
                modal.classList.toggle('hidden');
                modal.classList.toggle('flex');
            }
            function toggle_edit(button){
                const modal = document.getElementById('modal-edit-item');
                const item = button.dataset;
                //Mengatur route pada action form secara dinamis
                document.getElementById('form-edit').action = '/products/' + item.id;
                //Mengisi value input form dengan data item yang dipilih: 
                    document.getElementById('edit_nama_barang').value = item.nama_barang;
                    document.getElementById('edit_harga').value = item.harga;
                    document.getElementById('edit_stok').value = item.stok;
                    document.getElementById('edit_deskripsi').value = item.deskripsi;
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
            }
        </script>
    </body>
</html><?php /**PATH C:\xamppp\htdocs\toko_andri\resources\views/products/index.blade.php ENDPATH**/ ?>