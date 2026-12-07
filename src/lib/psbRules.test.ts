import test from 'node:test';
import assert from 'node:assert/strict';
import {
  calculatePaymentSummary,
  canAccessPagePath,
  evaluateTestResult,
  filterItems,
  formatCountdown,
  formatRoleLabel,
  formatRupiah,
  getDashboardPathForRole,
  normalizePhone,
  parseRupiah,
} from './psbRules.ts';

test('evaluateTestResult grades perfect, pass, fail, and incomplete scores', () => {
  assert.deepEqual(
    evaluateTestResult({ membaca: 100, menulis: 95, hafalan: 90, pengetahuan: 95 }),
    { status: 'Lulus dengan sempurna', lulus: true, rataRata: 95 }
  );
  assert.deepEqual(
    evaluateTestResult({ membaca: 80, menulis: 75, hafalan: 70, pengetahuan: 75 }),
    { status: 'Lulus tes', lulus: true, rataRata: 75 }
  );
  assert.deepEqual(
    evaluateTestResult({ membaca: 60, menulis: 55, hafalan: 65, pengetahuan: 60 }),
    { status: 'Tidak lulus', lulus: false, rataRata: 60 }
  );
  assert.deepEqual(
    evaluateTestResult({ membaca: 100, menulis: null, hafalan: 90, pengetahuan: 80 }),
    { status: 'Belum dinilai', lulus: false, rataRata: 0 }
  );
});

test('parseRupiah and formatRupiah handle Indonesian currency formatting', () => {
  assert.equal(parseRupiah('Rp 2.000.000'), 2000000);
  assert.equal(parseRupiah('1500000'), 1500000);
  assert.equal(formatRupiah(2000000), 'Rp 2.000.000');
  assert.equal(formatRupiah(0), 'Rp 0');
});

test('calculatePaymentSummary tracks installments, arrears, and status transitions', () => {
  assert.deepEqual(calculatePaymentSummary(2000000, []), {
    totalTagihan: 2000000,
    totalDibayar: 0,
    tunggakan: 2000000,
    statusKonfirmasi: 'Baru submit',
  });

  assert.deepEqual(
    calculatePaymentSummary(2000000, [{ nominal: 1000000 }]),
    {
      totalTagihan: 2000000,
      totalDibayar: 1000000,
      tunggakan: 1000000,
      statusKonfirmasi: 'Menunggak',
    }
  );

  assert.deepEqual(
    calculatePaymentSummary(2000000, [{ nominal: 1000000 }, { nominal: 1200000 }]),
    {
      totalTagihan: 2000000,
      totalDibayar: 2200000,
      tunggakan: 0,
      statusKonfirmasi: 'Terkonfirmasi',
    }
  );
});

test('role routing and page access guards enforce strict separation', () => {
  assert.equal(getDashboardPathForRole('super_admin'), '/2.2-dashboard-super-admin.html');
  assert.equal(getDashboardPathForRole('Admin Pembayaran'), '/3.1-transaksi-pembayaran-pendaftaran.html');
  assert.equal(getDashboardPathForRole('admin_pendaftaran'), '/4.1-dashboard-admin-pendaftaran.html');
  assert.equal(formatRoleLabel('admin_pembayaran'), 'Admin Pembayaran');

  assert.equal(canAccessPagePath('super_admin', '/2.3-kelola-pengguna.html'), true);
  assert.equal(canAccessPagePath('super_admin', '/3.1-transaksi-pembayaran-pendaftaran.html'), false);
  assert.equal(canAccessPagePath('admin_pembayaran', '/3.2-kelola-transaksi-pembayaran.html'), true);
  assert.equal(canAccessPagePath('admin_pendaftaran', '/4.5-input-nilai-tes-seleksi.html'), true);
  assert.equal(canAccessPagePath(null, '/2.2-dashboard-super-admin.html'), false);
  assert.equal(canAccessPagePath(null, '/1.3-pendaftaran-awal-santri.html'), true);
});

test('formatCountdown and filterItems and normalizePhone behave deterministically', () => {
  const now = Date.UTC(2026, 0, 1, 0, 0, 0);
  const target = new Date(now + (2 * 86400 + 3 * 3600 + 4 * 60 + 5) * 1000).toISOString();
  assert.deepEqual(formatCountdown(target, now), {
    days: '02',
    hours: '03',
    minutes: '04',
    seconds: '05',
    expired: false,
  });

  const rows = [
    { nama: 'Ahmad Fauzi', unit: 'SMP' },
    { nama: 'Siti Aminah', unit: 'MA' },
  ];
  assert.equal(filterItems(rows, 'ahmad', ['nama']).length, 1);
  assert.equal(filterItems(rows, '', ['nama'], 'unit', 'MA').length, 1);
  assert.equal(normalizePhone('0811-2233 4455'), '081122334455');
});
