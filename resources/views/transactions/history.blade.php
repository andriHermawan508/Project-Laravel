<html>
    <head>
         <title>Riwayat Transaksi </title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    </head>
    <body class="bg-gray-100 ">
        @include('navbar')
        <div class="max-w-6xl mx-auto bg-white rounded shadow-sm mt-6 ">
            <div class="flex gap-2 mb-5">
                 <h2 class="text-xl font-bold mb-6 text-gray-800 flex items-center gap-2 ">
                <span class="material-icons text-blue-600">
                    history

                </span>Riwayat Transaksi Penjualan 
            </h2>
            <a href="{{ route('riwayat_transaksi.pdf') }}" class="bg-red-500 text-white font-medium px-4 py-2 rounded flex items-center gap-1 hover:bg-red-700 transition">
                <span class="material-icons text-sm">picture_as_pdf</span>Simpan Sebagai Pdf
            </a>
            </div>
           
            @if ($history->isEmpty())
                <div class="text-center py-16 text-gray-400 ">
                    <span class="material-icons text-5xl mb-2">
                        receipt_long

                    </span>
                    <p class="text-sm">Belum ada riwayat transaksi.</p>
                </div>
                
            @else
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse ">
                        <thead>
                            <tr class="bg-gray-100 text-gray-800 ">
                                <th class="p-4">Waktu Transaksi</th>
                                <th class="p-4">No Nota</th>
                                <th class="p-4">Daftar Item & Quantity</th>
                                <th class="p-4">Total Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm text-gray-700 divide-y">
                            @foreach ($history as $h)
                            <tr>
                                <td class="p-4 text-blue-600">{{ $h->created_at->format('d M Y - H:i') }} WIB</td>
                                <td class="p-4 text-gray-600">{{ $h->no_nota}}</td>
                                <td class="p-4 ">
                                    @foreach ( $h->details as $detail )
                                        <div class="bg-amber-100 text-blue-800 px-2 py-1.5 reounded ">
                                            {{ $detail->product->nama_barang??'Produk DIhapus' }}
                                            <span class="text-blue-600 font-bold">{{ $detail->quantity }}</span> 
                                        </div>
                                    @endforeach
                                </td>
                                <td class="p-4 text-green-600 font-bold">Rp. {{ number_format($h->total_harga, 0, ',', '.') }}</td>
                            </tr>    
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </body>
</html>