<nav class=" bg-white shadow-sm mb-6">
    <div class="w-full px-6 py-3 flex justify-between items-center">
         <div class="flex items-center gap-8"> 
            <span class="text-lg font-bold text-blue-600 tracking-wide">Toko Andri</span>
            <div class="flex gap-5 text-sm font-medium ">
                
                <a href="<?php echo e(route('products.index')); ?>" 
                class="<?php echo e(request()->routeIs('products.index')?
                'text-blue-500 border-b-2 border-blue-500 pb-1' : 'text-gray-600 hover:text-blue-600'); ?> flex items-center gap-1">
                <span class="material-icons text-base">inventory_2 </span>
                    Item
                </a> 
                
                <a href="<?php echo e(route('transactions.index')); ?>"
                    class="<?php echo e(request()->routeIs('transactions.index')?
                'text-blue-500 border-b-2 border-blue-500 pb-1' : 'text-gray-600 hover:text-blue-600'); ?> flex items-center gap-1">
                    <span class="material-icons text-base">receipet_long</span>
                    Transaksi
                </a>
                 
                <a href="<?php echo e(route('transactions.history')); ?>"
                    class="<?php echo e(request()->routeIs('transactions.history')?
                'text-blue-500 border-b-2 border-blue-500 pb-1' : 'text-gray-600 hover:text-blue-600'); ?> flex items-center gap-1">
                    <span class="material-icons text-base">history</span>
                    Riwayat
                </a>
                </a>
            </div>
         </div>
          
        <form action="<?php echo e(route('logout')); ?>" method="post" class="m-0">
            <?php echo csrf_field(); ?>
            <button type="submit" class="text-gray-500 hover:text-red-500 font-medium flex items-center gap-1 transition">
                <span class="material-icons text-base"> logout</span>
                keluar
            </button>
        </form>
    </div>

</nav><?php /**PATH C:\xamppp\htdocs\toko_andri\resources\views/navbar.blade.php ENDPATH**/ ?>