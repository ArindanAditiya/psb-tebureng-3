export type UserRole = 'super_admin' | 'admin_pembayaran' | 'admin_pendaftaran';

export type TestScores = {
  membaca: number | null;
  menulis: number | null;
  hafalan: number | null;
  pengetahuan: number | null;
};

export type TestEvaluation = {
  status: 'Belum dinilai' | 'Lulus dengan sempurna' | 'Lulus tes' | 'Tidak lulus';
  lulus: boolean;
  rataRata: number;
};

export function clampScore(value: unknown): number | null {
  if (value === null || value === undefined || value === '') return null;
  const num = Number(value);
  if (!Number.isFinite(num)) return null;
  return Math.max(0, Math.min(100, Math.round(num)));
}

export function evaluateTestResult(scores: TestScores): TestEvaluation {
  const m = clampScore(scores.membaca);
  const w = clampScore(scores.menulis);
  const h = clampScore(scores.hafalan);
  const p = clampScore(scores.pengetahuan);

  if (m === null || w === null || h === null || p === null) {
    return { status: 'Belum dinilai', lulus: false, rataRata: 0 };
  }

  const rataRata = Math.round(((m + w + h + p) / 4) * 100) / 100;
  if (rataRata >= 90) {
    return { status: 'Lulus dengan sempurna', lulus: true, rataRata };
  }
  if (rataRata >= 70) {
    return { status: 'Lulus tes', lulus: true, rataRata };
  }
  return { status: 'Tidak lulus', lulus: false, rataRata };
}

export function parseRupiah(input: string | number): number {
  if (typeof input === 'number') {
    return Number.isFinite(input) ? Math.max(0, Math.round(input)) : 0;
  }
  const digits = String(input).replace(/[^\d]/g, '');
  if (!digits) return 0;
  return Number.parseInt(digits, 10) || 0;
}

export function formatRupiah(amount: number): string {
  const safe = Math.max(0, Math.round(Number(amount) || 0));
  return 'Rp ' + safe.toLocaleString('id-ID');
}

export type PaymentEntryInput = {
  nominal: number;
};

export type PaymentSummary = {
  totalTagihan: number;
  totalDibayar: number;
  tunggakan: number;
  statusKonfirmasi: 'Baru submit' | 'Menunggak' | 'Terkonfirmasi';
};

export function calculatePaymentSummary(
  totalTagihan: number,
  payments: PaymentEntryInput[]
): PaymentSummary {
  const tagihan = Math.max(0, Math.round(Number(totalTagihan) || 0));
  const totalDibayar = payments.reduce(
    (sum, item) => sum + Math.max(0, Math.round(Number(item.nominal) || 0)),
    0
  );
  const tunggakan = Math.max(0, tagihan - totalDibayar);

  let statusKonfirmasi: PaymentSummary['statusKonfirmasi'] = 'Baru submit';
  if (payments.length > 0) {
    statusKonfirmasi = tunggakan === 0 ? 'Terkonfirmasi' : 'Menunggak';
  }

  return {
    totalTagihan: tagihan,
    totalDibayar,
    tunggakan,
    statusKonfirmasi,
  };
}

export function normalizePhone(phone: string): string {
  return String(phone || '').replace(/[\s\-()]/g, '').trim();
}

export function normalizeRole(role: string): UserRole | null {
  const clean = String(role || '').trim().toLowerCase().replace(/\s+/g, '_');
  if (clean === 'super_admin' || clean === 'superadmin') return 'super_admin';
  if (clean === 'admin_pembayaran') return 'admin_pembayaran';
  if (clean === 'admin_pendaftaran') return 'admin_pendaftaran';
  return null;
}

export function formatRoleLabel(role: string): string {
  const normalized = normalizeRole(role);
  if (normalized === 'super_admin') return 'Super Admin';
  if (normalized === 'admin_pembayaran') return 'Admin Pembayaran';
  if (normalized === 'admin_pendaftaran') return 'Admin Pendaftaran';
  return String(role || '');
}

export function getDashboardPathForRole(role: string): string {
  const normalized = normalizeRole(role);
  if (normalized === 'super_admin') return '/2.2-dashboard-super-admin.html';
  if (normalized === 'admin_pembayaran') return '/3.1-transaksi-pembayaran-pendaftaran.html';
  if (normalized === 'admin_pendaftaran') return '/4.1-dashboard-admin-pendaftaran.html';
  return '/2.1-login-admin.html';
}

export function getRequiredRoleForPath(pathname: string): UserRole | null {
  const clean = pathname.split('?')[0].replace(/^\/+/, '');
  if (clean === '2.1-login-admin.html') return null;
  if (/^2\.(2|3|4|5|6|7|8|9|10|11)-/.test(clean)) return 'super_admin';
  if (/^3\.(1|2|3)-/.test(clean)) return 'admin_pembayaran';
  if (/^4\.(1|2|3|4|5|6|7)-/.test(clean)) return 'admin_pendaftaran';
  return null;
}

export function canAccessPagePath(userRole: string | null | undefined, pathname: string): boolean {
  const required = getRequiredRoleForPath(pathname);
  if (!required) return true;
  const normalized = normalizeRole(userRole || '');
  return normalized === required;
}

export function formatCountdown(targetIso: string, nowMs: number = Date.now()): {
  days: string;
  hours: string;
  minutes: string;
  seconds: string;
  expired: boolean;
} {
  const targetMs = new Date(targetIso).getTime();
  if (!Number.isFinite(targetMs) || targetMs <= nowMs) {
    return { days: '00', hours: '00', minutes: '00', seconds: '00', expired: true };
  }
  const diffSec = Math.floor((targetMs - nowMs) / 1000);
  const days = Math.floor(diffSec / 86400);
  const hours = Math.floor((diffSec % 86400) / 3600);
  const minutes = Math.floor((diffSec % 3600) / 60);
  const seconds = diffSec % 60;
  const pad = (n: number) => String(n).padStart(2, '0');
  return {
    days: pad(days),
    hours: pad(hours),
    minutes: pad(minutes),
    seconds: pad(seconds),
    expired: false,
  };
}

export function filterItems<T extends Record<string, unknown>>(
  items: T[],
  query: string,
  searchKeys: (keyof T)[],
  filterKey?: keyof T,
  filterValue?: string
): T[] {
  const q = String(query || '').trim().toLowerCase();
  const fv = String(filterValue || '').trim().toLowerCase();

  return items.filter((item) => {
    if (filterKey && fv) {
      const itemVal = String(item[filterKey] ?? '').trim().toLowerCase();
      if (itemVal !== fv) return false;
    }
    if (!q) return true;
    return searchKeys.some((key) =>
      String(item[key] ?? '').toLowerCase().includes(q)
    );
  });
}
