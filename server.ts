import 'dotenv/config';
import crypto from 'crypto';
import express, { type NextFunction, type Request, type Response } from 'express';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';
import { createServer as createViteServer } from 'vite';
import {
  calculatePaymentSummary,
  canAccessPagePath,
  evaluateTestResult,
  formatRoleLabel,
  getDashboardPathForRole,
  normalizePhone,
  normalizeRole,
  parseRupiah,
  type UserRole,
} from './src/lib/psbRules.ts';

const __filename = fileURLToPath(import.meta.url);
const __dirname = path.dirname(__filename);

const PORT = 3000;
const DATA_DIR = path.join(__dirname, 'data');
const DB_FILE = path.join(DATA_DIR, 'db.json');
const UPLOAD_DIR = path.join(__dirname, 'public', 'uploads');
const SESSION_COOKIE = 'psb_session';
const SESSION_SECRET =
  process.env.SESSION_SECRET || crypto.randomBytes(32).toString('hex');

interface UserRecord {
  id: number;
  nama: string;
  username: string;
  whatsapp: string;
  role: UserRole;
  passwordHash: string;
  createdAt: string;
}

interface InformasiRecord {
  id: number;
  judul: string;
  periode: string;
  jenis: string;
  isiHtml: string;
  updatedAt: string;
}

interface BiayaRecord {
  id: number;
  periode: string;
  untuk: string;
  nominal: number;
  updatedAt: string;
}

interface PendaftaranAwalRecord {
  id: number;
  namaWali: string;
  noWhatsapp: string;
  namaSantri: string;
  tanggalLahir: string;
  unitPendidikan: string;
  periode: string;
  pasFotoUrl: string;
  pasFotoName: string;
  createdAt: string;
}

interface TesSeleksiRecord {
  id: number;
  pendaftarId: number;
  membaca: number | null;
  menulis: number | null;
  hafalan: number | null;
  pengetahuan: number | null;
  status: 'Belum dinilai' | 'Lulus dengan sempurna' | 'Lulus tes' | 'Tidak lulus';
  updatedAt: string;
}

interface PendaftaranUlangRecord {
  id: number;
  pendaftarId: number | null;
  namaWali: string;
  noWhatsapp: string;
  namaSantri: string;
  tanggalLahir: string;
  unitPendidikan: string;
  periode: string;
  ktpUrl: string;
  ktpName: string;
  kkUrl: string;
  kkName: string;
  pasFotoUrl: string;
  pasFotoName: string;
  aktaUrl: string;
  aktaName: string;
  ijazahUrl: string;
  ijazahName: string;
  buktiPembayaranUrl: string;
  buktiPembayaranName: string;
  statusPembayaran: 'Baru submit' | 'Menunggak' | 'Terkonfirmasi';
  statusKonfirmasi: 'Menunggu konfirmasi' | 'Dikonfirmasi';
  createdAt: string;
}

interface RiwayatPembayaranRecord {
  id: number;
  pendaftaranUlangId: number;
  nominal: number;
  tunggakan: number;
  tanggalPembayaran: string;
  statusKonfirmasi: 'Baru submit' | 'Menunggak' | 'Terkonfirmasi';
  buktiUrl: string;
  buktiName: string;
  createdAt: string;
}

interface DatabaseSchema {
  closingAt: string;
  nextIds: {
    users: number;
    informasi: number;
    biaya: number;
    pendaftarAwal: number;
    tesSeleksi: number;
    pendaftaranUlang: number;
    riwayatPembayaran: number;
  };
  users: UserRecord[];
  informasi: InformasiRecord[];
  biaya: BiayaRecord[];
  pendaftarAwal: PendaftaranAwalRecord[];
  tesSeleksi: TesSeleksiRecord[];
  pendaftaranUlang: PendaftaranUlangRecord[];
  riwayatPembayaran: RiwayatPembayaranRecord[];
}

function hashPassword(plain: string): string {
  return crypto.createHash('sha256').update(plain).digest('hex');
}

function createSeedDatabase(): DatabaseSchema {
  const closingAt = new Date(Date.now() + 7 * 24 * 60 * 60 * 1000).toISOString();
  const now = new Date().toISOString();

  return {
    closingAt,
    nextIds: {
      users: 5,
      informasi: 6,
      biaya: 5,
      pendaftarAwal: 5,
      tesSeleksi: 5,
      pendaftaranUlang: 5,
      riwayatPembayaran: 4,
    },
    users: [
      {
        id: 1,
        nama: 'Ahmad Fauzi',
        username: 'ahmad.admin',
        whatsapp: '081111111111',
        role: 'super_admin',
        passwordHash: hashPassword('password'),
        createdAt: now,
      },
      {
        id: 2,
        nama: 'Muhammad Yusuf',
        username: 'yusuf.bayar',
        whatsapp: '082222222222',
        role: 'admin_pembayaran',
        passwordHash: hashPassword('password'),
        createdAt: now,
      },
      {
        id: 3,
        nama: 'Siti Aminah',
        username: 'siti.daftar',
        whatsapp: '083333333333',
        role: 'admin_pendaftaran',
        passwordHash: hashPassword('password'),
        createdAt: now,
      },
      {
        id: 4,
        nama: 'Lorem Ipsum',
        username: 'ipsumdolor',
        whatsapp: '084444444444',
        role: 'admin_pembayaran',
        passwordHash: hashPassword('password'),
        createdAt: now,
      },
    ],
    informasi: [
      {
        id: 1,
        judul: 'Alur pendaftaran santri baru',
        periode: '2025/2026',
        jenis: 'Panduan pendaftaran',
        isiHtml:
          '<p>Mulai perjalanan pendidikan di Pesantren Tebuireng 3 dengan menyiapkan data calon santri dan wali santri. Ikuti tahapan berikut agar proses pendaftaran berjalan tertib.</p>' +
          '<h3>Lengkapi pendaftaran awal</h3><p>Isi nama wali, nomor WhatsApp, identitas calon santri, tanggal lahir, serta unit pendidikan yang dipilih.</p>' +
          '<h3>Ikuti tes seleksi</h3><p>Periksa informasi pelaksanaan tes dan ikuti rangkaian seleksi sesuai arahan panitia.</p>' +
          '<h3>Lihat hasil dan daftar ulang</h3><p>Periksa pengumuman hasil tes. Calon santri yang lulus dapat melengkapi dokumen dan bukti pembayaran saat daftar ulang.</p>',
        updatedAt: now,
      },
      {
        id: 2,
        judul: 'Persyaratan & dokumen pendaftaran',
        periode: '2025/2026',
        jenis: 'Persyaratan',
        isiHtml:
          '<p>Pastikan seluruh berkas foto dan dokumen kependudukan disiapkan dalam format gambar (JPG/PNG/WEBP) yang jelas dan terbaca sebelum melakukan pendaftaran ulang.</p>' +
          '<h3>Dokumen wali santri</h3><p>Foto KTP wali santri yang masih berlaku dan foto Kartu Keluarga (KK) terbaru.</p>' +
          '<h3>Dokumen calon santri</h3><p>Pas foto terbaru ukuran 3x4 berlatar polos, foto Akta Kelahiran, serta foto Ijazah atau Surat Keterangan Lulus pendidikan terakhir.</p>',
        updatedAt: now,
      },
      {
        id: 3,
        judul: 'Jadwal dan pelaksanaan tes seleksi',
        periode: '2025/2026',
        jenis: 'Pelaksanaan tes',
        isiHtml:
          '<p>Tes seleksi calon santri baru Pesantren Tebuireng 3 diselenggarakan secara terjadwal sesuai gelombang pendaftaran yang berlaku.</p>' +
          '<h3>Materi tes seleksi</h3><p>Materi ujian meliputi tes Membaca Al-Qur’an, Menulis Arab/Latin, Hafalan surat pendek, dan Pengetahuan dasar keislaman serta akademik.</p>' +
          '<h3>Pengumuman hasil</h3><p>Hasil tes diumumkan secara daring melalui halaman Hasil Ujian Tes setelah proses penilaian oleh panitia selesai.</p>',
        updatedAt: now,
      },
      {
        id: 4,
        judul: 'Rincian biaya pendidikan',
        periode: '2025/2026',
        jenis: 'Panduan pendaftaran',
        isiHtml:
          '<p>Berikut merupakan rincian biaya administrasi pendaftaran dan pendaftaran ulang santri baru Pesantren Tebuireng 3 periode 2025/2026.</p>' +
          '<h3>Biaya pendaftaran awal pesantren</h3><p>Nominal pembayaran awal sebesar Rp 1.000.000 sesuai ketentuan panitia penerimaan santri baru.</p>' +
          '<h3>Biaya pendaftaran ulang (reguler)</h3><p>Nominal administrasi pendaftaran ulang reguler sebesar Rp 2.000.000 yang dibayarkan setelah calon santri dinyatakan lulus tes seleksi.</p>',
        updatedAt: now,
      },
      {
        id: 5,
        judul: 'Panduan pendaftaran ulang',
        periode: '2025/2026',
        jenis: 'Daftar ulang',
        isiHtml:
          '<p>Calon santri yang dinyatakan lulus tes seleksi wajib melakukan pendaftaran ulang sesuai jadwal yang ditetapkan panitia.</p>' +
          '<h3>Unggah kelengkapan berkas</h3><p>Lengkapi formulir pendaftaran ulang dengan mengunggah foto KTP, KK, pas foto, akta kelahiran, ijazah terakhir, serta bukti transfer pembayaran.</p>' +
          '<h3>Verifikasi admin pembayaran</h3><p>Admin pembayaran akan memverifikasi nominal dan bukti transfer sebelum status pendaftaran ulang santri dinyatakan terkonfirmasi.</p>',
        updatedAt: now,
      },
    ],
    biaya: [
      { id: 1, periode: '2025/2026', untuk: 'Pesantren', nominal: 1000000, updatedAt: now },
      {
        id: 2,
        periode: '2025/2026',
        untuk: 'Pendaftaran ulang reguler',
        nominal: 2000000,
        updatedAt: now,
      },
      { id: 3, periode: '2024/2025', untuk: 'Pesantren', nominal: 1000000, updatedAt: now },
      {
        id: 4,
        periode: '2024/2025',
        untuk: 'Pendaftaran ulang reguler',
        nominal: 2000000,
        updatedAt: now,
      },
    ],
    pendaftarAwal: [
      {
        id: 1,
        namaWali: 'Wali pendaftar 1',
        noWhatsapp: '081234567801',
        namaSantri: 'Pendaftar 1',
        tanggalLahir: '2013-04-12',
        unitPendidikan: 'SMP',
        periode: '2025/2026',
        pasFotoUrl: '/assets/images/santri-hall.jpg',
        pasFotoName: 'pas-foto-1.jpg',
        createdAt: now,
      },
      {
        id: 2,
        namaWali: 'Wali pendaftar 2',
        noWhatsapp: '081234567802',
        namaSantri: 'Pendaftar 2',
        tanggalLahir: '2013-07-21',
        unitPendidikan: 'SMP',
        periode: '2025/2026',
        pasFotoUrl: '/assets/images/santri-hall.jpg',
        pasFotoName: 'pas-foto-2.jpg',
        createdAt: now,
      },
      {
        id: 3,
        namaWali: 'Wali pendaftar 3',
        noWhatsapp: '081234567803',
        namaSantri: 'Pendaftar 3',
        tanggalLahir: '2010-02-09',
        unitPendidikan: 'SMA',
        periode: '2025/2026',
        pasFotoUrl: '/assets/images/santri-hall.jpg',
        pasFotoName: 'pas-foto-3.jpg',
        createdAt: now,
      },
      {
        id: 4,
        namaWali: 'Wali pendaftar 4',
        noWhatsapp: '081234567804',
        namaSantri: 'Pendaftar 4',
        tanggalLahir: '2010-11-18',
        unitPendidikan: 'MA',
        periode: '2025/2026',
        pasFotoUrl: '/assets/images/santri-hall.jpg',
        pasFotoName: 'pas-foto-4.jpg',
        createdAt: now,
      },
    ],
    tesSeleksi: [
      {
        id: 1,
        pendaftarId: 1,
        membaca: 100,
        menulis: 100,
        hafalan: 100,
        pengetahuan: 100,
        status: 'Lulus dengan sempurna',
        updatedAt: now,
      },
      {
        id: 2,
        pendaftarId: 2,
        membaca: null,
        menulis: null,
        hafalan: null,
        pengetahuan: null,
        status: 'Belum dinilai',
        updatedAt: now,
      },
      {
        id: 3,
        pendaftarId: 3,
        membaca: 85,
        menulis: 80,
        hafalan: 78,
        pengetahuan: 82,
        status: 'Lulus tes',
        updatedAt: now,
      },
      {
        id: 4,
        pendaftarId: 4,
        membaca: 92,
        menulis: 90,
        hafalan: 94,
        pengetahuan: 91,
        status: 'Lulus dengan sempurna',
        updatedAt: now,
      },
    ],
    pendaftaranUlang: [
      {
        id: 1,
        pendaftarId: 1,
        namaWali: 'Wali pendaftar 1',
        noWhatsapp: '081234567801',
        namaSantri: 'Pendaftar 1',
        tanggalLahir: '2013-04-12',
        unitPendidikan: 'SMP',
        periode: '2025/2026',
        ktpUrl: '/assets/images/santri-hall.jpg',
        ktpName: 'ktp-wali-1.jpg',
        kkUrl: '/assets/images/santri-hall.jpg',
        kkName: 'kk-wali-1.jpg',
        pasFotoUrl: '/assets/images/santri-hall.jpg',
        pasFotoName: 'pas-foto-1.jpg',
        aktaUrl: '/assets/images/santri-hall.jpg',
        aktaName: 'akta-1.jpg',
        ijazahUrl: '/assets/images/santri-hall.jpg',
        ijazahName: 'ijazah-1.jpg',
        buktiPembayaranUrl: '/assets/images/santri-hall.jpg',
        buktiPembayaranName: 'bukti-bayar-1.jpg',
        statusPembayaran: 'Baru submit',
        statusKonfirmasi: 'Menunggu konfirmasi',
        createdAt: now,
      },
      {
        id: 2,
        pendaftarId: 2,
        namaWali: 'Wali pendaftar 2',
        noWhatsapp: '081234567802',
        namaSantri: 'Pendaftar 2',
        tanggalLahir: '2013-07-21',
        unitPendidikan: 'SMP',
        periode: '2025/2026',
        ktpUrl: '/assets/images/santri-hall.jpg',
        ktpName: 'ktp-wali-2.jpg',
        kkUrl: '/assets/images/santri-hall.jpg',
        kkName: 'kk-wali-2.jpg',
        pasFotoUrl: '/assets/images/santri-hall.jpg',
        pasFotoName: 'pas-foto-2.jpg',
        aktaUrl: '/assets/images/santri-hall.jpg',
        aktaName: 'akta-2.jpg',
        ijazahUrl: '/assets/images/santri-hall.jpg',
        ijazahName: 'ijazah-2.jpg',
        buktiPembayaranUrl: '/assets/images/santri-hall.jpg',
        buktiPembayaranName: 'bukti-bayar-2.jpg',
        statusPembayaran: 'Menunggak',
        statusKonfirmasi: 'Menunggu konfirmasi',
        createdAt: now,
      },
      {
        id: 3,
        pendaftarId: 3,
        namaWali: 'Wali pendaftar 3',
        noWhatsapp: '081234567803',
        namaSantri: 'Pendaftar 3',
        tanggalLahir: '2010-02-09',
        unitPendidikan: 'SMA',
        periode: '2025/2026',
        ktpUrl: '/assets/images/santri-hall.jpg',
        ktpName: 'ktp-wali-3.jpg',
        kkUrl: '/assets/images/santri-hall.jpg',
        kkName: 'kk-wali-3.jpg',
        pasFotoUrl: '/assets/images/santri-hall.jpg',
        pasFotoName: 'pas-foto-3.jpg',
        aktaUrl: '/assets/images/santri-hall.jpg',
        aktaName: 'akta-3.jpg',
        ijazahUrl: '/assets/images/santri-hall.jpg',
        ijazahName: 'ijazah-3.jpg',
        buktiPembayaranUrl: '/assets/images/santri-hall.jpg',
        buktiPembayaranName: 'bukti-bayar-3.jpg',
        statusPembayaran: 'Terkonfirmasi',
        statusKonfirmasi: 'Dikonfirmasi',
        createdAt: now,
      },
      {
        id: 4,
        pendaftarId: 4,
        namaWali: 'Wali pendaftar 4',
        noWhatsapp: '081234567804',
        namaSantri: 'Pendaftar 4',
        tanggalLahir: '2010-11-18',
        unitPendidikan: 'MA',
        periode: '2025/2026',
        ktpUrl: '/assets/images/santri-hall.jpg',
        ktpName: 'ktp-wali-4.jpg',
        kkUrl: '/assets/images/santri-hall.jpg',
        kkName: 'kk-wali-4.jpg',
        pasFotoUrl: '/assets/images/santri-hall.jpg',
        pasFotoName: 'pas-foto-4.jpg',
        aktaUrl: '/assets/images/santri-hall.jpg',
        aktaName: 'akta-4.jpg',
        ijazahUrl: '/assets/images/santri-hall.jpg',
        ijazahName: 'ijazah-4.jpg',
        buktiPembayaranUrl: '/assets/images/santri-hall.jpg',
        buktiPembayaranName: 'bukti-bayar-4.jpg',
        statusPembayaran: 'Terkonfirmasi',
        statusKonfirmasi: 'Dikonfirmasi',
        createdAt: now,
      },
    ],
    riwayatPembayaran: [
      {
        id: 1,
        pendaftaranUlangId: 2,
        nominal: 1000000,
        tunggakan: 1000000,
        tanggalPembayaran: '12 Desember 2025',
        statusKonfirmasi: 'Menunggak',
        buktiUrl: '/assets/images/santri-hall.jpg',
        buktiName: 'bukti-bayar-2.jpg',
        createdAt: now,
      },
      {
        id: 2,
        pendaftaranUlangId: 3,
        nominal: 2000000,
        tunggakan: 0,
        tanggalPembayaran: '14 Desember 2025',
        statusKonfirmasi: 'Terkonfirmasi',
        buktiUrl: '/assets/images/santri-hall.jpg',
        buktiName: 'bukti-bayar-3.jpg',
        createdAt: now,
      },
      {
        id: 3,
        pendaftaranUlangId: 4,
        nominal: 2000000,
        tunggakan: 0,
        tanggalPembayaran: '15 Desember 2025',
        statusKonfirmasi: 'Terkonfirmasi',
        buktiUrl: '/assets/images/santri-hall.jpg',
        buktiName: 'bukti-bayar-4.jpg',
        createdAt: now,
      },
    ],
  };
}

function loadDb(): DatabaseSchema {
  fs.mkdirSync(DATA_DIR, { recursive: true });
  fs.mkdirSync(UPLOAD_DIR, { recursive: true });
  if (!fs.existsSync(DB_FILE)) {
    const seed = createSeedDatabase();
    fs.writeFileSync(DB_FILE, JSON.stringify(seed, null, 2), 'utf-8');
    return seed;
  }
  const raw = fs.readFileSync(DB_FILE, 'utf-8');
  return JSON.parse(raw) as DatabaseSchema;
}

function saveDb(db: DatabaseSchema): void {
  fs.mkdirSync(DATA_DIR, { recursive: true });
  const tmp = `${DB_FILE}.tmp`;
  fs.writeFileSync(tmp, JSON.stringify(db, null, 2), 'utf-8');
  fs.renameSync(tmp, DB_FILE);
}

function getActiveRegulerFee(db: DatabaseSchema): number {
  const active =
    db.biaya.find(
      (b) =>
        b.periode === '2025/2026' &&
        b.untuk.toLowerCase().includes('pendaftaran ulang')
    ) ||
    db.biaya.find((b) => b.untuk.toLowerCase().includes('pendaftaran ulang'));
  return active ? active.nominal : 2000000;
}

function formatIndonesianDate(date = new Date()): string {
  return date.toLocaleDateString('id-ID', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
  });
}

function parseCookies(cookieHeader: string | undefined): Record<string, string> {
  const result: Record<string, string> = {};
  if (!cookieHeader) return result;
  for (const part of cookieHeader.split(';')) {
    const idx = part.indexOf('=');
    if (idx === -1) continue;
    const key = part.slice(0, idx).trim();
    const val = decodeURIComponent(part.slice(idx + 1).trim());
    result[key] = val;
  }
  return result;
}

function signSession(userId: number, role: UserRole): string {
  const payload = Buffer.from(
    JSON.stringify({ uid: userId, role, exp: Date.now() + 7 * 86400 * 1000 })
  ).toString('base64url');
  const sig = crypto
    .createHmac('sha256', SESSION_SECRET)
    .update(payload)
    .digest('base64url');
  return `${payload}.${sig}`;
}

function verifySession(token: string | undefined): { uid: number; role: UserRole } | null {
  if (!token || !token.includes('.')) return null;
  const [payload, sig] = token.split('.');
  const expected = crypto
    .createHmac('sha256', SESSION_SECRET)
    .update(payload)
    .digest('base64url');
  if (sig.length !== expected.length) return null;
  if (!crypto.timingSafeEqual(Buffer.from(sig), Buffer.from(expected))) return null;
  try {
    const parsed = JSON.parse(Buffer.from(payload, 'base64url').toString('utf-8')) as {
      uid: number;
      role: UserRole;
      exp: number;
    };
    if (!parsed.exp || parsed.exp < Date.now()) return null;
    return { uid: parsed.uid, role: parsed.role };
  } catch {
    return null;
  }
}

interface AuthedRequest extends Request {
  authUser?: Omit<UserRecord, 'passwordHash'> & { roleLabel: string };
}

function sanitizeUser(u: UserRecord) {
  return {
    id: u.id,
    nama: u.nama,
    username: u.username,
    whatsapp: u.whatsapp,
    role: u.role,
    roleLabel: formatRoleLabel(u.role),
    createdAt: u.createdAt,
  };
}

function attachUser(req: AuthedRequest, _res: Response, next: NextFunction): void {
  const cookies = parseCookies(req.headers.cookie);
  const session = verifySession(cookies[SESSION_COOKIE]);
  if (session) {
    const db = loadDb();
    const user = db.users.find((u) => u.id === session.uid);
    if (user) {
      req.authUser = sanitizeUser(user);
    }
  }
  next();
}

function requireRole(role: UserRole) {
  return (req: AuthedRequest, res: Response, next: NextFunction) => {
    if (!req.authUser) {
      res.status(401).json({ error: 'Silakan login terlebih dahulu.' });
      return;
    }
    if (req.authUser.role !== role) {
      res.status(403).json({ error: 'Anda tidak memiliki akses ke fitur ini.' });
      return;
    }
    next();
  };
}

async function startServer() {
  loadDb();
  const app = express();
  app.use(express.json({ limit: '12mb' }));
  app.use('/uploads', express.static(UPLOAD_DIR));
  app.use(attachUser);

  // =========================================================================
  // Auth API
  // =========================================================================
  app.get('/api/auth/me', (req: AuthedRequest, res: Response) => {
    res.json({
      authenticated: Boolean(req.authUser),
      user: req.authUser || null,
    });
  });

  app.post('/api/auth/login', (req: Request, res: Response) => {
    const namaInput = String(req.body?.nama || '').trim().toLowerCase();
    const waInput = normalizePhone(String(req.body?.whatsapp || ''));
    const remember = Boolean(req.body?.remember);

    if (!namaInput || !waInput) {
      res.status(422).json({ error: 'Nama dan nomor WhatsApp wajib diisi.' });
      return;
    }

    const db = loadDb();
    const user = db.users.find(
      (u) =>
        (u.nama.toLowerCase() === namaInput || u.username.toLowerCase() === namaInput) &&
        normalizePhone(u.whatsapp) === waInput
    );

    if (!user) {
      res.status(401).json({
        error: 'Nama/username atau nomor WhatsApp tidak terdaftar.',
      });
      return;
    }

    const token = signSession(user.id, user.role);
    res.cookie(SESSION_COOKIE, token, {
      httpOnly: true,
      sameSite: 'lax',
      path: '/',
      maxAge: remember ? 7 * 86400 * 1000 : 12 * 3600 * 1000,
    });

    res.json({
      user: sanitizeUser(user),
      redirectTo: getDashboardPathForRole(user.role),
    });
  });

  app.post('/api/auth/logout', (_req: Request, res: Response) => {
    res.clearCookie(SESSION_COOKIE, { path: '/' });
    res.json({ ok: true, redirectTo: '/2.1-login-admin.html' });
  });

  // =========================================================================
  // FilePond / Image Upload Endpoint
  // =========================================================================
  app.post('/api/uploads', (req: Request, res: Response) => {
    const filenameRaw = String(req.body?.filename || 'berkas.jpg');
    const dataUrl = String(req.body?.dataUrl || '');
    const match = /^data:(image\/(?:png|jpeg|jpg|webp));base64,(.+)$/i.exec(dataUrl);
    if (!match) {
      res.status(422).json({
        error: 'Format berkas harus berupa gambar (JPG, PNG, WEBP).',
      });
      return;
    }

    const mime = match[1].toLowerCase();
    const ext = mime.includes('png') ? 'png' : mime.includes('webp') ? 'webp' : 'jpg';
    const buffer = Buffer.from(match[2], 'base64');
    if (buffer.byteLength > 5 * 1024 * 1024) {
      res.status(422).json({ error: 'Ukuran gambar maksimal 5 MB.' });
      return;
    }

    const safeBase = filenameRaw
      .replace(/\.[^.]+$/, '')
      .replace(/[^a-zA-Z0-9_-]/g, '-')
      .slice(0, 40) || 'berkas';
    const storedName = `${Date.now()}-${crypto.randomBytes(4).toString('hex')}-${safeBase}.${ext}`;
    fs.mkdirSync(UPLOAD_DIR, { recursive: true });
    fs.writeFileSync(path.join(UPLOAD_DIR, storedName), buffer);

    res.json({
      url: `/uploads/${storedName}`,
      filename: filenameRaw,
    });
  });

  // =========================================================================
  // Public / Santri APIs
  // =========================================================================
  app.get('/api/public/landing', (_req: Request, res: Response) => {
    const db = loadDb();
    res.json({
      closingAt: db.closingAt,
      informasi: db.informasi,
      biayaReguler: getActiveRegulerFee(db),
    });
  });

  app.get('/api/public/informasi', (req: Request, res: Response) => {
    const db = loadDb();
    const id = req.query.id ? Number(req.query.id) : null;
    res.json({
      informasi: db.informasi,
      activeId: id && db.informasi.some((i) => i.id === id) ? id : db.informasi[0]?.id ?? null,
    });
  });

  app.post('/api/public/pendaftaran-awal', (req: Request, res: Response) => {
    const namaWali = String(req.body?.namaWali || '').trim();
    const noWhatsapp = normalizePhone(String(req.body?.noWhatsapp || ''));
    const namaSantri = String(req.body?.namaSantri || '').trim();
    const tanggalLahir = String(req.body?.tanggalLahir || '').trim();
    const unitPendidikan = String(req.body?.unitPendidikan || '').trim();
    const pasFotoUrl = String(req.body?.pasFotoUrl || '/assets/images/santri-hall.jpg');
    const pasFotoName = String(req.body?.pasFotoName || 'pas-foto.jpg');

    if (!namaWali || !noWhatsapp || !namaSantri || !tanggalLahir || !unitPendidikan) {
      res.status(422).json({
        error: 'Semua data wali dan calon santri wajib dilengkapi.',
      });
      return;
    }

    const db = loadDb();
    const now = new Date().toISOString();
    const newId = db.nextIds.pendaftarAwal++;
    const pendaftar: PendaftaranAwalRecord = {
      id: newId,
      namaWali,
      noWhatsapp,
      namaSantri,
      tanggalLahir,
      unitPendidikan,
      periode: '2025/2026',
      pasFotoUrl,
      pasFotoName,
      createdAt: now,
    };
    const tes: TesSeleksiRecord = {
      id: db.nextIds.tesSeleksi++,
      pendaftarId: newId,
      membaca: null,
      menulis: null,
      hafalan: null,
      pengetahuan: null,
      status: 'Belum dinilai',
      updatedAt: now,
    };

    db.pendaftarAwal.unshift(pendaftar);
    db.tesSeleksi.unshift(tes);
    saveDb(db);

    res.status(201).json({ pendaftar, tes });
  });

  app.get('/api/public/hasil-tes', (req: Request, res: Response) => {
    const db = loadDb();
    const idParam = req.query.id ? Number(req.query.id) : null;
    const q = String(req.query.q || '').trim().toLowerCase();

    let pendaftar: PendaftaranAwalRecord | undefined;
    if (idParam) {
      pendaftar = db.pendaftarAwal.find((p) => p.id === idParam);
    } else if (q) {
      pendaftar = db.pendaftarAwal.find(
        (p) =>
          p.namaSantri.toLowerCase().includes(q) ||
          normalizePhone(p.noWhatsapp).includes(normalizePhone(q))
      );
    } else {
      pendaftar = db.pendaftarAwal.find((p) => p.id === 1) || db.pendaftarAwal[0];
    }

    if (!pendaftar) {
      res.status(404).json({ error: 'Data hasil tes peserta tidak ditemukan.' });
      return;
    }

    const tes = db.tesSeleksi.find((t) => t.pendaftarId === pendaftar!.id) || {
      id: 0,
      pendaftarId: pendaftar.id,
      membaca: null,
      menulis: null,
      hafalan: null,
      pengetahuan: null,
      status: 'Belum dinilai' as const,
      updatedAt: pendaftar.createdAt,
    };

    res.json({
      pendaftar,
      tes,
      allPendaftar: db.pendaftarAwal.map((p) => ({
        id: p.id,
        namaSantri: p.namaSantri,
        unitPendidikan: p.unitPendidikan,
      })),
    });
  });

  app.get('/api/public/pendaftaran-ulang/init', (req: Request, res: Response) => {
    const db = loadDb();
    const idParam = req.query.id ? Number(req.query.id) : null;
    const pendaftar = idParam
      ? db.pendaftarAwal.find((p) => p.id === idParam) || null
      : null;
    res.json({
      biayaReguler: getActiveRegulerFee(db),
      pendaftar,
    });
  });

  app.post('/api/public/pendaftaran-ulang', (req: Request, res: Response) => {
    const namaWali = String(req.body?.namaWali || '').trim();
    const noWhatsapp = normalizePhone(String(req.body?.noWhatsapp || ''));
    const namaSantri = String(req.body?.namaSantri || '').trim();
    const tanggalLahir = String(req.body?.tanggalLahir || '').trim();
    const unitPendidikan = String(req.body?.unitPendidikan || '').trim();
    const pendaftarId = req.body?.pendaftarId ? Number(req.body.pendaftarId) : null;

    if (!namaWali || !noWhatsapp || !namaSantri || !tanggalLahir || !unitPendidikan) {
      res.status(422).json({
        error: 'Lengkapi data wali santri dan data calon santri terlebih dahulu.',
      });
      return;
    }

    const db = loadDb();
    const now = new Date().toISOString();
    const newId = db.nextIds.pendaftaranUlang++;
    const record: PendaftaranUlangRecord = {
      id: newId,
      pendaftarId,
      namaWali,
      noWhatsapp,
      namaSantri,
      tanggalLahir,
      unitPendidikan,
      periode: '2025/2026',
      ktpUrl: String(req.body?.ktpUrl || '/assets/images/santri-hall.jpg'),
      ktpName: String(req.body?.ktpName || 'ktp-wali.jpg'),
      kkUrl: String(req.body?.kkUrl || '/assets/images/santri-hall.jpg'),
      kkName: String(req.body?.kkName || 'kk-wali.jpg'),
      pasFotoUrl: String(req.body?.pasFotoUrl || '/assets/images/santri-hall.jpg'),
      pasFotoName: String(req.body?.pasFotoName || 'pas-foto.jpg'),
      aktaUrl: String(req.body?.aktaUrl || '/assets/images/santri-hall.jpg'),
      aktaName: String(req.body?.aktaName || 'akta-kelahiran.jpg'),
      ijazahUrl: String(req.body?.ijazahUrl || '/assets/images/santri-hall.jpg'),
      ijazahName: String(req.body?.ijazahName || 'ijazah.jpg'),
      buktiPembayaranUrl: String(
        req.body?.buktiPembayaranUrl || '/assets/images/santri-hall.jpg'
      ),
      buktiPembayaranName: String(req.body?.buktiPembayaranName || 'bukti-bayar.jpg'),
      statusPembayaran: 'Baru submit',
      statusKonfirmasi: 'Menunggu konfirmasi',
      createdAt: now,
    };

    db.pendaftaranUlang.unshift(record);
    saveDb(db);
    res.status(201).json({ pendaftaranUlang: record });
  });

  // =========================================================================
  // Super Admin APIs
  // =========================================================================
  app.get(
    '/api/super-admin/dashboard',
    requireRole('super_admin'),
    (_req: Request, res: Response) => {
      const db = loadDb();
      res.json({
        stats: {
          jumlahUser: db.users.length,
          jumlahPendaftarAwal: db.pendaftarAwal.length,
          jumlahPendaftaranUlang: db.pendaftaranUlang.length,
          jumlahInformasi: db.informasi.length,
        },
      });
    }
  );

  app.get(
    '/api/super-admin/users',
    requireRole('super_admin'),
    (_req: Request, res: Response) => {
      const db = loadDb();
      res.json({ users: db.users.map(sanitizeUser) });
    }
  );

  app.get(
    '/api/super-admin/users/:id',
    requireRole('super_admin'),
    (req: Request, res: Response) => {
      const db = loadDb();
      const user = db.users.find((u) => u.id === Number(req.params.id));
      if (!user) {
        res.status(404).json({ error: 'Pengguna tidak ditemukan.' });
        return;
      }
      res.json({ user: sanitizeUser(user) });
    }
  );

  app.post(
    '/api/super-admin/users',
    requireRole('super_admin'),
    (req: Request, res: Response) => {
      const nama = String(req.body?.nama || '').trim();
      const username = String(req.body?.username || '').trim();
      const whatsapp = normalizePhone(String(req.body?.whatsapp || '081200000000'));
      const role = normalizeRole(String(req.body?.role || ''));
      const password = String(req.body?.password || '');
      const passwordConfirmation = String(req.body?.passwordConfirmation || '');

      if (!nama || !username || !role) {
        res.status(422).json({ error: 'Nama, username, dan role wajib diisi.' });
        return;
      }
      if (!password || password.length < 4 || password !== passwordConfirmation) {
        res.status(422).json({
          error: 'Password minimal 4 karakter dan harus sama dengan konfirmasi password.',
        });
        return;
      }

      const db = loadDb();
      if (db.users.some((u) => u.username.toLowerCase() === username.toLowerCase())) {
        res.status(422).json({ error: 'Username sudah digunakan.' });
        return;
      }

      const user: UserRecord = {
        id: db.nextIds.users++,
        nama,
        username,
        whatsapp,
        role,
        passwordHash: hashPassword(password),
        createdAt: new Date().toISOString(),
      };
      db.users.unshift(user);
      saveDb(db);
      res.status(201).json({ user: sanitizeUser(user) });
    }
  );

  app.put(
    '/api/super-admin/users/:id',
    requireRole('super_admin'),
    (req: Request, res: Response) => {
      const id = Number(req.params.id);
      const db = loadDb();
      const user = db.users.find((u) => u.id === id);
      if (!user) {
        res.status(404).json({ error: 'Pengguna tidak ditemukan.' });
        return;
      }

      const nama = String(req.body?.nama || '').trim();
      const username = String(req.body?.username || '').trim();
      const whatsapp = normalizePhone(String(req.body?.whatsapp || user.whatsapp));
      const role = normalizeRole(String(req.body?.role || ''));
      const password = String(req.body?.password || '');
      const passwordConfirmation = String(req.body?.passwordConfirmation || '');

      if (!nama || !username || !role) {
        res.status(422).json({ error: 'Nama, username, dan role wajib diisi.' });
        return;
      }
      if (
        db.users.some(
          (u) => u.id !== id && u.username.toLowerCase() === username.toLowerCase()
        )
      ) {
        res.status(422).json({ error: 'Username sudah digunakan pengguna lain.' });
        return;
      }
      if (password && password !== passwordConfirmation) {
        res.status(422).json({ error: 'Konfirmasi password tidak cocok.' });
        return;
      }

      user.nama = nama;
      user.username = username;
      user.whatsapp = whatsapp;
      user.role = role;
      if (password) {
        user.passwordHash = hashPassword(password);
      }

      saveDb(db);
      res.json({ user: sanitizeUser(user) });
    }
  );

  app.delete(
    '/api/super-admin/users/:id',
    requireRole('super_admin'),
    (req: AuthedRequest, res: Response) => {
      const id = Number(req.params.id);
      if (req.authUser?.id === id) {
        res.status(422).json({ error: 'Tidak dapat menghapus akun yang sedang aktif.' });
        return;
      }
      const db = loadDb();
      db.users = db.users.filter((u) => u.id !== id);
      saveDb(db);
      res.json({ ok: true });
    }
  );

  // Informasi CRUD
  app.get(
    '/api/super-admin/informasi',
    requireRole('super_admin'),
    (_req: Request, res: Response) => {
      const db = loadDb();
      res.json({ informasi: db.informasi });
    }
  );

  app.get(
    '/api/super-admin/informasi/:id',
    requireRole('super_admin'),
    (req: Request, res: Response) => {
      const db = loadDb();
      const item = db.informasi.find((i) => i.id === Number(req.params.id));
      if (!item) {
        res.status(404).json({ error: 'Informasi tidak ditemukan.' });
        return;
      }
      res.json({ item });
    }
  );

  app.post(
    '/api/super-admin/informasi',
    requireRole('super_admin'),
    (req: Request, res: Response) => {
      const periode = String(req.body?.periode || '').trim();
      const jenis = String(req.body?.jenis || '').trim();
      const isiHtml = String(req.body?.isiHtml || '').trim();
      const rawTitle = String(req.body?.judul || '').trim();

      const strippedFirstLine = isiHtml
        .replace(/<[^>]+>/g, ' ')
        .replace(/\s+/g, ' ')
        .trim()
        .slice(0, 64);
      const judul = rawTitle || strippedFirstLine || jenis;

      if (!periode || !jenis || !isiHtml) {
        res.status(422).json({ error: 'Periode, jenis, dan isi informasi wajib diisi.' });
        return;
      }

      const db = loadDb();
      const item: InformasiRecord = {
        id: db.nextIds.informasi++,
        judul,
        periode,
        jenis,
        isiHtml,
        updatedAt: new Date().toISOString(),
      };
      db.informasi.unshift(item);
      saveDb(db);
      res.status(201).json({ item });
    }
  );

  app.put(
    '/api/super-admin/informasi/:id',
    requireRole('super_admin'),
    (req: Request, res: Response) => {
      const id = Number(req.params.id);
      const db = loadDb();
      const item = db.informasi.find((i) => i.id === id);
      if (!item) {
        res.status(404).json({ error: 'Informasi tidak ditemukan.' });
        return;
      }

      const periode = String(req.body?.periode || '').trim();
      const jenis = String(req.body?.jenis || '').trim();
      const isiHtml = String(req.body?.isiHtml || '').trim();
      const rawTitle = String(req.body?.judul || '').trim();

      if (!periode || !jenis || !isiHtml) {
        res.status(422).json({ error: 'Periode, jenis, dan isi informasi wajib diisi.' });
        return;
      }

      item.periode = periode;
      item.jenis = jenis;
      item.isiHtml = isiHtml;
      if (rawTitle) item.judul = rawTitle;
      item.updatedAt = new Date().toISOString();

      saveDb(db);
      res.json({ item });
    }
  );

  app.delete(
    '/api/super-admin/informasi/:id',
    requireRole('super_admin'),
    (req: Request, res: Response) => {
      const id = Number(req.params.id);
      const db = loadDb();
      db.informasi = db.informasi.filter((i) => i.id !== id);
      saveDb(db);
      res.json({ ok: true });
    }
  );

  // Biaya CRUD
  app.get(
    '/api/super-admin/biaya',
    requireRole('super_admin'),
    (_req: Request, res: Response) => {
      const db = loadDb();
      res.json({ biaya: db.biaya });
    }
  );

  app.get(
    '/api/super-admin/biaya/:id',
    requireRole('super_admin'),
    (req: Request, res: Response) => {
      const db = loadDb();
      const item = db.biaya.find((b) => b.id === Number(req.params.id));
      if (!item) {
        res.status(404).json({ error: 'Biaya tidak ditemukan.' });
        return;
      }
      res.json({ item });
    }
  );

  app.post(
    '/api/super-admin/biaya',
    requireRole('super_admin'),
    (req: Request, res: Response) => {
      const periode = String(req.body?.periode || '').trim();
      const untuk = String(req.body?.untuk || '').trim();
      const nominal = parseRupiah(req.body?.nominal || 0);

      if (!periode || !untuk || nominal <= 0) {
        res.status(422).json({ error: 'Periode, kategori biaya, dan nominal valid wajib diisi.' });
        return;
      }

      const db = loadDb();
      const item: BiayaRecord = {
        id: db.nextIds.biaya++,
        periode,
        untuk,
        nominal,
        updatedAt: new Date().toISOString(),
      };
      db.biaya.unshift(item);
      saveDb(db);
      res.status(201).json({ item });
    }
  );

  app.put(
    '/api/super-admin/biaya/:id',
    requireRole('super_admin'),
    (req: Request, res: Response) => {
      const id = Number(req.params.id);
      const db = loadDb();
      const item = db.biaya.find((b) => b.id === id);
      if (!item) {
        res.status(404).json({ error: 'Biaya tidak ditemukan.' });
        return;
      }

      const periode = String(req.body?.periode || '').trim();
      const untuk = String(req.body?.untuk || '').trim();
      const nominal = parseRupiah(req.body?.nominal || 0);

      if (!periode || !untuk || nominal <= 0) {
        res.status(422).json({ error: 'Periode, kategori biaya, dan nominal valid wajib diisi.' });
        return;
      }

      item.periode = periode;
      item.untuk = untuk;
      item.nominal = nominal;
      item.updatedAt = new Date().toISOString();
      saveDb(db);
      res.json({ item });
    }
  );

  app.delete(
    '/api/super-admin/biaya/:id',
    requireRole('super_admin'),
    (req: Request, res: Response) => {
      const id = Number(req.params.id);
      const db = loadDb();
      db.biaya = db.biaya.filter((b) => b.id !== id);
      saveDb(db);
      res.json({ ok: true });
    }
  );

  // =========================================================================
  // Admin Pembayaran APIs
  // =========================================================================
  app.get(
    '/api/admin-pembayaran/transaksi',
    requireRole('admin_pembayaran'),
    (_req: Request, res: Response) => {
      const db = loadDb();
      const biayaReguler = getActiveRegulerFee(db);
      res.json({
        biayaReguler,
        transaksi: db.pendaftaranUlang.map((row) => {
          const payments = db.riwayatPembayaran.filter(
            (r) => r.pendaftaranUlangId === row.id
          );
          const summary = calculatePaymentSummary(biayaReguler, payments);
          return {
            ...row,
            totalTagihan: summary.totalTagihan,
            totalDibayar: summary.totalDibayar,
            tunggakan: summary.tunggakan,
          };
        }),
      });
    }
  );

  app.get(
    '/api/admin-pembayaran/transaksi/:id',
    requireRole('admin_pembayaran'),
    (req: Request, res: Response) => {
      const id = Number(req.params.id);
      const db = loadDb();
      const item = db.pendaftaranUlang.find((r) => r.id === id);
      if (!item) {
        res.status(404).json({ error: 'Transaksi tidak ditemukan.' });
        return;
      }
      const biayaReguler = getActiveRegulerFee(db);
      const riwayat = db.riwayatPembayaran.filter((r) => r.pendaftaranUlangId === id);
      const summary = calculatePaymentSummary(biayaReguler, riwayat);
      res.json({ item, riwayat, summary, biayaReguler });
    }
  );

  app.post(
    '/api/admin-pembayaran/transaksi',
    requireRole('admin_pembayaran'),
    (req: Request, res: Response) => {
      const namaWali = String(req.body?.namaWali || '').trim();
      const noWhatsapp = normalizePhone(String(req.body?.noWhatsapp || ''));
      const namaSantri = String(req.body?.namaSantri || '').trim();
      const tanggalLahir = String(req.body?.tanggalLahir || '').trim();
      const unitPendidikan = String(req.body?.unitPendidikan || 'SMP').trim();

      if (!namaWali || !noWhatsapp || !namaSantri) {
        res.status(422).json({ error: 'Nama wali, WhatsApp, dan nama santri wajib diisi.' });
        return;
      }

      const db = loadDb();
      const now = new Date().toISOString();
      const newId = db.nextIds.pendaftaranUlang++;
      const nominalBayar = parseRupiah(req.body?.nominalPembayaran || 0);
      const biayaReguler = getActiveRegulerFee(db);

      const newItem: PendaftaranUlangRecord = {
        id: newId,
        pendaftarId: null,
        namaWali,
        noWhatsapp,
        namaSantri,
        tanggalLahir,
        unitPendidikan,
        periode: '2025/2026',
        ktpUrl: '/assets/images/santri-hall.jpg',
        ktpName: 'ktp-wali.jpg',
        kkUrl: '/assets/images/santri-hall.jpg',
        kkName: 'kk-wali.jpg',
        pasFotoUrl: '/assets/images/santri-hall.jpg',
        pasFotoName: 'pas-foto.jpg',
        aktaUrl: '/assets/images/santri-hall.jpg',
        aktaName: 'akta.jpg',
        ijazahUrl: '/assets/images/santri-hall.jpg',
        ijazahName: 'ijazah.jpg',
        buktiPembayaranUrl: '/assets/images/santri-hall.jpg',
        buktiPembayaranName: 'bukti-bayar.jpg',
        statusPembayaran: 'Baru submit',
        statusKonfirmasi: 'Menunggu konfirmasi',
        createdAt: now,
      };

      if (nominalBayar > 0) {
        const summary = calculatePaymentSummary(biayaReguler, [{ nominal: nominalBayar }]);
        newItem.statusPembayaran = summary.statusKonfirmasi;
        newItem.statusKonfirmasi =
          summary.statusKonfirmasi === 'Terkonfirmasi'
            ? 'Dikonfirmasi'
            : 'Menunggu konfirmasi';

        db.riwayatPembayaran.unshift({
          id: db.nextIds.riwayatPembayaran++,
          pendaftaranUlangId: newId,
          nominal: nominalBayar,
          tunggakan: summary.tunggakan,
          tanggalPembayaran: formatIndonesianDate(),
          statusKonfirmasi: summary.statusKonfirmasi,
          buktiUrl: newItem.buktiPembayaranUrl,
          buktiName: newItem.buktiPembayaranName,
          createdAt: now,
        });
      }

      db.pendaftaranUlang.unshift(newItem);
      saveDb(db);
      res.status(201).json({ item: newItem });
    }
  );

  app.put(
    '/api/admin-pembayaran/transaksi/:id',
    requireRole('admin_pembayaran'),
    (req: Request, res: Response) => {
      const id = Number(req.params.id);
      const db = loadDb();
      const item = db.pendaftaranUlang.find((r) => r.id === id);
      if (!item) {
        res.status(404).json({ error: 'Transaksi tidak ditemukan.' });
        return;
      }

      item.namaWali = String(req.body?.namaWali || item.namaWali).trim();
      item.noWhatsapp = normalizePhone(String(req.body?.noWhatsapp || item.noWhatsapp));
      item.namaSantri = String(req.body?.namaSantri || item.namaSantri).trim();
      item.tanggalLahir = String(req.body?.tanggalLahir || item.tanggalLahir).trim();
      item.unitPendidikan = String(req.body?.unitPendidikan || item.unitPendidikan).trim();

      const nominalBayar = parseRupiah(req.body?.nominalPembayaran || 0);
      const requestedStatus = String(req.body?.statusPembayaran || item.statusPembayaran) as
        | 'Baru submit'
        | 'Menunggak'
        | 'Terkonfirmasi';
      const biayaReguler = getActiveRegulerFee(db);

      if (nominalBayar > 0) {
        const existingPayments = db.riwayatPembayaran.filter(
          (r) => r.pendaftaranUlangId === id
        );
        const summary = calculatePaymentSummary(biayaReguler, [
          ...existingPayments,
          { nominal: nominalBayar },
        ]);
        const entryStatus =
          requestedStatus === 'Terkonfirmasi' && summary.tunggakan === 0
            ? 'Terkonfirmasi'
            : summary.statusKonfirmasi;

        db.riwayatPembayaran.unshift({
          id: db.nextIds.riwayatPembayaran++,
          pendaftaranUlangId: id,
          nominal: nominalBayar,
          tunggakan: summary.tunggakan,
          tanggalPembayaran: formatIndonesianDate(),
          statusKonfirmasi: entryStatus,
          buktiUrl: item.buktiPembayaranUrl,
          buktiName: item.buktiPembayaranName,
          createdAt: new Date().toISOString(),
        });

        item.statusPembayaran = entryStatus;
      } else {
        item.statusPembayaran = requestedStatus;
      }

      item.statusKonfirmasi =
        item.statusPembayaran === 'Terkonfirmasi'
          ? 'Dikonfirmasi'
          : 'Menunggu konfirmasi';

      saveDb(db);
      res.json({ item });
    }
  );

  app.delete(
    '/api/admin-pembayaran/transaksi/:id',
    requireRole('admin_pembayaran'),
    (req: Request, res: Response) => {
      const id = Number(req.params.id);
      const db = loadDb();
      db.pendaftaranUlang = db.pendaftaranUlang.filter((r) => r.id !== id);
      db.riwayatPembayaran = db.riwayatPembayaran.filter(
        (r) => r.pendaftaranUlangId !== id
      );
      saveDb(db);
      res.json({ ok: true });
    }
  );

  app.get(
    '/api/admin-pembayaran/riwayat',
    requireRole('admin_pembayaran'),
    (req: Request, res: Response) => {
      const db = loadDb();
      const targetId = req.query.pendaftaranUlangId
        ? Number(req.query.pendaftaranUlangId)
        : null;
      const pendaftar = targetId
        ? db.pendaftaranUlang.find((r) => r.id === targetId) || null
        : null;
      const records = targetId
        ? db.riwayatPembayaran.filter((r) => r.pendaftaranUlangId === targetId)
        : db.riwayatPembayaran;

      res.json({
        pendaftar,
        riwayat: records.map((r) => {
          const owner = db.pendaftaranUlang.find((u) => u.id === r.pendaftaranUlangId);
          return {
            ...r,
            namaSantri: owner?.namaSantri || `Pendaftar #${r.pendaftaranUlangId}`,
          };
        }),
      });
    }
  );

  app.delete(
    '/api/admin-pembayaran/riwayat/:id',
    requireRole('admin_pembayaran'),
    (req: Request, res: Response) => {
      const id = Number(req.params.id);
      const db = loadDb();
      const target = db.riwayatPembayaran.find((r) => r.id === id);
      if (target) {
        db.riwayatPembayaran = db.riwayatPembayaran.filter((r) => r.id !== id);
        const owner = db.pendaftaranUlang.find(
          (u) => u.id === target.pendaftaranUlangId
        );
        if (owner) {
          const remaining = db.riwayatPembayaran.filter(
            (r) => r.pendaftaranUlangId === owner.id
          );
          const summary = calculatePaymentSummary(getActiveRegulerFee(db), remaining);
          owner.statusPembayaran = summary.statusKonfirmasi;
          owner.statusKonfirmasi =
            summary.statusKonfirmasi === 'Terkonfirmasi'
              ? 'Dikonfirmasi'
              : 'Menunggu konfirmasi';
        }
        saveDb(db);
      }
      res.json({ ok: true });
    }
  );

  // =========================================================================
  // Admin Pendaftaran APIs
  // =========================================================================
  app.get(
    '/api/admin-pendaftaran/dashboard',
    requireRole('admin_pendaftaran'),
    (_req: Request, res: Response) => {
      const db = loadDb();
      res.json({
        stats: {
          pendaftaranAwal: db.pendaftarAwal.length,
          pendaftaranUlang: db.pendaftaranUlang.length,
          pelaksanaanTes: db.tesSeleksi.length,
        },
      });
    }
  );

  app.get(
    '/api/admin-pendaftaran/pendaftaran-awal',
    requireRole('admin_pendaftaran'),
    (_req: Request, res: Response) => {
      const db = loadDb();
      res.json({ items: db.pendaftarAwal });
    }
  );

  app.get(
    '/api/admin-pendaftaran/pendaftaran-awal/:id',
    requireRole('admin_pendaftaran'),
    (req: Request, res: Response) => {
      const db = loadDb();
      const item = db.pendaftarAwal.find((p) => p.id === Number(req.params.id));
      if (!item) {
        res.status(404).json({ error: 'Data pendaftar tidak ditemukan.' });
        return;
      }
      res.json({ item });
    }
  );

  app.post(
    '/api/admin-pendaftaran/pendaftaran-awal',
    requireRole('admin_pendaftaran'),
    (req: Request, res: Response) => {
      const namaWali = String(req.body?.namaWali || '').trim();
      const noWhatsapp = normalizePhone(String(req.body?.noWhatsapp || ''));
      const namaSantri = String(req.body?.namaSantri || '').trim();
      const tanggalLahir = String(req.body?.tanggalLahir || '').trim();
      const unitPendidikan = String(req.body?.unitPendidikan || '').trim();
      const pasFotoUrl = String(req.body?.pasFotoUrl || '/assets/images/santri-hall.jpg');
      const pasFotoName = String(req.body?.pasFotoName || 'pas-foto.jpg');

      if (!namaWali || !noWhatsapp || !namaSantri || !unitPendidikan) {
        res.status(422).json({ error: 'Nama wali, WhatsApp, nama santri, dan unit wajib diisi.' });
        return;
      }

      const db = loadDb();
      const now = new Date().toISOString();
      const newId = db.nextIds.pendaftarAwal++;
      const item: PendaftaranAwalRecord = {
        id: newId,
        namaWali,
        noWhatsapp,
        namaSantri,
        tanggalLahir,
        unitPendidikan,
        periode: '2025/2026',
        pasFotoUrl,
        pasFotoName,
        createdAt: now,
      };
      db.pendaftarAwal.unshift(item);
      db.tesSeleksi.unshift({
        id: db.nextIds.tesSeleksi++,
        pendaftarId: newId,
        membaca: null,
        menulis: null,
        hafalan: null,
        pengetahuan: null,
        status: 'Belum dinilai',
        updatedAt: now,
      });
      saveDb(db);
      res.status(201).json({ item });
    }
  );

  app.put(
    '/api/admin-pendaftaran/pendaftaran-awal/:id',
    requireRole('admin_pendaftaran'),
    (req: Request, res: Response) => {
      const id = Number(req.params.id);
      const db = loadDb();
      const item = db.pendaftarAwal.find((p) => p.id === id);
      if (!item) {
        res.status(404).json({ error: 'Data pendaftar tidak ditemukan.' });
        return;
      }
      item.namaWali = String(req.body?.namaWali || item.namaWali).trim();
      item.noWhatsapp = normalizePhone(String(req.body?.noWhatsapp || item.noWhatsapp));
      item.namaSantri = String(req.body?.namaSantri || item.namaSantri).trim();
      item.tanggalLahir = String(req.body?.tanggalLahir || item.tanggalLahir).trim();
      item.unitPendidikan = String(req.body?.unitPendidikan || item.unitPendidikan).trim();
      if (req.body?.pasFotoUrl) {
        item.pasFotoUrl = String(req.body.pasFotoUrl);
        item.pasFotoName = String(req.body.pasFotoName || item.pasFotoName);
      }
      saveDb(db);
      res.json({ item });
    }
  );

  app.delete(
    '/api/admin-pendaftaran/pendaftaran-awal/:id',
    requireRole('admin_pendaftaran'),
    (req: Request, res: Response) => {
      const id = Number(req.params.id);
      const db = loadDb();
      db.pendaftarAwal = db.pendaftarAwal.filter((p) => p.id !== id);
      db.tesSeleksi = db.tesSeleksi.filter((t) => t.pendaftarId !== id);
      saveDb(db);
      res.json({ ok: true });
    }
  );

  app.get(
    '/api/admin-pendaftaran/tes-seleksi',
    requireRole('admin_pendaftaran'),
    (_req: Request, res: Response) => {
      const db = loadDb();
      const items = db.tesSeleksi.map((t) => {
        const pendaftar = db.pendaftarAwal.find((p) => p.id === t.pendaftarId);
        return {
          ...t,
          namaSantri: pendaftar?.namaSantri || `Peserta #${t.pendaftarId}`,
          namaWali: pendaftar?.namaWali || '-',
          unitPendidikan: pendaftar?.unitPendidikan || '-',
          periode: pendaftar?.periode || '2025/2026',
        };
      });
      res.json({ items });
    }
  );

  app.get(
    '/api/admin-pendaftaran/tes-seleksi/:id',
    requireRole('admin_pendaftaran'),
    (req: Request, res: Response) => {
      const id = Number(req.params.id);
      const db = loadDb();
      const tes = db.tesSeleksi.find((t) => t.id === id || t.pendaftarId === id);
      if (!tes) {
        res.status(404).json({ error: 'Data tes seleksi tidak ditemukan.' });
        return;
      }
      const pendaftar = db.pendaftarAwal.find((p) => p.id === tes.pendaftarId);
      res.json({
        item: {
          ...tes,
          namaSantri: pendaftar?.namaSantri || `Peserta #${tes.pendaftarId}`,
          periode: pendaftar?.periode || '2025/2026',
          unitPendidikan: pendaftar?.unitPendidikan || 'SMP',
        },
      });
    }
  );

  app.put(
    '/api/admin-pendaftaran/tes-seleksi/:id',
    requireRole('admin_pendaftaran'),
    (req: Request, res: Response) => {
      const id = Number(req.params.id);
      const db = loadDb();
      const tes = db.tesSeleksi.find((t) => t.id === id);
      if (!tes) {
        res.status(404).json({ error: 'Data tes seleksi tidak ditemukan.' });
        return;
      }

      const evaluation = evaluateTestResult({
        membaca: req.body?.membaca ?? null,
        menulis: req.body?.menulis ?? null,
        hafalan: req.body?.hafalan ?? null,
        pengetahuan: req.body?.pengetahuan ?? null,
      });

      tes.membaca =
        req.body?.membaca === null || req.body?.membaca === ''
          ? null
          : Number(req.body.membaca);
      tes.menulis =
        req.body?.menulis === null || req.body?.menulis === ''
          ? null
          : Number(req.body.menulis);
      tes.hafalan =
        req.body?.hafalan === null || req.body?.hafalan === ''
          ? null
          : Number(req.body.hafalan);
      tes.pengetahuan =
        req.body?.pengetahuan === null || req.body?.pengetahuan === ''
          ? null
          : Number(req.body.pengetahuan);
      tes.status = evaluation.status;
      tes.updatedAt = new Date().toISOString();

      saveDb(db);
      res.json({ item: tes, evaluation });
    }
  );

  app.get(
    '/api/admin-pendaftaran/pendaftaran-ulang',
    requireRole('admin_pendaftaran'),
    (_req: Request, res: Response) => {
      const db = loadDb();
      res.json({ items: db.pendaftaranUlang });
    }
  );

  app.get(
    '/api/admin-pendaftaran/pendaftaran-ulang/:id',
    requireRole('admin_pendaftaran'),
    (req: Request, res: Response) => {
      const db = loadDb();
      const item = db.pendaftaranUlang.find((r) => r.id === Number(req.params.id));
      if (!item) {
        res.status(404).json({ error: 'Data pendaftaran ulang tidak ditemukan.' });
        return;
      }
      res.json({ item });
    }
  );

  app.post(
    '/api/admin-pendaftaran/pendaftaran-ulang',
    requireRole('admin_pendaftaran'),
    (req: Request, res: Response) => {
      const namaWali = String(req.body?.namaWali || '').trim();
      const noWhatsapp = normalizePhone(String(req.body?.noWhatsapp || ''));
      const namaSantri = String(req.body?.namaSantri || '').trim();
      const tanggalLahir = String(req.body?.tanggalLahir || '').trim();
      const unitPendidikan = String(req.body?.unitPendidikan || 'SMP').trim();

      if (!namaWali || !noWhatsapp || !namaSantri) {
        res.status(422).json({ error: 'Nama wali, WhatsApp, dan nama santri wajib diisi.' });
        return;
      }

      const db = loadDb();
      const item: PendaftaranUlangRecord = {
        id: db.nextIds.pendaftaranUlang++,
        pendaftarId: null,
        namaWali,
        noWhatsapp,
        namaSantri,
        tanggalLahir,
        unitPendidikan,
        periode: '2025/2026',
        ktpUrl: String(req.body?.ktpUrl || '/assets/images/santri-hall.jpg'),
        ktpName: String(req.body?.ktpName || 'ktp-wali.jpg'),
        kkUrl: String(req.body?.kkUrl || '/assets/images/santri-hall.jpg'),
        kkName: String(req.body?.kkName || 'kk-wali.jpg'),
        pasFotoUrl: String(req.body?.pasFotoUrl || '/assets/images/santri-hall.jpg'),
        pasFotoName: String(req.body?.pasFotoName || 'pas-foto.jpg'),
        aktaUrl: String(req.body?.aktaUrl || '/assets/images/santri-hall.jpg'),
        aktaName: String(req.body?.aktaName || 'akta.jpg'),
        ijazahUrl: String(req.body?.ijazahUrl || '/assets/images/santri-hall.jpg'),
        ijazahName: String(req.body?.ijazahName || 'ijazah.jpg'),
        buktiPembayaranUrl: '/assets/images/santri-hall.jpg',
        buktiPembayaranName: 'bukti-bayar.jpg',
        statusPembayaran: 'Baru submit',
        statusKonfirmasi: 'Menunggu konfirmasi',
        createdAt: new Date().toISOString(),
      };
      db.pendaftaranUlang.unshift(item);
      saveDb(db);
      res.status(201).json({ item });
    }
  );

  app.put(
    '/api/admin-pendaftaran/pendaftaran-ulang/:id',
    requireRole('admin_pendaftaran'),
    (req: Request, res: Response) => {
      const id = Number(req.params.id);
      const db = loadDb();
      const item = db.pendaftaranUlang.find((r) => r.id === id);
      if (!item) {
        res.status(404).json({ error: 'Data pendaftaran ulang tidak ditemukan.' });
        return;
      }
      item.namaWali = String(req.body?.namaWali || item.namaWali).trim();
      item.noWhatsapp = normalizePhone(String(req.body?.noWhatsapp || item.noWhatsapp));
      item.namaSantri = String(req.body?.namaSantri || item.namaSantri).trim();
      item.tanggalLahir = String(req.body?.tanggalLahir || item.tanggalLahir).trim();
      item.unitPendidikan = String(req.body?.unitPendidikan || item.unitPendidikan).trim();
      for (const field of [
        ['ktpUrl', 'ktpName'],
        ['kkUrl', 'kkName'],
        ['pasFotoUrl', 'pasFotoName'],
        ['aktaUrl', 'aktaName'],
        ['ijazahUrl', 'ijazahName'],
      ] as const) {
        const [uKey, nKey] = field;
        if (req.body?.[uKey]) {
          item[uKey] = String(req.body[uKey]);
          item[nKey] = String(req.body[nKey] || item[nKey]);
        }
      }
      saveDb(db);
      res.json({ item });
    }
  );

  app.delete(
    '/api/admin-pendaftaran/pendaftaran-ulang/:id',
    requireRole('admin_pendaftaran'),
    (req: Request, res: Response) => {
      const id = Number(req.params.id);
      const db = loadDb();
      db.pendaftaranUlang = db.pendaftaranUlang.filter((r) => r.id !== id);
      db.riwayatPembayaran = db.riwayatPembayaran.filter(
        (r) => r.pendaftaranUlangId !== id
      );
      saveDb(db);
      res.json({ ok: true });
    }
  );

  // =========================================================================
  // Protected HTML Page Route Guard
  // =========================================================================
  app.use((req: AuthedRequest, res: Response, next: NextFunction) => {
    if (req.method !== 'GET') {
      next();
      return;
    }
    const cleanPath = req.path;
    if (!cleanPath.endsWith('.html')) {
      next();
      return;
    }
    if (!canAccessPagePath(req.authUser?.role, cleanPath)) {
      if (!req.authUser) {
        res.redirect('/2.1-login-admin.html');
        return;
      }
      res.redirect(getDashboardPathForRole(req.authUser.role));
      return;
    }
    next();
  });

  // =========================================================================
  // Vite Middleware (Dev) or Static Dist (Prod)
  // =========================================================================
  const isProd = process.env.NODE_ENV === 'production' && fs.existsSync(path.join(__dirname, 'dist'));
  if (!isProd) {
    const vite = await createViteServer({
      server: { middlewareMode: true },
      appType: 'mpa',
    });
    app.use(vite.middlewares);
  } else {
    const distDir = path.join(__dirname, 'dist');
    app.use(express.static(distDir));
    app.get('/', (_req, res) => {
      res.sendFile(path.join(distDir, '1.1-landing-page-pesantren-tebuireng-3.html'));
    });
  }

  app.listen(PORT, '0.0.0.0', () => {
    console.log(`PSB Pesantren Tebuireng 3 server running at http://localhost:${PORT}`);
  });
}

startServer().catch((err) => {
  console.error('Failed to start server:', err);
  process.exit(1);
});
