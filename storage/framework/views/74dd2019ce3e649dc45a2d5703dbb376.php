<html>
    <head>
        <title> Transaksi </title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    </head>
    <body class="bg-gray-200">
        <?php echo $__env->make('navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="max-w-xl mx-auto bg-white p-6 rounded shadow-sm mt-10">
            <h1 class="text-xl font-bold mb-5 text-gray-800 flex items-center gap-2 ">
                <span class="material-icons text-blue-600">
                    shopping_cart
                </span>input Transaksi
            </h1>
            <?php if(@session('success')): ?>
                <div class="bg-green-100 border-green-400 text-green-800 px-4 py-2 text-sm mb-4 ">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>
            <?php $__errorArgs = ['quantity_error'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <div class="bg-red-100 border-red-400 text-red-800 px-4 py-2 text-sm mb-4 ">
                    <?php echo e($message); ?>

                </div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            <form action="<?php echo e(route('transaction.store')); ?>" method="post">
                <?php echo csrf_field(); ?>
                <label for="product_id" class="text-gray-800 block mb-1 ">Pilih Barang</label>
                <select name="product_id" class="w-full border p-2 mb-4 rounded bg-blue-100 focus:bg-white " >
                    <option value="">-- Pilih Item --</option>
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($p->id); ?>">
                        <?php echo e($p->nama_barang); ?> (stok: <?php echo e($p->stok); ?>) - RP <?php echo e(number_format($p->harga,0,',','.')); ?>

                    </option>                        
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <label for="quantity" class="text-gray-800 block mb-1"></label>
                <input type="number" name="quantity" min="1" value="1" class="w-full border p-2 mb-5 rounded bg-blue-100 focus:bg-white">
                <button type="submit" class="bg-blue-600 hover:bg-emerald-600 text-white w-full py-2.5 rounded font-medium">
                    <span class="material-icons text-lg">save</span>Simpan Transaksi
                </button>
            </form>
        </div>

    </body>
</html><?php /**PATH C:\xamppp\htdocs\toko_andri\resources\views/transactions/index.blade.php ENDPATH**/ ?>