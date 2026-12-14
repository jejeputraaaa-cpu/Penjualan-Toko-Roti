const fs = require('fs');
const path = require('path');
const { chromium } = require('playwright-core');

const BASE_URL = process.env.QA_BASE_URL || 'http://127.0.0.1:8011';
const CHROME_PATH = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const SCREENSHOT_DIR = path.resolve(__dirname, '../screenshots');
const RESULTS_PATH = path.resolve(__dirname, '../results/e2e-results.json');
const ASSETS_DIR = path.resolve(__dirname, '../logs');

if (!fs.existsSync(SCREENSHOT_DIR)) fs.mkdirSync(SCREENSHOT_DIR, { recursive: true });
if (!fs.existsSync(ASSETS_DIR)) fs.mkdirSync(ASSETS_DIR, { recursive: true });

// Minimal valid 1x1 PNG buffer for upload tests
const VALID_PNG_BASE64 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==';
const SAMPLE_PNG_PATH = path.join(ASSETS_DIR, 'qa_sample_image.png');
const SAMPLE_TXT_PATH = path.join(ASSETS_DIR, 'qa_invalid_file.txt');
fs.writeFileSync(SAMPLE_PNG_PATH, Buffer.from(VALID_PNG_BASE64, 'base64'));
fs.writeFileSync(SAMPLE_TXT_PATH, 'not an image');

const results = [];
const consoleErrors = [];
const networkErrors = [];

function shotName(tcId, role, feature, step, status) {
  return `${tcId}_${role.toUpperCase()}_${feature.toUpperCase()}_STEP${String(step).padStart(2, '0')}_${status}.png`;
}

async function snap(page, tcId, role, feature, step, status) {
  const filename = shotName(tcId, role, feature, step, status);
  await page.screenshot({ path: path.join(SCREENSHOT_DIR, filename), fullPage: true });
  return filename;
}

function record(tcId, moduleName, status, actual, screenshots = [], notes = '') {
  results.push({ tcId, moduleName, status, actual, screenshots, notes, timestamp: new Date().toISOString() });
  console.log(`[${status}] ${tcId}: ${actual}`);
}

async function loginAs(page, username, password) {
  await page.goto(`${BASE_URL}/login`, { waitUntil: 'networkidle' });
  await page.fill('input[name="username"]', username);
  await page.fill('input[name="password"]', password);
  await Promise.all([
    page.waitForNavigation({ waitUntil: 'networkidle' }),
    page.click('button[type="submit"]'),
  ]);
}

async function logout(page) {
  const logoutBtn = page.locator('form[action$="/logout"] button[type="submit"]');
  if (await logoutBtn.count() > 0) {
    await Promise.all([
      page.waitForNavigation({ waitUntil: 'networkidle' }),
      logoutBtn.first().click(),
    ]);
  }
}

function attachListeners(page, label) {
  page.on('console', (msg) => {
    if (msg.type() === 'error') {
      consoleErrors.push({ label, text: msg.text(), url: page.url() });
    }
  });
  page.on('response', (res) => {
    if (res.status() >= 500) {
      networkErrors.push({ label, status: res.status(), url: res.url() });
    }
  });
}

(async () => {
  const browser = await chromium.launch({
    executablePath: CHROME_PATH,
    headless: true,
    args: ['--no-sandbox', '--disable-gpu'],
  });

  try {
    // =========================================================================
    // 1. GUEST FLOW: Landing, Catalog, Cart, Checkout, CSRF
    // =========================================================================
    const guestCtx = await browser.newContext({ viewport: { width: 1280, height: 720 } });
    const page = await guestCtx.newPage();
    attachListeners(page, 'guest');

    // TC-001: Landing page
    {
      const res = await page.goto(`${BASE_URL}/`, { waitUntil: 'networkidle' });
      const title = await page.title();
      const hasBtn = await page.locator('a', { hasText: 'Pesan Sekarang' }).isVisible();
      const status = res.status() === 200 && hasBtn ? 'PASS' : 'FAIL';
      const s = await snap(page, 'TC-001', 'GUEST', 'LANDING', 2, status);
      record('TC-001', 'Landing Page', status, `HTTP ${res.status()}, title="${title}", tombol Pesan Sekarang visible=${hasBtn}`, [s]);
    }

    // TC-002: Landing navigation
    {
      await page.click('a:has-text("Pesan Sekarang")');
      await page.waitForLoadState('networkidle');
      const pesanUrl = page.url();
      const s1 = await snap(page, 'TC-002', 'GUEST', 'LANDING-NAV', 2, pesanUrl.endsWith('/pesan') ? 'PASS' : 'FAIL');
      await page.goto(`${BASE_URL}/`, { waitUntil: 'networkidle' });
      await page.click('a:has-text("Login Kasir")');
      await page.waitForLoadState('networkidle');
      const loginUrl = page.url();
      const status = pesanUrl.endsWith('/pesan') && loginUrl.endsWith('/login') ? 'PASS' : 'FAIL';
      const s2 = await snap(page, 'TC-002', 'GUEST', 'LANDING-NAV', 3, status);
      record('TC-002', 'Landing Page', status, `Pesan Sekarang -> ${pesanUrl}, Login Kasir -> ${loginUrl}`, [s1, s2]);
    }

    // TC-004: Landing responsive
    {
      await page.goto(`${BASE_URL}/`, { waitUntil: 'networkidle' });
      const checks = [];
      for (const vp of [{ width: 1280, height: 720 }, { width: 768, height: 1024 }, { width: 375, height: 812 }]) {
        await page.setViewportSize(vp);
        const overflow = await page.evaluate(() => document.documentElement.scrollWidth > window.innerWidth + 2);
        const ctaVisible = await page.locator('a:has-text("Pesan Sekarang")').isVisible();
        checks.push(`${vp.width}x${vp.height}: overflow=${overflow}, cta=${ctaVisible}`);
      }
      const status = checks.every(c => c.includes('overflow=false') && c.includes('cta=true')) ? 'PASS' : 'FAIL';
      const s = await snap(page, 'TC-004', 'GUEST', 'LANDING-RESPONSIVE', 2, status);
      await page.setViewportSize({ width: 1280, height: 720 });
      record('TC-004', 'Landing Page', status, checks.join('; '), [s]);
    }

    // TC-005 & TC-008: Online Catalog & Product Images
    {
      const res = await page.goto(`${BASE_URL}/pesan`, { waitUntil: 'networkidle' });
      const bodyText = await page.textContent('body');
      const hasInStock = bodyText.includes('Roti Coklat QA') && !bodyText.includes('Roti Habis QA');
      const status5 = res.status() === 200 && hasInStock ? 'PASS' : 'FAIL';
      const s5 = await snap(page, 'TC-005', 'GUEST', 'CATALOG', 2, status5);
      record('TC-005', 'Katalog Pembeli Online', status5, `HTTP ${res.status()}, Roti Coklat QA tampil & Roti Habis QA tersembunyi = ${hasInStock}`, [s5]);

      const imgStats = await page.evaluate(() => {
        const imgs = Array.from(document.querySelectorAll('.product img'));
        const noImg = document.querySelectorAll('.product .no-image').length;
        return { imgCount: imgs.length, loaded: imgs.filter(i => i.complete && i.naturalWidth > 0).length, noImg };
      });
      const status8 = imgStats.imgCount >= 1 && imgStats.loaded === imgStats.imgCount && imgStats.noImg >= 1 ? 'PASS' : 'FAIL';
      const s8 = await snap(page, 'TC-008', 'GUEST', 'CATALOG-IMAGE', 2, status8);
      record('TC-008', 'Katalog Pembeli Online', status8, `Images loaded=${imgStats.loaded}/${imgStats.imgCount}, fallback .no-image=${imgStats.noImg}`, [s8]);
    }

    // TC-009, TC-013, TC-015: Cart Add, Update, Remove
    {
      // Add Roti Coklat QA
      const card = page.locator('article.product', { hasText: 'Roti Coklat QA' });
      await card.locator('input[name="jumlah"]').fill('2');
      await Promise.all([
        page.waitForNavigation({ waitUntil: 'networkidle' }),
        card.locator('button[type="submit"]').click(),
      ]);
      const cartText1 = await page.textContent('body');
      const st9 = page.url().endsWith('/keranjang') && cartText1.includes('Roti Coklat QA') && cartText1.includes('Rp20.000') ? 'PASS' : 'FAIL';
      const s9 = await snap(page, 'TC-009', 'GUEST', 'CART', 2, st9);
      record('TC-009', 'Keranjang Belanja', st9, `URL=${page.url()}, tampil Roti Coklat QA & Rp20.000`, [s9]);

      // Update qty -> 3 (Rp30.000)
      const itemRow = page.locator('.item', { hasText: 'Roti Coklat QA' });
      await itemRow.locator('input[name="jumlah"]').fill('3');
      await Promise.all([
        page.waitForNavigation({ waitUntil: 'networkidle' }),
        itemRow.locator('button.update').click(),
      ]);
      const cartText2 = await page.textContent('body');
      const st13 = cartText2.includes('Rp30.000') && cartText2.includes('Keranjang berhasil diperbarui') ? 'PASS' : 'FAIL';
      const s13 = await snap(page, 'TC-013', 'GUEST', 'CART-UPDATE', 1, st13);
      record('TC-013', 'Keranjang Belanja', st13, `Subtotal & total diperbarui ke Rp30.000=${cartText2.includes('Rp30.000')}`, [s13]);

      // Remove item
      await Promise.all([
        page.waitForNavigation({ waitUntil: 'networkidle' }),
        page.locator('.item', { hasText: 'Roti Coklat QA' }).locator('button.delete').click(),
      ]);
      const cartText3 = await page.textContent('body');
      const st15 = cartText3.includes('Keranjang Masih Kosong') ? 'PASS' : 'FAIL';
      const s15 = await snap(page, 'TC-015', 'GUEST', 'CART-EMPTY', 2, st15);
      record('TC-015', 'Keranjang Belanja', st15, `Item dihapus & empty state tampil=${cartText3.includes('Keranjang Masih Kosong')}`, [s15]);
    }

    // TC-016, TC-023, TC-018: Checkout & Upload Bukti Transfer
    {
      await page.goto(`${BASE_URL}/pesan`, { waitUntil: 'networkidle' });
      const card = page.locator('article.product', { hasText: 'Roti Coklat QA' });
      await card.locator('input[name="jumlah"]').fill('2');
      await Promise.all([
        page.waitForNavigation({ waitUntil: 'networkidle' }),
        card.locator('button[type="submit"]').click(),
      ]);
      await Promise.all([
        page.waitForNavigation({ waitUntil: 'networkidle' }),
        page.click('a.checkout'),
      ]);
      const coText = await page.textContent('body');
      const st16 = page.url().endsWith('/checkout') && coText.includes('Rp20.000') && coText.includes('SeaBank') ? 'PASS' : 'FAIL';
      const s16 = await snap(page, 'TC-016', 'GUEST', 'CHECKOUT-PAGE', 2, st16);
      record('TC-016', 'Checkout dan Upload Bukti Transfer', st16, `Checkout URL=${page.url()}, total Rp20.000 & rekening tampil`, [s16]);

      // TC-023: Responsive checkout UI
      await page.setViewportSize({ width: 390, height: 844 });
      const overflowCo = await page.evaluate(() => document.documentElement.scrollWidth > window.innerWidth + 2);
      const st23 = !overflowCo ? 'PASS' : 'FAIL';
      const s23 = await snap(page, 'TC-023', 'GUEST', 'CHECKOUT-UI', 1, st23);
      await page.setViewportSize({ width: 1280, height: 720 });
      record('TC-023', 'Checkout dan Upload Bukti Transfer', st23, `Mobile 390x844 overflow=${overflowCo}; catatan: tidak ada nomor pesanan setelah submit`, [s23]);

      // TC-018: Submit checkout with valid proof
      await page.fill('input[name="nama_pelanggan"]', 'Pelanggan E2E');
      await page.fill('input[name="no_telepon"]', '081234500099');
      await page.fill('textarea[name="alamat"]', 'Jl. Melati No. 7, Gresik');
      await page.fill('textarea[name="catatan"]', 'Mohon fresh dari oven');
      await page.setInputFiles('input[name="bukti_transfer"]', SAMPLE_PNG_PATH);
      await Promise.all([
        page.waitForNavigation({ waitUntil: 'networkidle' }),
        page.click('button[type="submit"]'),
      ]);
      const afterText = await page.textContent('body');
      const st18 = page.url().endsWith('/pesan') && afterText.includes('Pesanan berhasil dikirim!') ? 'PASS' : 'FAIL';
      const s18 = await snap(page, 'TC-018', 'GUEST', 'CHECKOUT', 3, st18);
      record('TC-018', 'Checkout dan Upload Bukti Transfer', st18, `Redirect ke ${page.url()}, pesan sukses tampil=${afterText.includes('Pesanan berhasil dikirim!')}`, [s18]);
    }

    // TC-035: Real CSRF check on HTTP server
    {
      const csrfRes = await guestCtx.request.post(`${BASE_URL}/keranjang/tambah`, {
        form: { product_id: 1, jumlah: 1 },
      });
      const st35 = csrfRes.status() === 419 ? 'PASS' : 'FAIL';
      record('TC-035', 'Role-Based Access Control (RBAC)', st35, `POST tanpa _token mengembalikan HTTP ${csrfRes.status()}`, []);
    }

    // =========================================================================
    // 2. LOGIN / LOGOUT / OWNER FLOW
    // =========================================================================
    // TC-026: Invalid login
    {
      await page.goto(`${BASE_URL}/login`, { waitUntil: 'networkidle' });
      await page.fill('input[name="username"]', 'qa_owner');
      await page.fill('input[name="password"]', 'password_salah');
      await Promise.all([
        page.waitForNavigation({ waitUntil: 'networkidle' }),
        page.click('button[type="submit"]'),
      ]);
      const errText = await page.textContent('body');
      const st26 = page.url().endsWith('/login') && errText.includes('Username atau password salah.') ? 'PASS' : 'FAIL';
      const s26 = await snap(page, 'TC-026', 'GUEST', 'LOGIN-FAIL', 2, st26);
      record('TC-026', 'Login dan Logout', st26, `Tetap di /login dengan pesan error=${errText.includes('Username atau password salah.')}`, [s26]);
    }

    // TC-024 (Owner) & TC-082, TC-083, TC-084
    {
      await loginAs(page, 'qa_owner', 'qa_password_123');
      const urlOwner = page.url();
      const bodyOwner = await page.textContent('body');
      const st24o = urlOwner.includes('/owner/dashboard') ? 'PASS' : 'FAIL';
      const s24o = await snap(page, 'TC-024', 'OWNER', 'LOGIN', 3, st24o);
      record('TC-024', 'Login dan Logout', st24o, `Login owner redirect ke ${urlOwner}`, [s24o]);

      const st82 = bodyOwner.includes('Laporan Penjualan') && bodyOwner.includes('Kelola Pengguna') && bodyOwner.includes('Profil Toko') ? 'PASS' : 'FAIL';
      const s82 = await snap(page, 'TC-082', 'OWNER', 'DASHBOARD', 1, st82);
      record('TC-082', 'Dashboard Owner', st82, `3 kartu menu owner tampil di dashboard`, [s82]);

      // TC-083: Navigate all 3 cards
      const navResults = [];
      for (const linkText of ['Lihat Laporan', 'Kelola Pengguna', 'Profil Toko']) {
        await page.goto(`${BASE_URL}/owner/dashboard`, { waitUntil: 'networkidle' });
        const [r] = await Promise.all([
          page.waitForResponse(res => res.request().isNavigationRequest()),
          page.click(`a.menu-button:has-text("${linkText}")`),
        ]);
        await page.waitForLoadState('networkidle');
        navResults.push(`${linkText}->${new URL(page.url()).pathname}(${r.status()})`);
      }
      const st83 = navResults.every(n => n.includes('(200)')) ? 'PASS' : 'FAIL';
      const s83 = await snap(page, 'TC-083', 'OWNER', 'DASHBOARD-NAV', 1, st83);
      record('TC-083', 'Dashboard Owner', st83, navResults.join(', '), [s83]);

      // TC-084: Responsive owner dashboard
      await page.goto(`${BASE_URL}/owner/dashboard`, { waitUntil: 'networkidle' });
      await page.setViewportSize({ width: 375, height: 812 });
      const overflowOwn = await page.evaluate(() => document.documentElement.scrollWidth > window.innerWidth + 2);
      const st84 = !overflowOwn ? 'PASS' : 'FAIL';
      const s84 = await snap(page, 'TC-084', 'OWNER', 'DASHBOARD-MOBILE', 1, st84);
      await page.setViewportSize({ width: 1280, height: 720 });
      record('TC-084', 'Dashboard Owner', st84, `Viewport 375x812 overflow=${overflowOwn}`, [s84]);

      // TC-076: Owner sales report + filter
      await page.goto(`${BASE_URL}/owner/laporan-penjualan`, { waitUntil: 'networkidle' });
      const todayStr = new Date().toISOString().slice(0, 10);
      await page.fill('#tanggal_mulai', todayStr);
      await page.fill('#tanggal_akhir', todayStr);
      await Promise.all([
        page.waitForNavigation({ waitUntil: 'networkidle' }),
        page.click('button:has-text("Terapkan Filter")'),
      ]);
      const rptUrl = page.url();
      const st76 = rptUrl.includes('/owner/laporan-penjualan') && rptUrl.includes(`tanggal_mulai=${todayStr}`) ? 'PASS' : 'FAIL';
      const s76 = await snap(page, 'TC-076', 'OWNER', 'REPORTS', 2, st76);
      record('TC-076', 'Laporan Penjualan', st76, `Filter tanggal owner berhasil: ${rptUrl}`, [s76]);

      // TC-085 & TC-093: Store Profile update & reflection check
      await page.goto(`${BASE_URL}/owner/profil-toko`, { waitUntil: 'networkidle' });
      await page.fill('#nama_toko', 'Modern Bakery Teruji');
      await page.fill('#alamat', 'Jl. Pengujian No. 88, Gresik');
      await page.fill('#no_telepon', '081122334455');
      await Promise.all([
        page.waitForNavigation({ waitUntil: 'networkidle' }),
        page.click('button:has-text("Simpan Perubahan")'),
      ]);
      const profBody = await page.textContent('body');
      const st85 = profBody.includes('Profil toko berhasil diperbarui!') ? 'PASS' : 'FAIL';
      const s85 = await snap(page, 'TC-085', 'OWNER', 'STORE-PROFILE', 1, st85);
      record('TC-085', 'Profil Toko dan Manajemen Pengguna', st85, `Update profil toko berhasil`, [s85]);

      // TC-088 & TC-090: Create & Edit User
      await page.goto(`${BASE_URL}/owner/users/create`, { waitUntil: 'networkidle' });
      await page.fill('#nama', 'Kasir E2E Baru');
      await page.fill('#username', 'qa_kasir_e2e');
      await page.selectOption('#role', 'kasir');
      await page.fill('#password', 'qa_pass_1234');
      await page.fill('#password_confirmation', 'qa_pass_1234');
      await Promise.all([
        page.waitForNavigation({ waitUntil: 'networkidle' }),
        page.click('button:has-text("Buat akun")'),
      ]);
      const usrList = await page.textContent('body');
      const st88 = usrList.includes('qa_kasir_e2e') && usrList.includes('Akun berhasil ditambahkan.') ? 'PASS' : 'FAIL';
      const s88 = await snap(page, 'TC-088', 'OWNER', 'USERS-CREATE', 1, st88);
      record('TC-088', 'Profil Toko dan Manajemen Pengguna', st88, `Akun qa_kasir_e2e tampil di daftar`, [s88]);

      const editLink = page.locator('tr', { hasText: 'qa_kasir_e2e' }).locator('a:has-text("Edit")');
      await Promise.all([
        page.waitForNavigation({ waitUntil: 'networkidle' }),
        editLink.click(),
      ]);
      await page.fill('#nama', 'Kasir E2E Diedit');
      await Promise.all([
        page.waitForNavigation({ waitUntil: 'networkidle' }),
        page.click('button:has-text("Simpan perubahan")'),
      ]);
      const usrAfterEdit = await page.textContent('body');
      const st90 = usrAfterEdit.includes('Kasir E2E Diedit') && usrAfterEdit.includes('Akun berhasil diperbarui.') ? 'PASS' : 'FAIL';
      const s90 = await snap(page, 'TC-090', 'OWNER', 'USERS-EDIT', 1, st90);
      record('TC-090', 'Profil Toko dan Manajemen Pengguna', st90, `Nama akun diperbarui menjadi Kasir E2E Diedit`, [s90]);

      // TC-030: Logout
      await logout(page);
      const st30 = page.url().endsWith('/login') ? 'PASS' : 'FAIL';
      const s30 = await snap(page, 'TC-030', 'OWNER', 'LOGOUT', 2, st30);
      record('TC-030', 'Login dan Logout', st30, `Logout redirect ke ${page.url()}`, [s30]);
    }

    // =========================================================================
    // 3. ADMIN & KASIR FLOW + REGRESSION BUG CHECKS
    // =========================================================================
    // TC-041 & TC-042: Kasir login & profile
    {
      await loginAs(page, 'qa_kasir', 'qa_password_123');
      await page.goto(`${BASE_URL}/admin/profil`, { waitUntil: 'networkidle' });
      const profTxt = await page.textContent('body');
      const st41 = profTxt.includes('qa_kasir') && profTxt.includes('kasir') ? 'PASS' : 'FAIL';
      const s41 = await snap(page, 'TC-041', 'KASIR', 'PROFILE', 2, st41);
      record('TC-041', 'Profil Admin / Kasir', st41, `Halaman profil menampilkan username qa_kasir & role kasir`, [s41]);

      await Promise.all([
        page.waitForNavigation({ waitUntil: 'networkidle' }),
        page.click('a.back-button'),
      ]);
      const st42 = page.url().endsWith('/admin/dashboard') ? 'PASS' : 'FAIL';
      const s42 = await snap(page, 'TC-042', 'KASIR', 'PROFILE-BACK', 1, st42);
      record('TC-042', 'Profil Admin / Kasir', st42, `Kembali ke Dashboard -> ${page.url()}`, [s42]);
      await logout(page);
    }

    // Login as qa_admin for Admin Dashboard, Products, Orders, History, Reports
    await loginAs(page, 'qa_admin', 'qa_password_123');
    {
      const s24a = await snap(page, 'TC-024', 'ADMIN', 'LOGIN', 3, page.url().includes('/admin/dashboard') ? 'PASS' : 'FAIL');
      const adminDashTxt = await page.textContent('body');
      const st37 = adminDashTxt.includes('Pendapatan Hari Ini') && adminDashTxt.includes('Stok Menipis') ? 'PASS' : 'FAIL';
      const s37 = await snap(page, 'TC-037', 'ADMIN', 'DASHBOARD', 2, st37);
      record('TC-037', 'Dashboard Admin', st37, `Statistik Dashboard Admin tampil (Pendapatan Hari Ini, Transaksi, Produk, Stok Menipis)`, [s37, s24a]);

      // TC-039: Sidebar links from Dashboard Admin
      const sidebarHrefs = await page.evaluate(() =>
        Array.from(document.querySelectorAll('.sidebar a.menu')).map(a => ({ text: a.textContent.trim(), href: a.getAttribute('href') }))
      );
      const navStatuses = [];
      for (const item of sidebarHrefs) {
        const resp = await page.goto(item.href.startsWith('http') ? item.href : `${BASE_URL}${item.href}`, { waitUntil: 'networkidle' });
        navStatuses.push(`${item.text}=${resp.status()}`);
      }
      const st39 = navStatuses.every(x => x.endsWith('=200')) ? 'PASS' : 'FAIL';
      await page.goto(`${BASE_URL}/admin/dashboard`, { waitUntil: 'networkidle' });
      const s39 = await snap(page, 'TC-039', 'ADMIN', 'SIDEBAR-NAV', 1, st39);
      record('TC-039', 'Dashboard Admin', st39, navStatuses.join(', '), [s39]);

      // TC-040: Responsive admin dashboard
      await page.setViewportSize({ width: 375, height: 812 });
      const overflowAdm = await page.evaluate(() => document.documentElement.scrollWidth > window.innerWidth + 2);
      const st40 = !overflowAdm ? 'PASS' : 'FAIL';
      const s40 = await snap(page, 'TC-040', 'ADMIN', 'DASHBOARD-MOBILE', 2, st40);
      await page.setViewportSize({ width: 1280, height: 720 });
      record('TC-040', 'Dashboard Admin', st40, `Viewport 375x812 overflow=${overflowAdm}`, [s40]);
    }

    // TC-044, TC-045, TC-051, TC-052, TC-048, TC-036: Products
    {
      await page.goto(`${BASE_URL}/admin/produk`, { waitUntil: 'networkidle' });
      const prodTxt = await page.textContent('body');
      const st44 = prodTxt.includes('Roti Coklat QA') && prodTxt.includes('Stok Habis') ? 'PASS' : 'FAIL';
      const s44 = await snap(page, 'TC-044', 'ADMIN', 'PRODUCTS-LIST', 2, st44);
      record('TC-044', 'Manajemen Produk', st44, `Daftar produk & statistik tampil`, [s44]);

      // TC-045 + TC-051 + TC-036: Product Create + Sidebar check
      await page.goto(`${BASE_URL}/admin/produk/create`, { waitUntil: 'networkidle' });
      // Check sidebar owner link bug (TC-051 & TC-036)
      const hasOwnerLinkInCreate = await page.locator('.sidebar a[href*="/owner/"]').count();
      let createSidebarClickStatus = 200;
      if (hasOwnerLinkInCreate > 0) {
        const [resp403] = await Promise.all([
          page.waitForResponse(r => r.request().isNavigationRequest()),
          page.locator('.sidebar a[href*="/owner/"]').first().click(),
        ]);
        createSidebarClickStatus = resp403.status();
      }
      const st51 = hasOwnerLinkInCreate === 0 && createSidebarClickStatus === 200 ? 'PASS' : 'FAIL';
      const s51 = await snap(page, 'TC-051', 'ADMIN', 'PRODUCTS-CREATE-SIDEBAR', 2, st51);
      record('TC-051', 'Manajemen Produk', st51, `Ditemukan ${hasOwnerLinkInCreate} link /owner/* di sidebar tambah produk; klik menghasilkan HTTP ${createSidebarClickStatus}`, [s51]);
      record('TC-036', 'Role-Based Access Control (RBAC)', st51, `Sidebar /admin/produk/create mengekspos route /owner/* yang memicu HTTP ${createSidebarClickStatus}`, [s51]);

      // Back to create product & test photo preview + submit (TC-045)
      await page.goto(`${BASE_URL}/admin/produk/create`, { waitUntil: 'networkidle' });
      await page.fill('#nama_produk', 'Roti E2E Baru');
      await page.selectOption('#kategori', 'Roti');
      await page.fill('#harga', '18000');
      await page.fill('#deskripsi', 'Dibuat via Playwright');
      await page.setInputFiles('#foto_produk', SAMPLE_PNG_PATH);
      const previewVisible = await page.locator('#photoPreview').isVisible();
      await page.fill('#jumlah_stok', '12');
      await page.selectOption('#satuan', 'pcs');
      const s45a = await snap(page, 'TC-045', 'ADMIN', 'PRODUCTS-CREATE', 2, previewVisible ? 'PASS' : 'FAIL');
      await Promise.all([
        page.waitForNavigation({ waitUntil: 'networkidle' }),
        page.click('button:has-text("Simpan Produk")'),
      ]);
      const listAfterCreate = await page.textContent('body');
      const st45 = listAfterCreate.includes('Roti E2E Baru') && listAfterCreate.includes('Produk berhasil ditambahkan.') ? 'PASS' : 'FAIL';
      const s45b = await snap(page, 'TC-045', 'ADMIN', 'PRODUCTS-CREATE', 3, st45);
      record('TC-045', 'Manajemen Produk', st45, `Preview foto=${previewVisible}, produk Roti E2E Baru tersimpan di daftar`, [s45a, s45b]);

      // TC-052: Edit product with category 'Lainnya'
      const editLainnyaBtn = page.locator('tr', { hasText: 'Produk Lainnya QA' }).locator('a:has-text("Edit")');
      await Promise.all([
        page.waitForNavigation({ waitUntil: 'networkidle' }),
        editLainnyaBtn.click(),
      ]);
      const selectedKategori = await page.locator('#kategori').inputValue();
      const hasLainnyaOption = await page.locator('#kategori option[value="Lainnya"]').count();
      const st52 = hasLainnyaOption > 0 && selectedKategori === 'Lainnya' ? 'PASS' : 'FAIL';
      const s52 = await snap(page, 'TC-052', 'ADMIN', 'PRODUCTS-EDIT-CATEGORY', 1, st52);
      record('TC-052', 'Manajemen Produk', st52, `Opsi <option value="Lainnya"> count=${hasLainnyaOption}, selected="${selectedKategori}"`, [s52]);

      // TC-048: Edit Roti E2E Baru & replace photo
      await page.goto(`${BASE_URL}/admin/produk`, { waitUntil: 'networkidle' });
      const editE2EBtn = page.locator('tr', { hasText: 'Roti E2E Baru' }).locator('a:has-text("Edit")');
      await Promise.all([
        page.waitForNavigation({ waitUntil: 'networkidle' }),
        editE2EBtn.click(),
      ]);
      await page.fill('#nama_produk', 'Roti E2E Updated');
      await page.fill('#jumlah_stok', '25');
      await page.setInputFiles('#foto_produk', SAMPLE_PNG_PATH);
      await Promise.all([
        page.waitForNavigation({ waitUntil: 'networkidle' }),
        page.click('button:has-text("Simpan Perubahan")'),
      ]);
      const afterEditTxt = await page.textContent('body');
      const st48 = afterEditTxt.includes('Roti E2E Updated') && afterEditTxt.includes('Produk dan stok berhasil diperbarui.') ? 'PASS' : 'FAIL';
      const s48 = await snap(page, 'TC-048', 'ADMIN', 'PRODUCTS-EDIT', 2, st48);
      record('TC-048', 'Manajemen Produk', st48, `Produk diperbarui menjadi Roti E2E Updated (25 pcs)`, [s48]);
    }

    // TC-053, TC-060, TC-058, TC-054, TC-055, TC-065: Offline Cashier POS & Print Receipt
    {
      await page.goto(`${BASE_URL}/admin/kasir`, { waitUntil: 'networkidle' });

      // TC-053: Live search + disabled zero stock button
      await page.fill('#productSearch', 'Roti Coklat QA');
      const visibleCards = await page.locator('.product-card:visible').count();
      await page.fill('#productSearch', 'XYZ_TIDAK_ADA');
      const noProdVisible = await page.locator('#noProducts').isVisible();
      await page.fill('#productSearch', '');
      const zeroDisabled = await page.locator('.product-card', { hasText: 'Roti Habis QA' }).locator('button.btn-add').isDisabled();
      const st53 = visibleCards === 1 && noProdVisible && zeroDisabled ? 'PASS' : 'FAIL';
      const s53 = await snap(page, 'TC-053', 'KASIR', 'POS-SEARCH', 2, st53);
      record('TC-053', 'Transaksi Kasir Offline', st53, `Search match=${visibleCards}, noProducts=${noProdVisible}, stok 0 disabled=${zeroDisabled}`, [s53]);

      // TC-060: Cart JS controls (+, -, max stock alert, Hapus)
      let alertMsgs = [];
      const dialogHandler = async (dialog) => {
        alertMsgs.push(dialog.message());
        await dialog.accept();
      };
      page.on('dialog', dialogHandler);

      const limitedCard = page.locator('.product-card', { hasText: 'Roti Terbatas QA' }); // stock = 2
      await limitedCard.locator('button.btn-add').click();
      await page.locator('#cartBody button.qty-btn:has-text("+")').click(); // qty = 2
      await page.locator('#cartBody button.qty-btn:has-text("+")').click(); // exceeds stock 2 -> alert
      const qtyAfterMax = await page.locator('#cartBody .qty-number').textContent();
      const st60 = qtyAfterMax.trim() === '2' && alertMsgs.some(m => m.includes('melebihi stok')) ? 'PASS' : 'FAIL';
      const s60 = await snap(page, 'TC-060', 'KASIR', 'POS-CART-UI', 2, st60);
      await page.locator('#cartBody button.btn-remove').click();
      record('TC-060', 'Transaksi Kasir Offline', st60, `Qty tertahan di ${qtyAfterMax.trim()}, alert="${alertMsgs[0] || '-'}"`, [s60]);

      // TC-058: Underpay Cash alert
      alertMsgs = [];
      const coklatCard = page.locator('.product-card', { hasText: 'Roti Coklat QA' }); // price 10000
      await coklatCard.locator('button.btn-add').click();
      await page.selectOption('#metode_bayar', 'Cash');
      await page.fill('#jumlah_bayar', '5000');
      await page.click('button.btn-payment');
      const st58 = page.url().endsWith('/admin/kasir') && alertMsgs.some(m => m.includes('kurang')) ? 'PASS' : 'FAIL';
      const s58 = await snap(page, 'TC-058', 'KASIR', 'POS-UNDERPAY', 1, st58);
      record('TC-058', 'Transaksi Kasir Offline', st58, `Pembayaran kurang ditolak JS dengan alert="${alertMsgs[0] || '-'}"`, [s58]);

      // TC-054: Cash valid sale -> Receipt
      await page.fill('#jumlah_bayar', '20000');
      await Promise.all([
        page.waitForNavigation({ waitUntil: 'networkidle' }),
        page.click('button.btn-payment'),
      ]);
      const receiptTxt = await page.textContent('body');
      const st54 = page.url().includes('/struk') && receiptTxt.includes('10.000') && receiptTxt.includes('Kembalian') ? 'PASS' : 'FAIL';
      const s54 = await snap(page, 'TC-054', 'KASIR', 'POS-CASH', 3, st54);
      record('TC-054', 'Transaksi Kasir Offline', st54, `Redirect ke ${page.url()}, Total 10.000 & Kembalian tampil`, [s54]);

      // TC-065: Print preview (@media print)
      await page.emulateMedia({ media: 'print' });
      const printBtnHidden = await page.locator('button.button').isHidden();
      const backHidden = await page.locator('a.back').isHidden();
      const st65 = printBtnHidden && backHidden ? 'PASS' : 'FAIL';
      const s65 = await snap(page, 'TC-065', 'ADMIN', 'RECEIPT-PRINT', 2, st65);
      await page.emulateMedia({ media: 'screen' });
      record('TC-065', 'Riwayat, Detail, dan Struk Penjualan', st65, `Saat @media print: tombol cetak hidden=${printBtnHidden}, tombol kembali hidden=${backHidden}`, [s65]);

      // TC-055: QRIS sale
      await page.goto(`${BASE_URL}/admin/kasir`, { waitUntil: 'networkidle' });
      await page.locator('.product-card', { hasText: 'Roti Coklat QA' }).locator('button.btn-add').click();
      await page.selectOption('#metode_bayar', 'QRIS');
      const isReadonly = await page.locator('#jumlah_bayar').evaluate(el => el.readOnly);
      const qrisVal = await page.locator('#jumlah_bayar').inputValue();
      const s55 = await snap(page, 'TC-055', 'KASIR', 'POS-QRIS', 1, isReadonly && qrisVal === '10000' ? 'PASS' : 'FAIL');
      await Promise.all([
        page.waitForNavigation({ waitUntil: 'networkidle' }),
        page.click('button.btn-payment'),
      ]);
      const st55 = isReadonly && qrisVal === '10000' && page.url().includes('/struk') ? 'PASS' : 'FAIL';
      record('TC-055', 'Transaksi Kasir Offline', st55, `QRIS readOnly=${isReadonly}, nominal=${qrisVal}, redirect=${page.url()}`, [s55]);

      page.off('dialog', dialogHandler);
    }

    // TC-062 (Regression: /admin/penjualan with null user online order!)
    {
      const histResp = await page.goto(`${BASE_URL}/admin/penjualan`, { waitUntil: 'networkidle' });
      const histStatus = histResp.status();
      const histBody = await page.textContent('body');
      const st62 = histStatus === 200 && !histBody.includes('Attempt to read property') ? 'PASS' : 'FAIL';
      const s62 = await snap(page, 'TC-062', 'ADMIN', 'SALES-NULL-USER', 2, st62);
      record('TC-062', 'Riwayat, Detail, dan Struk Penjualan', st62, `GET /admin/penjualan saat ada pesanan online mengembalikan HTTP ${histStatus}`, [s62]);
    }

    // TC-066, TC-068, TC-070, TC-074, TC-075, TC-071: Online Orders Admin + E2E
    {
      await page.goto(`${BASE_URL}/admin/pesanan-online`, { waitUntil: 'networkidle' });
      const ordBody = await page.textContent('body');
      const st66 = ordBody.includes('Pelanggan E2E') && ordBody.includes('Menunggu Verifikasi') ? 'PASS' : 'FAIL';
      const s66 = await snap(page, 'TC-066', 'ADMIN', 'ONLINE-ORDERS', 2, st66);
      record('TC-066', 'Notifikasi Pesanan Online', st66, `Pesanan Pelanggan E2E tampil di halaman notifikasi`, [s66]);

      // TC-068: Payment proof endpoint
      const proofHref = await page.locator('.order-card', { hasText: 'Pelanggan E2E' }).locator('a.proof').getAttribute('href');
      const proofResp = await page.request.get(proofHref);
      const proofCt = proofResp.headers()['content-type'] || '';
      const st68 = proofResp.status() === 200 && proofCt.startsWith('image/') ? 'PASS' : 'FAIL';
      // Also render proof in browser tab to snap
      const proofPage = await page.context().newPage();
      await proofPage.goto(proofHref, { waitUntil: 'networkidle' });
      const s68 = await snap(proofPage, 'TC-068', 'ADMIN', 'ORDER-PROOF', 1, st68);
      await proofPage.close();
      record('TC-068', 'Notifikasi Pesanan Online', st68, `Proof URL HTTP ${proofResp.status()}, Content-Type=${proofCt}`, [s68]);

      // TC-070 & TC-074: Verify order + check flash banner
      const acceptConfirm = async (d) => await d.accept();
      page.on('dialog', acceptConfirm);

      const targetCard = page.locator('.order-card', { hasText: 'Pelanggan E2E' });
      await Promise.all([
        page.waitForNavigation({ waitUntil: 'networkidle' }),
        targetCard.locator('button:has-text("Verifikasi Pembayaran")').click(),
      ]);
      const afterVerifyTxt = await page.textContent('body');
      const st70 = afterVerifyTxt.includes('Pesanan sudah diproses: Terverifikasi') ? 'PASS' : 'FAIL';
      const s70 = await snap(page, 'TC-070', 'ADMIN', 'ORDER-VERIFY', 2, st70);
      record('TC-070', 'Verifikasi dan Penolakan Pembayaran', st70, `Status berubah menjadi Terverifikasi`, [s70]);

      const hasFlashBanner = afterVerifyTxt.includes('Pembayaran pesanan berhasil diverifikasi.');
      const st74 = hasFlashBanner ? 'PASS' : 'FAIL';
      const s74 = await snap(page, 'TC-074', 'ADMIN', 'ORDER-FLASH', 2, st74);
      record('TC-074', 'Verifikasi dan Penolakan Pembayaran', st74, `Flash banner "Pembayaran pesanan berhasil diverifikasi." tampil=${hasFlashBanner}`, [s74]);

      page.off('dialog', acceptConfirm);

      // TC-075 + TC-071: Full cycle Guest buys all stock of Roti Terbatas QA (2) -> vanishes -> Admin rejects -> returns
      const guestCtx2 = await browser.newContext({ viewport: { width: 1280, height: 720 } });
      const gPage = await guestCtx2.newPage();
      await gPage.goto(`${BASE_URL}/pesan`, { waitUntil: 'networkidle' });
      const limCard = gPage.locator('article.product', { hasText: 'Roti Terbatas QA' });
      await limCard.locator('input[name="jumlah"]').fill('2');
      await Promise.all([
        gPage.waitForNavigation({ waitUntil: 'networkidle' }),
        limCard.locator('button[type="submit"]').click(),
      ]);
      await Promise.all([
        gPage.waitForNavigation({ waitUntil: 'networkidle' }),
        gPage.click('a.checkout'),
      ]);
      await gPage.fill('input[name="nama_pelanggan"]', 'Pelanggan Tolak E2E');
      await gPage.fill('input[name="no_telepon"]', '085566778899');
      await gPage.fill('textarea[name="alamat"]', 'Jl. Uji Tolak');
      await gPage.setInputFiles('input[name="bukti_transfer"]', SAMPLE_PNG_PATH);
      await Promise.all([
        gPage.waitForNavigation({ waitUntil: 'networkidle' }),
        gPage.click('button[type="submit"]'),
      ]);
      const catAfterDepleted = await gPage.textContent('body');
      const hiddenWhilePending = !catAfterDepleted.includes('Roti Terbatas QA');
      const s75a = await snap(gPage, 'TC-075', 'E2E', 'ONLINE-CYCLE', 1, hiddenWhilePending ? 'PASS' : 'FAIL');

      // Admin rejects order
      await page.reload({ waitUntil: 'networkidle' });
      page.on('dialog', acceptConfirm);
      const rejectCard = page.locator('.order-card', { hasText: 'Pelanggan Tolak E2E' });
      await Promise.all([
        page.waitForNavigation({ waitUntil: 'networkidle' }),
        rejectCard.locator('button:has-text("Tolak Pesanan")').click(),
      ]);
      page.off('dialog', acceptConfirm);
      const afterRejectTxt = await page.textContent('body');
      const st71 = afterRejectTxt.includes('Pesanan sudah diproses: Ditolak') ? 'PASS' : 'FAIL';
      const s71 = await snap(page, 'TC-071', 'ADMIN', 'ORDER-REJECT', 2, st71);
      record('TC-071', 'Verifikasi dan Penolakan Pembayaran', st71, `Order Pelanggan Tolak E2E berubah menjadi Ditolak`, [s71]);

      await gPage.goto(`${BASE_URL}/pesan`, { waitUntil: 'networkidle' });
      const catAfterReject = await gPage.textContent('body');
      const restoredInCatalog = catAfterReject.includes('Roti Terbatas QA') && catAfterReject.includes('Stok tersedia: 2');
      const st75 = hiddenWhilePending && restoredInCatalog ? 'PASS' : 'FAIL';
      const s75b = await snap(gPage, 'TC-075', 'E2E', 'ONLINE-CYCLE', 3, st75);
      record('TC-075', 'Verifikasi dan Penolakan Pembayaran', st75, `Hilang saat stok 0=${hiddenWhilePending}, muncul kembali stok 2 setelah ditolak=${restoredInCatalog}`, [s75a, s75b]);
      await guestCtx2.close();
    }

    // TC-077: Admin Sales Report filter regression
    {
      await page.goto(`${BASE_URL}/admin/laporan-penjualan`, { waitUntil: 'networkidle' });
      const todayStr = new Date().toISOString().slice(0, 10);
      await page.fill('#tanggal_mulai', todayStr);
      await page.fill('#tanggal_akhir', todayStr);
      const [filterResp] = await Promise.all([
        page.waitForResponse(r => r.request().isNavigationRequest()),
        page.click('button:has-text("Terapkan Filter")'),
      ]);
      await page.waitForLoadState('networkidle');
      const st77 = filterResp.status() === 200 && page.url().includes('/admin/laporan-penjualan') ? 'PASS' : 'FAIL';
      const s77 = await snap(page, 'TC-077', 'ADMIN', 'REPORTS-FILTER', 3, st77);
      record('TC-077', 'Laporan Penjualan', st77, `Submit filter oleh Admin mengarah ke ${page.url()} dengan HTTP ${filterResp.status()}`, [s77]);
    }

    // TC-093: Store profile sync check
    {
      await page.goto(`${BASE_URL}/`, { waitUntil: 'networkidle' });
      await logout(page);
      await page.goto(`${BASE_URL}/`, { waitUntil: 'networkidle' });
      const landingTxt = await page.textContent('body');
      const hasUpdatedStore = landingTxt.includes('Modern Bakery Teruji') || landingTxt.includes('Jl. Pengujian No. 88');
      const st93 = hasUpdatedStore ? 'PASS' : 'FAIL';
      const s93 = await snap(page, 'TC-093', 'ALL', 'STORE-PROFILE-SYNC', 1, st93);
      record('TC-093', 'Profil Toko dan Manajemen Pengguna', st93, `Perubahan profil toko di DB (Modern Bakery Teruji) tampil di landing page=${hasUpdatedStore} (landing masih hardcode Menganti, Gresik)`, [s93]);
    }

    await guestCtx.close();
  } finally {
    await browser.close();
  }

  fs.writeFileSync(RESULTS_PATH, JSON.stringify({
    executed_at: new Date().toISOString(),
    base_url: BASE_URL,
    total_e2e_cases: results.length,
    passed: results.filter(r => r.status === 'PASS').length,
    failed: results.filter(r => r.status === 'FAIL').length,
    console_errors: consoleErrors,
    network_5xx_errors: networkErrors,
    results,
  }, null, 2));

  console.log(`\nE2E Done: ${results.length} cases | PASS: ${results.filter(r => r.status === 'PASS').length} | FAIL: ${results.filter(r => r.status === 'FAIL').length}`);
  console.log(`Console errors: ${consoleErrors.length}, Network 5xx: ${networkErrors.length}`);
})();
