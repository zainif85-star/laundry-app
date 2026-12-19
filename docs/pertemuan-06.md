# Pertemuan 6 — Catatan

## Yang sudah selesai
- Index komposit: idx_orders_report, idx_payments_report
- ReportService: salesByPeriod, byService, byPaymentMethod, byBranch, receivables
- DashboardService: branchSummary, ownerSummary
- DashboardController: owner vs branch view
- ReportController: 5 laporan dengan filter tanggal & branch scope
- Views: dashboard/owner, dashboard/branch, reports/{index, sales, by-service, by-payment-method, by-branch, receivables}
- Partial filter bersama (reports/_filters)
- Feature test: ReportScopeTest (9 kasus)

## Definisi omzet
- Omzet = akrual = SUM(orders.total_amount) WHERE status != cancelled
- Kas masuk = SUM(payments.amount) WHERE status = success
- Piutang = total_amount - paid per order aktif
- Laporan per layanan memakai master `services.name` terkini

## Aturan akses
- Non-owner: paksa cabang aktif (abaikan `branch_id` dari request)
- Owner: boleh pilih cabang, atau konsolidasi via `by-branch`
- by-branch: owner only

## TODO pertemuan berikutnya
- Policy dan audit log
- Komplain/klaim
- Refund
- Feature test menyeluruh