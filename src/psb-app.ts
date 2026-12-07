import '../resources/css/app.css';
import Alpine from 'alpinejs';
import * as FilePond from 'filepond';
import FilePondPluginFileValidateType from 'filepond-plugin-file-validate-type';
import FilePondPluginImagePreview from 'filepond-plugin-image-preview';
import {
  calculatePaymentSummary,
  evaluateTestResult,
  filterItems,
  formatCountdown,
  formatRoleLabel,
  formatRupiah,
  parseRupiah,
} from './lib/psbRules';

declare global {
  interface Window {
    Alpine: typeof Alpine;
    FilePond?: any;
    __filepondPluginsRegistered?: boolean;
    initTebuirengFilePond?: (
      inputEl: HTMLInputElement,
      labelText?: string,
      onUploaded?: (res: { url: string; filename: string }) => void
    ) => any;
    __psbLogoutBound?: boolean;
  }
}

const param = (key: string) => new URLSearchParams(window.location.search).get(key);

async function api<T = any>(url: string, options: RequestInit = {}): Promise<T> {
  const res = await fetch(url, {
    credentials: 'same-origin',
    headers: { 'Content-Type': 'application/json', ...(options.headers || {}) },
    ...options,
  });
  if (res.status === 401) {
    if (!window.location.pathname.endsWith('2.1-login-admin.html')) {
      window.location.href = '/2.1-login-admin.html';
    }
    throw new Error('Silakan login terlebih dahulu.');
  }
  const data = await res.json().catch(() => ({}));
  if (!res.ok) throw new Error(data.error || 'Terjadi kesalahan saat memproses permintaan.');
  return data as T;
}

function initFilePondBridge() {
  if (!window.__filepondPluginsRegistered) {
    FilePond.registerPlugin(FilePondPluginFileValidateType, FilePondPluginImagePreview);
    window.__filepondPluginsRegistered = true;
  }
  window.FilePond = FilePond;
  window.initTebuirengFilePond = (inputEl, labelText, onUploaded) => {
    if (!inputEl) return null;
    const existing = FilePond.find(inputEl);
    if (existing) return existing;

    const pond = FilePond.create(inputEl, {
      acceptedFileTypes: ['image/png', 'image/jpeg', 'image/jpg', 'image/webp'],
      fileValidateTypeLabelExpectedTypes: 'Hanya gambar (JPG, PNG, WEBP)',
      labelFileTypeNotAllowed: 'Format berkas harus berupa gambar',
      labelIdle:
        '<div class="flex flex-col items-center justify-center gap-2 pointer-events-none">' +
        '<svg class="w-8 h-8 text-[#143D23]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">' +
        '<rect x="3" y="4" width="18" height="16" rx="2.5"></rect>' +
        '<circle cx="8.5" cy="9.5" r="1.5"></circle>' +
        '<path stroke-linecap="round" stroke-linejoin="round" d="M21 16l-5.2-5.2a1.2 1.2 0 00-1.7 0L8 17l-2.2-2.2a1.2 1.2 0 00-1.7 0L3 16"></path>' +
        '</svg>' +
        `<span class="text-[11px] font-medium text-[#263029] leading-tight">${labelText || 'Pilih berkas'}</span>` +
        '</div>',
      allowMultiple: false,
      allowImagePreview: true,
      imagePreviewHeight: 168,
      stylePanelLayout: 'compact circle',
      styleLoadIndicatorPosition: 'center bottom',
      styleButtonRemoveItemPosition: 'center bottom',
      credits: false,
    });

    pond.on('addfile', (error: any, item: any) => {
      if (error || !item?.file?.type?.startsWith('image/')) return;
      const reader = new FileReader();
      reader.onload = async () => {
        try {
          const uploaded = await api<{ url: string; filename: string }>('/api/uploads', {
            method: 'POST',
            body: JSON.stringify({
              filename: item.file.name,
              mimeType: item.file.type,
              dataUrl: String(reader.result || ''),
            }),
          });
          onUploaded?.(uploaded);
          ui().notify(`Gambar "${uploaded.filename}" berhasil diunggah.`);
        } catch (err: any) {
          ui().notify(err?.message || 'Gagal mengunggah gambar.', 'error');
        }
      };
      reader.readAsDataURL(item.file);
    });
    return pond;
  };
}

// Minimal Alpine UI Store for toast notifications & delete confirmation modal
function initUiStore() {
  Alpine.store('ui', {
    toastShow: false,
    toastMessage: '',
    toastType: 'success' as 'success' | 'error',
    _timer: 0 as any,
    confirmOpen: false,
    confirmTitle: 'Konfirmasi Hapus',
    confirmMessage: 'Yakin ingin menghapus data ini?',
    _action: null as null | (() => Promise<void> | void),
    notify(msg: string, type: 'success' | 'error' = 'success') {
      this.toastMessage = msg;
      this.toastType = type;
      this.toastShow = true;
      clearTimeout(this._timer);
      this._timer = setTimeout(() => (this.toastShow = false), 3600);
    },
    confirm(title: string, msg: string, action: () => Promise<void> | void) {
      this.confirmTitle = title;
      this.confirmMessage = msg;
      this._action = action;
      this.confirmOpen = true;
    },
    async runConfirm() {
      const fn = this._action;
      this.confirmOpen = false;
      this._action = null;
      if (fn) await fn();
    },
    cancelConfirm() {
      this.confirmOpen = false;
      this._action = null;
    },
  });

  if (typeof document !== 'undefined' && document.body && !document.getElementById('psb-ui-shell')) {
    const shell = document.createElement('div');
    shell.id = 'psb-ui-shell';
    shell.setAttribute('x-data', '');
    shell.innerHTML = `
      <div x-show="$store.ui.toastShow" x-cloak class="fixed bottom-5 right-5 z-[90] max-w-sm">
        <div role="status" :class="$store.ui.toastType === 'error' ? 'bg-red-800 border-red-400' : 'bg-forest border-gold'"
             class="px-4 py-3 rounded-lg border text-white shadow-lg text-xs font-medium flex items-center gap-3">
          <span x-text="$store.ui.toastMessage"></span>
          <button type="button" @click="$store.ui.toastShow = false" class="text-white/80 hover:text-white font-bold ml-2">&times;</button>
        </div>
      </div>
      <div x-show="$store.ui.confirmOpen" x-cloak class="fixed inset-0 z-[95] flex items-center justify-center p-4 bg-black/50">
        <div class="bg-cream border border-gold-border rounded-xl max-w-sm w-full p-6 shadow-xl space-y-4">
          <h3 class="text-base font-bold text-forest" x-text="$store.ui.confirmTitle"></h3>
          <p class="text-xs text-ink/85 leading-relaxed" x-text="$store.ui.confirmMessage"></p>
          <div class="flex items-center justify-end gap-2.5 pt-2">
            <button type="button" @click="$store.ui.cancelConfirm()" class="px-4 py-2 rounded-md border border-gold-border bg-sand text-ink text-xs font-semibold hover:brightness-95">Batal</button>
            <button type="button" @click="$store.ui.runConfirm()" class="px-4 py-2 rounded-md bg-red-700 text-white text-xs font-semibold hover:bg-red-800">Ya, Hapus</button>
          </div>
        </div>
      </div>`;
    document.body.appendChild(shell);
  }
}

const ui = () => Alpine.store('ui') as any;

function bindAdminLogout() {
  if (window.__psbLogoutBound) return;
  window.__psbLogoutBound = true;
  document.addEventListener('click', async (e) => {
    if (!(e.target as HTMLElement)?.closest('a[aria-label="Keluar"]')) return;
    e.preventDefault();
    await fetch('/api/auth/logout', { method: 'POST', credentials: 'same-origin' }).catch(() => {});
    window.location.href = '/2.1-login-admin.html';
  });
}

// Reusable tiny factories for index & detail pages
function listPage(cfg: {
  endpoint: string;
  listKey: string;
  searchKeys: string[];
  filterKey?: string;
  filterProp?: 'roleFilter' | 'jenisFilter' | 'periodeFilter' | 'statusFilter' | 'unitFilter';
  deleteBase?: string;
  deleteTitle?: string;
  labelKey?: string;
  extra?: Record<string, any>;
}) {
  return () => ({
    mobileSidebarOpen: false,
    items: [] as any[],
    users: [] as any[],
    search: '',
    roleFilter: '',
    jenisFilter: '',
    periodeFilter: '',
    statusFilter: '',
    unitFilter: '',
    ...(cfg.extra || {}),
    async init() {
      const data = await api<any>(cfg.endpoint);
      const rows = data[cfg.listKey] || [];
      this.items = rows;
      this.users = rows;
    },
    get filteredItems(): any[] {
      return filterItems(this.items, this.search, cfg.searchKeys, cfg.filterKey, cfg.filterProp ? (this as any)[cfg.filterProp] : '');
    },
    get filteredUsers(): any[] {
      return filterItems(this.items, this.search, cfg.searchKeys, cfg.filterKey, cfg.filterProp ? (this as any)[cfg.filterProp] : '');
    },
    removeItem(row: any) {
      if (!cfg.deleteBase) return;
      const label = row[cfg.labelKey || 'nama'] || row.namaSantri || row.judul || row.untuk;
      ui().confirm(cfg.deleteTitle || 'Hapus Data', `Hapus "${label}"?`, async () => {
        await api(`${cfg.deleteBase}/${row.id}`, { method: 'DELETE' });
        this.items = this.items.filter((x) => x.id !== row.id);
        this.users = this.items;
        ui().notify('Data berhasil dihapus.');
      });
    },
    removeUser(row: any) {
      this.removeItem(row);
    },
  });
}

function detailPage(endpoint: string, resKey: string, targetProp: 'item' | 'user', fallback: any) {
  return () => ({
    mobileSidebarOpen: false,
    [targetProp]: fallback,
    formatRupiah,
    async init() {
      const data = await api<any>(`${endpoint}/${param('id') || '1'}`);
      (this as any)[targetProp] = data[resKey];
    },
  });
}

function registerAlpineComponents() {
  // 1.1 Landing
  Alpine.data('landingPage', () => ({
    slide: 0,
    mapModalOpen: false,
    search: param('q') || '',
    navSearch: '',
    informasi: [] as any[],
    countdown: { days: '00', hours: '20', minutes: '00', seconds: '00', expired: false },
    closingAt: new Date(Date.now() + 7 * 86400 * 1000).toISOString(),
    async init() {
      const data = await api<{ informasi: any[]; closingAt: string }>('/api/public/landing').catch(() => null);
      if (data) {
        this.informasi = data.informasi || [];
        if (data.closingAt) this.closingAt = data.closingAt;
      }
      const tick = () => (this.countdown = formatCountdown(this.closingAt));
      tick();
      setInterval(tick, 1000);
    },
    get filteredInformasi() {
      return filterItems(this.informasi, this.search || this.navSearch, ['judul', 'jenis', 'periode']);
    },
    submitHeaderSearch() {
      this.search = this.navSearch;
      document.getElementById('informasi-pendaftaran')?.scrollIntoView({ behavior: 'smooth' });
    },
  }));

  // 1.2 Detail Informasi
  Alpine.data('detailInformasiPage', () => ({
    items: [] as any[],
    activeId: 1,
    async init() {
      const id = param('id');
      const data = await api<{ informasi: any[]; activeId: number }>(`/api/public/informasi${id ? `?id=${encodeURIComponent(id)}` : ''}`);
      this.items = data.informasi || [];
      this.activeId = data.activeId || this.items[0]?.id || 1;
    },
    get activeItem() {
      return this.items.find((i) => i.id === this.activeId) || this.items[0] || null;
    },
    selectTab(id: number) {
      this.activeId = id;
    },
  }));

  // 1.3 Pendaftaran Awal
  Alpine.data('pendaftaranAwalPage', () => ({
    form: { namaWali: '', noWhatsapp: '', namaSantri: '', tanggalLahir: '', unitPendidikan: '', pasFotoUrl: '/assets/images/santri-hall.jpg', pasFotoName: 'pas-foto.jpg' },
    error: '',
    submitting: false,
    initPond(el: HTMLInputElement) {
      window.initTebuirengFilePond?.(el, 'Pilih pas foto', (u) => Object.assign(this.form, { pasFotoUrl: u.url, pasFotoName: u.filename }));
    },
    async submit() {
      this.error = '';
      const f = this.form;
      if (!f.namaWali.trim() || !f.noWhatsapp.trim() || !f.namaSantri.trim() || !f.tanggalLahir || !f.unitPendidikan) {
        this.error = 'Harap lengkapi seluruh data wali santri dan calon santri.';
        return;
      }
      this.submitting = true;
      try {
        const res = await api<{ pendaftar: { id: number } }>('/api/public/pendaftaran-awal', { method: 'POST', body: JSON.stringify(f) });
        window.location.href = `/1.4-hasil-tes-seleksi.html?id=${res.pendaftar.id}`;
      } catch (err: any) {
        this.error = err.message;
      } finally {
        this.submitting = false;
      }
    },
  }));

  // 1.4 Hasil Tes Seleksi
  Alpine.data('hasilTesPage', () => ({
    lookupQuery: '',
    pendaftar: null as any,
    tes: { membaca: null, menulis: null, hafalan: null, pengetahuan: null, status: 'Belum dinilai' } as any,
    error: '',
    async init() {
      const id = param('id');
      await this.loadResult(id ? `?id=${encodeURIComponent(id)}` : '');
    },
    async loadResult(qs = '') {
      this.error = '';
      try {
        const data = await api<any>(`/api/public/hasil-tes${qs}`);
        this.pendaftar = data.pendaftar;
        this.tes = data.tes;
      } catch (err: any) {
        this.error = err.message;
      }
    },
    async searchParticipant() {
      if (this.lookupQuery.trim()) await this.loadResult(`?q=${encodeURIComponent(this.lookupQuery.trim())}`);
    },
    get isPassed() {
      const s = String(this.tes?.status || '').toLowerCase();
      return s.includes('lulus') && !s.includes('tidak');
    },
    get daftarUlangHref() {
      return this.pendaftar ? `/1.5-pendaftaran-ulang-santri.html?id=${this.pendaftar.id}` : '/1.5-pendaftaran-ulang-santri.html';
    },
  }));

  // 1.5 Pendaftaran Ulang
  Alpine.data('pendaftaranUlangPage', () => ({
    biayaReguler: 2000000,
    form: {
      pendaftarId: null as number | null, namaWali: '', noWhatsapp: '', namaSantri: '', tanggalLahir: '', unitPendidikan: '',
      ktpUrl: '/assets/images/santri-hall.jpg', ktpName: 'Pilih berkas gambar', kkUrl: '/assets/images/santri-hall.jpg', kkName: 'Pilih berkas gambar',
      pasFotoUrl: '/assets/images/santri-hall.jpg', pasFotoName: 'Pilih berkas gambar', aktaUrl: '/assets/images/santri-hall.jpg', aktaName: 'Pilih berkas gambar',
      ijazahUrl: '/assets/images/santri-hall.jpg', ijazahName: 'Pilih berkas gambar', buktiPembayaranUrl: '/assets/images/santri-hall.jpg', buktiPembayaranName: 'Pilih berkas gambar',
    },
    error: '',
    submitting: false,
    formatRupiah,
    async init() {
      const id = param('id');
      const data = await api<any>(`/api/public/pendaftaran-ulang/init${id ? `?id=${encodeURIComponent(id)}` : ''}`).catch(() => null);
      if (data?.biayaReguler) this.biayaReguler = data.biayaReguler;
      if (data?.pendaftar) {
        Object.assign(this.form, {
          pendaftarId: data.pendaftar.id, namaWali: data.pendaftar.namaWali || '', noWhatsapp: data.pendaftar.noWhatsapp || '',
          namaSantri: data.pendaftar.namaSantri || '', tanggalLahir: data.pendaftar.tanggalLahir || '', unitPendidikan: data.pendaftar.unitPendidikan || '',
        });
      }
    },
    initPond(el: HTMLInputElement, field: string) {
      window.initTebuirengFilePond?.(el, 'Pilih berkas', (u) => {
        (this.form as any)[`${field}Url`] = u.url;
        (this.form as any)[`${field}Name`] = u.filename;
      });
    },
    async submit() {
      this.error = '';
      const f = this.form;
      if (!f.namaWali.trim() || !f.noWhatsapp.trim() || !f.namaSantri.trim() || !f.tanggalLahir || !f.unitPendidikan) {
        this.error = 'Harap lengkapi data wali dan calon santri terlebih dahulu.';
        return;
      }
      this.submitting = true;
      try {
        await api('/api/public/pendaftaran-ulang', { method: 'POST', body: JSON.stringify(f) });
        ui().notify('Pendaftaran ulang berhasil dikirim!');
        window.location.href = '/1.1-landing-page-pesantren-tebuireng-3.html';
      } catch (err: any) {
        this.error = err.message;
      } finally {
        this.submitting = false;
      }
    },
  }));

  // 2.1 Login Admin
  Alpine.data('loginAdminPage', () => ({
    nama: '',
    whatsapp: '',
    remember: false,
    error: '',
    submitting: false,
    fillRole(nama: string, whatsapp: string) {
      this.nama = nama;
      this.whatsapp = whatsapp;
      this.error = '';
    },
    async submit() {
      this.error = '';
      if (!this.nama.trim() || !this.whatsapp.trim()) {
        this.error = 'Masukkan nama admin dan nomor WhatsApp.';
        return;
      }
      this.submitting = true;
      try {
        const res = await api<{ redirectTo: string }>('/api/auth/login', {
          method: 'POST',
          body: JSON.stringify({ nama: this.nama, whatsapp: this.whatsapp, remember: this.remember }),
        });
        window.location.href = res.redirectTo;
      } catch (err: any) {
        this.error = err.message;
      } finally {
        this.submitting = false;
      }
    },
  }));

  // 2.2 - 2.11 Super Admin
  Alpine.data('superAdminDashboard', () => ({
    mobileSidebarOpen: false,
    stats: { jumlahUser: 0, jumlahPendaftarAwal: 0, jumlahPendaftaranUlang: 0, jumlahInformasi: 0 },
    async init() {
      this.stats = (await api<{ stats: any }>('/api/super-admin/dashboard')).stats;
    },
  }));
  Alpine.data('penggunaIndexPage', listPage({ endpoint: '/api/super-admin/users', listKey: 'users', searchKeys: ['nama', 'username', 'roleLabel'], filterKey: 'roleLabel', filterProp: 'roleFilter', deleteBase: '/api/super-admin/users', deleteTitle: 'Hapus Pengguna', labelKey: 'nama' }));
  Alpine.data('penggunaDetailPage', detailPage('/api/super-admin/users', 'user', 'user', { nama: '-', username: '-', roleLabel: '-', whatsapp: '-' }));
  Alpine.data('penggunaFormPage', () => ({
    mobileSidebarOpen: false, showPass: false, showConfirm: false, editId: param('id') ? Number(param('id')) : null, error: '',
    form: { nama: '', username: '', whatsapp: '081200000000', role: 'Admin Pembayaran', password: '', passwordConfirmation: '' },
    async init() {
      if (!this.editId) return;
      const u = (await api<{ user: any }>(`/api/super-admin/users/${this.editId}`)).user;
      Object.assign(this.form, { nama: u.nama, username: u.username, whatsapp: u.whatsapp || '081200000000', role: u.roleLabel || formatRoleLabel(u.role) });
    },
    async submit() {
      this.error = '';
      if (!this.form.nama.trim() || !this.form.username.trim()) return (this.error = 'Nama dan username wajib diisi.');
      if (!this.editId && (!this.form.password || this.form.password !== this.form.passwordConfirmation)) return (this.error = 'Password dan konfirmasi wajib sama.');
      try {
        await api(this.editId ? `/api/super-admin/users/${this.editId}` : '/api/super-admin/users', { method: this.editId ? 'PUT' : 'POST', body: JSON.stringify(this.form) });
        window.location.href = '/2.3-kelola-pengguna.html';
      } catch (err: any) { this.error = err.message; }
    },
  }));

  Alpine.data('informasiIndexPage', listPage({ endpoint: '/api/super-admin/informasi', listKey: 'informasi', searchKeys: ['judul', 'periode', 'jenis'], filterKey: 'jenis', filterProp: 'jenisFilter', deleteBase: '/api/super-admin/informasi', deleteTitle: 'Hapus Informasi', labelKey: 'judul' }));
  Alpine.data('informasiDetailPage', detailPage('/api/super-admin/informasi', 'item', 'item', { periode: '-', jenis: '-', judul: '-', isiHtml: '' }));
  Alpine.data('informasiFormPage', () => ({
    mobileSidebarOpen: false, editId: param('id') ? Number(param('id')) : null, error: '',
    form: { judul: '', periode: '2025/2026', jenis: 'Panduan pendaftaran', isiHtml: '<p class="font-bold text-forest mb-2">Judul informasi baru</p><p>Tuliskan rincian informasi pendaftaran di sini.</p>' },
    async init(this: any) {
      if (this.editId) Object.assign(this.form, (await api<{ item: any }>(`/api/super-admin/informasi/${this.editId}`)).item);
      this.$nextTick(() => { if (this.$refs.editor) this.$refs.editor.innerHTML = this.form.isiHtml; });
    },
    async submit(this: any) {
      this.error = '';
      if (this.$refs.editor) this.form.isiHtml = this.$refs.editor.innerHTML;
      if (!this.form.isiHtml.trim()) return (this.error = 'Isi informasi tidak boleh kosong.');
      try {
        await api(this.editId ? `/api/super-admin/informasi/${this.editId}` : '/api/super-admin/informasi', { method: this.editId ? 'PUT' : 'POST', body: JSON.stringify(this.form) });
        window.location.href = '/2.6-kelola-informasi-pendaftaran.html';
      } catch (err: any) { this.error = err.message; }
    },
  }));

  Alpine.data('biayaIndexPage', listPage({ endpoint: '/api/super-admin/biaya', listKey: 'biaya', searchKeys: ['untuk', 'periode'], filterKey: 'periode', filterProp: 'periodeFilter', deleteBase: '/api/super-admin/biaya', deleteTitle: 'Hapus Biaya', labelKey: 'untuk', extra: { formatRupiah } }));
  Alpine.data('biayaDetailPage', detailPage('/api/super-admin/biaya', 'item', 'item', { periode: '-', untuk: '-', nominal: 0 }));
  Alpine.data('biayaEditPage', () => ({
    mobileSidebarOpen: false, editId: param('id') ? Number(param('id')) : null, error: '',
    form: { periode: '2025/2026', untuk: 'Pesantren', nominalInput: 'Rp 1.000.000' },
    async init() {
      if (!this.editId) return;
      const item = (await api<{ item: any }>(`/api/super-admin/biaya/${this.editId}`)).item;
      Object.assign(this.form, { periode: item.periode, untuk: item.untuk, nominalInput: formatRupiah(item.nominal) });
    },
    async submit() {
      this.error = '';
      const nominal = parseRupiah(this.form.nominalInput);
      if (nominal <= 0) return (this.error = 'Masukkan nominal pembayaran yang valid.');
      try {
        await api(this.editId ? `/api/super-admin/biaya/${this.editId}` : '/api/super-admin/biaya', { method: this.editId ? 'PUT' : 'POST', body: JSON.stringify({ periode: this.form.periode, untuk: this.form.untuk, nominal }) });
        window.location.href = '/2.9-kelola-biaya-pendaftaran.html';
      } catch (err: any) { this.error = err.message; }
    },
  }));

  // 3.1 - 3.3 Admin Pembayaran
  Alpine.data('transaksiIndexPage', listPage({ endpoint: '/api/admin-pembayaran/transaksi', listKey: 'transaksi', searchKeys: ['namaSantri', 'namaWali', 'unitPendidikan'], filterKey: 'statusPembayaran', filterProp: 'statusFilter' }));
  Alpine.data('transaksiFormPage', () => ({
    mobileSidebarOpen: false, previewOpen: false, previewTitle: '', previewUrl: '/assets/images/santri-hall.jpg', previewFileName: 'berkas.jpg',
    editId: param('id') ? Number(param('id')) : null, biayaReguler: 2000000, riwayat: [] as any[], error: '', formatRupiah,
    form: {
      namaWali: '', noWhatsapp: '', namaSantri: '', tanggalLahir: '', unitPendidikan: 'SMP', statusPembayaran: 'Baru submit', nominalPembayaran: '',
      ktpUrl: '/assets/images/santri-hall.jpg', ktpName: 'ktp.jpg', kkUrl: '/assets/images/santri-hall.jpg', kkName: 'kk.jpg',
      pasFotoUrl: '/assets/images/santri-hall.jpg', pasFotoName: 'pas-foto.jpg', aktaUrl: '/assets/images/santri-hall.jpg', aktaName: 'akta.jpg',
      ijazahUrl: '/assets/images/santri-hall.jpg', ijazahName: 'ijazah.jpg', buktiPembayaranUrl: '/assets/images/santri-hall.jpg', buktiPembayaranName: 'bukti-bayar.jpg',
    },
    async init() {
      if (!this.editId) return;
      const data = await api<any>(`/api/admin-pembayaran/transaksi/${this.editId}`);
      this.biayaReguler = data.biayaReguler || 2000000;
      this.riwayat = data.riwayat || [];
      Object.assign(this.form, data.item);
    },
    openPreview(title: string, url: string, fileName: string) {
      Object.assign(this, { previewTitle: title, previewUrl: url || '/assets/images/santri-hall.jpg', previewFileName: fileName || 'berkas.jpg', previewOpen: true });
    },
    get liveSummary() {
      const add = parseRupiah(this.form.nominalPembayaran || 0);
      return calculatePaymentSummary(this.biayaReguler, add > 0 ? [...this.riwayat, { nominal: add }] : this.riwayat);
    },
    async submit() {
      this.error = '';
      if (!this.form.namaWali.trim() || !this.form.namaSantri.trim()) return (this.error = 'Nama wali dan nama santri wajib diisi.');
      try {
        await api(this.editId ? `/api/admin-pembayaran/transaksi/${this.editId}` : '/api/admin-pembayaran/transaksi', { method: this.editId ? 'PUT' : 'POST', body: JSON.stringify(this.form) });
        window.location.href = '/3.1-transaksi-pembayaran-pendaftaran.html';
      } catch (err: any) { this.error = err.message; }
    },
    removeTransaksi() {
      if (!this.editId) return (window.location.href = '/3.1-transaksi-pembayaran-pendaftaran.html');
      ui().confirm('Hapus Transaksi', `Hapus transaksi "${this.form.namaSantri}"?`, async () => {
        await api(`/api/admin-pembayaran/transaksi/${this.editId}`, { method: 'DELETE' });
        window.location.href = '/3.1-transaksi-pembayaran-pendaftaran.html';
      });
    },
  }));
  Alpine.data('riwayatPembayaranPage', () => ({
    mobileSidebarOpen: false, previewOpen: false, previewTitle: '', previewUrl: '/assets/images/santri-hall.jpg', previewFileName: 'berkas.jpg',
    pendaftar: null as any, riwayat: [] as any[], formatRupiah,
    async init() {
      const id = param('id');
      const data = await api<any>(`/api/admin-pembayaran/riwayat${id ? `?pendaftaranUlangId=${encodeURIComponent(id)}` : ''}`);
      this.pendaftar = data.pendaftar;
      this.riwayat = data.riwayat || [];
    },
    openPreview(title: string, url: string, name: string) {
      Object.assign(this, { previewTitle: title, previewUrl: url || '/assets/images/santri-hall.jpg', previewFileName: name || 'bukti.jpg', previewOpen: true });
    },
    removeRiwayat(entry: any, idx: number) {
      ui().confirm('Hapus Riwayat', `Hapus Pembayaran ${idx + 1}?`, async () => {
        await api(`/api/admin-pembayaran/riwayat/${entry.id}`, { method: 'DELETE' });
        this.riwayat = this.riwayat.filter((r) => r.id !== entry.id);
        ui().notify('Riwayat pembayaran dihapus.');
      });
    },
  }));

  // 4.1 - 4.7 Admin Pendaftaran
  Alpine.data('adminPendaftaranDashboard', () => ({
    mobileSidebarOpen: false,
    stats: { pendaftaranAwal: 0, pendaftaranUlang: 0, pelaksanaanTes: 0 },
    async init() {
      this.stats = (await api<{ stats: any }>('/api/admin-pendaftaran/dashboard')).stats;
    },
  }));
  Alpine.data('pendaftaranAwalIndexPage', listPage({ endpoint: '/api/admin-pendaftaran/pendaftaran-awal', listKey: 'items', searchKeys: ['namaSantri', 'namaWali', 'unitPendidikan'], filterKey: 'unitPendidikan', filterProp: 'unitFilter', deleteBase: '/api/admin-pendaftaran/pendaftaran-awal', deleteTitle: 'Hapus Pendaftar', labelKey: 'namaSantri' }));
  Alpine.data('pendaftaranAwalFormPage', () => ({
    mobileSidebarOpen: false, readOnly: param('mode') === 'view', editId: param('id') ? Number(param('id')) : null, error: '',
    form: { namaWali: '', noWhatsapp: '', namaSantri: '', tanggalLahir: '', unitPendidikan: 'SMP', pasFotoUrl: '/assets/images/santri-hall.jpg', pasFotoName: 'Pilih pas foto' },
    async init() {
      if (this.editId) Object.assign(this.form, (await api<{ item: any }>(`/api/admin-pendaftaran/pendaftaran-awal/${this.editId}`)).item);
    },
    initPond(el: HTMLInputElement) {
      window.initTebuirengFilePond?.(el, 'Pilih pas foto', (u) => Object.assign(this.form, { pasFotoUrl: u.url, pasFotoName: u.filename }));
    },
    async submit() {
      this.error = '';
      if (!this.form.namaWali.trim() || !this.form.namaSantri.trim()) return (this.error = 'Nama wali dan nama santri wajib diisi.');
      try {
        await api(this.editId ? `/api/admin-pendaftaran/pendaftaran-awal/${this.editId}` : '/api/admin-pendaftaran/pendaftaran-awal', { method: this.editId ? 'PUT' : 'POST', body: JSON.stringify(this.form) });
        window.location.href = '/4.2-data-pendaftaran-awal.html';
      } catch (err: any) { this.error = err.message; }
    },
    removeCurrent() {
      if (!this.editId) return (window.location.href = '/4.2-data-pendaftaran-awal.html');
      ui().confirm('Hapus Pendaftar', `Hapus data "${this.form.namaSantri}"?`, async () => {
        await api(`/api/admin-pendaftaran/pendaftaran-awal/${this.editId}`, { method: 'DELETE' });
        window.location.href = '/4.2-data-pendaftaran-awal.html';
      });
    },
  }));
  Alpine.data('tesSeleksiIndexPage', listPage({ endpoint: '/api/admin-pendaftaran/tes-seleksi', listKey: 'items', searchKeys: ['namaSantri', 'unitPendidikan', 'status'], filterKey: 'status', filterProp: 'statusFilter' }));
  Alpine.data('inputNilaiPage', () => ({
    mobileSidebarOpen: false, editId: Number(param('id') || '1'), error: '',
    item: { namaSantri: '-', periode: '2025/2026', unitPendidikan: 'SMP', membaca: '' as any, hafalan: '' as any, menulis: '' as any, pengetahuan: '' as any, status: 'Belum dinilai' },
    async init() {
      const d = (await api<{ item: any }>(`/api/admin-pendaftaran/tes-seleksi/${this.editId}`)).item;
      this.editId = d.id;
      this.item = { ...d, membaca: d.membaca ?? '', hafalan: d.hafalan ?? '', menulis: d.menulis ?? '', pengetahuan: d.pengetahuan ?? '' };
    },
    get previewStatus() {
      const n = (v: any) => (v === '' ? null : Number(v));
      return evaluateTestResult({ membaca: n(this.item.membaca), menulis: n(this.item.menulis), hafalan: n(this.item.hafalan), pengetahuan: n(this.item.pengetahuan) }).status;
    },
    async submit() {
      this.error = '';
      const n = (v: any) => (v === '' ? null : Number(v));
      try {
        await api(`/api/admin-pendaftaran/tes-seleksi/${this.editId}`, { method: 'PUT', body: JSON.stringify({ membaca: n(this.item.membaca), hafalan: n(this.item.hafalan), menulis: n(this.item.menulis), pengetahuan: n(this.item.pengetahuan) }) });
        window.location.href = '/4.4-pelaksanaan-tes-seleksi.html';
      } catch (err: any) { this.error = err.message; }
    },
  }));
  Alpine.data('pendaftaranUlangIndexPage', listPage({ endpoint: '/api/admin-pendaftaran/pendaftaran-ulang', listKey: 'items', searchKeys: ['namaSantri', 'unitPendidikan', 'statusKonfirmasi'], filterKey: 'statusKonfirmasi', filterProp: 'statusFilter', deleteBase: '/api/admin-pendaftaran/pendaftaran-ulang', deleteTitle: 'Hapus Pendaftaran Ulang', labelKey: 'namaSantri' }));
  Alpine.data('pendaftaranUlangFormPage', () => ({
    mobileSidebarOpen: false, readOnly: param('mode') === 'view', editId: param('id') ? Number(param('id')) : null, error: '',
    form: {
      namaWali: '', noWhatsapp: '', namaSantri: '', tanggalLahir: '', unitPendidikan: 'SMP', statusKonfirmasi: 'Menunggu konfirmasi',
      ktpUrl: '/assets/images/santri-hall.jpg', ktpName: 'Pilih berkas gambar', kkUrl: '/assets/images/santri-hall.jpg', kkName: 'Pilih berkas gambar',
      pasFotoUrl: '/assets/images/santri-hall.jpg', pasFotoName: 'Pilih berkas gambar', aktaUrl: '/assets/images/santri-hall.jpg', aktaName: 'Pilih berkas gambar',
      ijazahUrl: '/assets/images/santri-hall.jpg', ijazahName: 'Pilih berkas gambar',
    },
    async init() {
      if (this.editId) Object.assign(this.form, (await api<{ item: any }>(`/api/admin-pendaftaran/pendaftaran-ulang/${this.editId}`)).item);
    },
    initPond(el: HTMLInputElement, field: string) {
      window.initTebuirengFilePond?.(el, 'Pilih berkas gambar', (u) => {
        (this.form as any)[`${field}Url`] = u.url;
        (this.form as any)[`${field}Name`] = u.filename;
      });
    },
    async submit() {
      this.error = '';
      if (!this.form.namaWali.trim() || !this.form.namaSantri.trim()) return (this.error = 'Nama wali dan nama santri wajib diisi.');
      try {
        await api(this.editId ? `/api/admin-pendaftaran/pendaftaran-ulang/${this.editId}` : '/api/admin-pendaftaran/pendaftaran-ulang', { method: this.editId ? 'PUT' : 'POST', body: JSON.stringify(this.form) });
        window.location.href = '/4.6-data-pendaftaran-ulang.html';
      } catch (err: any) { this.error = err.message; }
    },
    removeCurrent() {
      if (!this.editId) return (window.location.href = '/4.6-data-pendaftaran-ulang.html');
      ui().confirm('Hapus Data', `Hapus data "${this.form.namaSantri}"?`, async () => {
        await api(`/api/admin-pendaftaran/pendaftaran-ulang/${this.editId}`, { method: 'DELETE' });
        window.location.href = '/4.6-data-pendaftaran-ulang.html';
      });
    },
  }));
}

initFilePondBridge();
bindAdminLogout();
window.Alpine = Alpine;
initUiStore();
registerAlpineComponents();
Alpine.start();
