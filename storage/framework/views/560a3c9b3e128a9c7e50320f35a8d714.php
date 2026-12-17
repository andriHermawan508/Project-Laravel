<html>
    <head>
        <title>Laporan Produk Toko Andri</title>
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
            <div class="title"> LAPORAN DATA PRODUK TOKO ANDRI</div>
            <p>Di cetak Secara Otomatis oleh Sistem</p>
        </div>
        <table>
            <thead>
                <tr>
                    <th style="width: 5%">No</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Deskripsi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td class="text-center"><?php echo e($key+ 1); ?></td>
                    <td><?php echo e($p->nama_barang); ?></td>
                    <td> RP. <?php echo e(number_format($p->harga,0,',','.')); ?></td>
                    <td><?php echo e($p->stok); ?></td>
                    <td><?php echo e($p->deskripsi); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </body>
</html><?php /**PATH C:\xamppp\htdocs\toko_andri\resources\views/products/product_pdf.blade.php ENDPATH**/ ?>