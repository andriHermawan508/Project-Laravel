<html>
    <head>
        <title>Laporan Riwayat Transaksi</title>
         <style>
            body {
                font-size: 12px;
                color: #2f0381;
            }
            .header {
                text-align: center;
                margin-bottom: 25px;
                border-bottom: 3px solid coral;
                padding-bottom: 10px;
            }
            .title{
                font-size: 18px;
                font-weight: bold;
            }
            table {
                width: 100%;
                border-collapse: collapse;
            }
            th{
                background-color: #f2f2f2;
                font-weight: bold;
                padding: 8px;
                border: 1px solid #ddd;
            }
            td{
                  padding: 8px;
                border: 1px solid #ddd;
            }
            .text-center{
                text-align: center;
            }
        </style>
    </head>
    <body>
        <div class="header">
            <div class="title"> LAPORAN DATA RIWAYAT TRANSAKSI TOKO ANDRI</div>
            <p>Di cetak Secara Otomatis oleh Sistem</p>
        </div>
        <table>
            <thead>
                            <tr class="bg-gray-100 text-gray-800 ">
                                <th class="p-4">Waktu Transaksi</th>
                                <th class="p-4">No Nota</th>
                                <th class="p-4">Daftar Item & Quantity</th>
                                <th class="p-4">Total Pendapatan</th>
                            </tr>
                        </thead>
            <tbody>
                 <?php $__currentLoopData = $transaction; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="p-4 text-blue-600"><?php echo e($t->created_at->format('d M Y - H:i')); ?> WIB</td>
                                <td class="p-4 text-gray-600"><?php echo e($t->no_nota); ?></td>
                                <td class="p-4 ">
                                    <?php $__currentLoopData = $t->details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="bg-amber-100 text-blue-800 px-2 py-1.5 reounded ">
                                            <?php echo e($detail->product->nama_barang??'Produk DIhapus'); ?>

                                            <span class="text-blue-600 font-bold"><?php echo e($detail->quantity); ?></span> 
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </td>
                                <td class="p-4 text-green-600 font-bold">Rp. <?php echo e(number_format($t->total_harga, 0, ',', '.')); ?></td>
                            </tr>    
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </body>
</html><?php /**PATH C:\xamppp\htdocs\toko_andri\resources\views/transactions/transactions_pdf.blade.php ENDPATH**/ ?>