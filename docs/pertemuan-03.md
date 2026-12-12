# Pertemuan 3 - Catatan

## Yang sudah selesai
- Tabel: order_sequences, orders, order_items (dengan snapshot harga)
- Model: Order, OrderItem, OrderSequence (+ relasi di Customer/Branch)
- Service: OrderNumberGenerator (row lock, format LDR-{KODE}-{YYYYMMDD}-{000001})
- Controller: OrderController (index, create, store, show, print)
- Form Request: StoreOrderRequest
- Halaman: daftar order, form order (Alpine.js), detail, cetak nota 58mm
- Validasi server: minimum_quantity, quantity_step, service aktif
- Pembuatan order dalam DB::transaction()
- Feature test: OrderCreationTest (7 kasus)

## Aturan kunci
- Harga dihitung server, bukan browser.
- Snapshot tersimpan di order_items (nama, unit, harga).
- Akses order dibatasi branch scope.

## TODO pertemuan berikutnya
- Status item & antrean produksi (P4)
- Pembayaran DP/pelunasan (P5)

## Hasil Uji Manual Snapshot Harga
Telah dilakukan pembuatan 3 transaksi dengan kombinasi layanan berbeda (Kiloan + Satuan, Sepatu, dan Karpet) pada Cabang Balikpapan (BJM). Ketika harga dasar layanan Cuci Setrika Kiloan diubah dari Rp 8.000 menjadi Rp 15.000 pada master data layanan, rincian dan total transaksi order lama tetap tercatat sebesar Rp 8.000/kg (total Rp 54.000) karena sistem menyimpan snapshot harga di tabel `order_items`. Sementara itu, transaksi baru yang dibuat setelah perubahan tarif langsung menggunakan harga terbaru sebesar Rp 15.000/kg.

