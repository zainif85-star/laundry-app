# Pertemuan 5 — Catatan

## Yang sudah selesai
- Tabel: cash_sessions, payment_sequences, payments
- Model: CashSession, Payment, PaymentSequence
- PaymentNumberGenerator (PAY-{KODE}-{YYYYMMDD}-{NNNNNN})
- PaymentService: recordPayment (lockForUpdate, idempotency, anti-overpayment), refreshPaymentStatus
- CashSessionService: open, close, requireOpenSession
- Controller: PaymentController, CashSessionController
- Views: form pembayaran, halaman Sesi Kas, form tutup kasir
- Order show: panel pembayaran + riwayat
- Handover: gate lunas
- Feature test: 9 kasus

## Aturan kunci
- Status pembayaran order dihitung dari jumlah payments sukses.
- Idempotency key mencegah duplikasi pada retry.
- Cash payment wajib sesi kas terbuka.
- Transfer/QRIS tidak butuh sesi kas.
- Overpayment ditolak.
- Hanya pemilik sesi yang boleh menutup.

## TODO pertemuan berikutnya
- Laporan penjualan, per cabang, per layanan, per metode bayar
- Dashboard owner dan cabang
- Piutang korporat (bila diperlukan)

## Hasil Penugasan Pertemuan 5 — Uji Pembayaran & Tutup Sesi Kas

Akun Kasir: `kasir.bjm@laundry.test` (Cabang BJM)
Kas Awal (Opening Balance): Rp 100.000

### Rincian Transaksi
| Order | Layanan | Total | Pembayaran 1 | Pembayaran 2 | Status Bayar | Masuk Laci Tunai |
| --- | --- | --- | --- | --- | --- | --- |
| Order A | Cuci Setrika Kiloan (3 kg) | Rp 24.000 | Tunai Rp 10.000 (DP) | Tunai Rp 14.000 (Lunas) | `paid` | Rp 24.000 |
| Order B | Deep Clean Sepatu (1 psg) | Rp 35.000 | Transfer Rp 15.000 (DP, `TRF-001`) | QRIS Rp 20.000 (Lunas, `QRIS-001`) | `paid` | Rp 0 |
| Order C | Kemeja (2 pcs) | Rp 30.000 | Tunai Rp 30.000 (Lunas) | - | `paid` | Rp 30.000 |

### Rekap Penutupan Sesi Kas
- Kas Awal: Rp 100.000
- Total Pembayaran Tunai (Order A + Order C): Rp 54.000
- Total Pembayaran Non-Tunai (Order B: Transfer + QRIS): Rp 35.000 (tidak dihitung ke kas fisik laci)
- Expected Balance (Sistem): Rp 154.000
- Actual Balance (Uang Fisik, simulasi): Rp 153.500
- Selisih (`actual - expected`): -Rp 500 (kurang Rp 500)