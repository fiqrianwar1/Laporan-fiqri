// QA read-only: membuka semua halaman utama sebagai tinter & manajer,
// memastikan tidak ada error server / console / request gagal, lalu memeriksa
// tombol Edit/Hapus di rincian laporan harian (desktop + HP).
// Tidak ada form yang disubmit, jadi data tidak berubah.
// Jalankan: node scripts/qa-rincian.mjs
import { chromium } from 'playwright'

const BASE = process.env.APP_BASE_URL ?? 'http://laporan-fiqri.test'
const AKUN = {
    tinter: ['tinter@warnatanjungjaya.com', 'password'],
    manajer: ['manajer@warnatanjungjaya.com', 'password'],
}

const browser = await chromium.launch()
let gagal = 0
const catat = (ok, pesan) => {
    if (!ok) gagal++
    console.log(`${ok ? '✓' : '✗'} ${pesan}`)
}

async function masuk(role, viewport) {
    const page = await browser.newPage({ viewport })
    const masalah = []
    page.on('console', (m) => m.type() === 'error' && masalah.push(`console: ${m.text()}`))
    page.on('pageerror', (e) => masalah.push(`js: ${e.message}`))
    page.on('response', (r) => r.status() >= 400 && masalah.push(`http ${r.status()}: ${r.url()}`))

    await page.goto(`${BASE}/login`, { waitUntil: 'networkidle' })
    await page.fill('input[name="email"]', AKUN[role][0])
    await page.fill('input[name="password"]', AKUN[role][1])
    await Promise.all([
        page.waitForURL((u) => !u.pathname.includes('login'), { timeout: 30000 }),
        page.click('button[type="submit"]'),
    ])
    return { page, masalah }
}

async function buka(page, path, label, masalah) {
    const res = await page.goto(`${BASE}${path}`, { waitUntil: 'networkidle' })
    const teks = (await page.locator('body').innerText()).slice(0, 400)
    catat(res.status() === 200, `${label} → ${res.status()}`)
    catat(!/Whoops|Server Error|Exception/i.test(teks), `${label} tanpa halaman error`)
    catat(masalah.length === 0, `${label} tanpa console/request gagal${masalah.length ? ` (${masalah.slice(0, 3).join(' | ')})` : ''}`)
    masalah.length = 0
    return res
}

// ---------- Desktop: tinter ----------
console.log(`\n== Desktop 1500x940 (tinter) — ${BASE} ==`)
{
    const { page, masalah } = await masuk('tinter', { width: 1500, height: 940 })
    for (const [path, label] of [
        ['/dashboard', 'Dashboard'],
        ['/laporan-oplosan', 'Laporan Oplosan'],
        ['/riwayat-order', 'Riwayat Order'],
        ['/laporan-harian', 'Laporan Harian'],
        ['/surat-jalan', 'Surat Jalan'],
    ]) await buka(page, path, label, masalah)

    await page.goto(`${BASE}/laporan-harian`, { waitUntil: 'networkidle' })

    const ringkas = page.locator('summary', { hasText: 'Buka rincian pekerjaan' })
    catat((await ringkas.count()) > 0, `ada ${await ringkas.count()} tanggal dengan tombol rincian`)

    const tanggal = page.locator('summary', { hasText: 'Buka rincian pekerjaan (3)' }).first()
    await tanggal.click()
    await page.waitForTimeout(400)

    const blok = tanggal.locator('xpath=ancestor::div[contains(@class,"bg-white")][1]')
    catat(await blok.locator('table').isVisible(), 'tabel rincian pekerjaan tampil setelah dibuka')
    catat(/Tutup rincian/.test(await tanggal.innerText()), 'label tombol berubah jadi "Tutup rincian"')

    const barisCount = await blok.locator('tbody tr').count()
    catat(barisCount === 3, `tabel memuat ${barisCount} baris pekerjaan (harus 3)`)
    catat((await blok.locator('tbody .pill').count()) === barisCount, 'tiap baris punya penanda matching warna')

    const edit = blok.locator('tbody a:has-text("Edit")')
    const hapus = blok.locator('tbody button:has-text("Hapus")')
    catat((await edit.count()) === barisCount, `${await edit.count()} tombol Edit (harus ${barisCount})`)
    catat((await hapus.count()) === barisCount, `${await hapus.count()} tombol Hapus (harus ${barisCount})`)

    // Tombol tidak terpotong: kotaknya cukup untuk teks "Edit" & "Hapus".
    for (const [sel, kata] of [['tbody a:has-text("Edit")', 'Edit'], ['tbody button:has-text("Hapus")', 'Hapus']]) {
        const el = blok.locator(sel).first()
        const box = await el.boundingBox()
        const ok = box.width >= 55 && box.height >= 26
        catat(ok, `tombol ${kata} utuh (${Math.round(box.width)}x${Math.round(box.height)}px)`)
        const terlihat = await el.evaluate((n) => {
            const r = n.getBoundingClientRect()
            return r.top >= 0 && r.left >= 0 && r.right <= window.innerWidth && n.scrollWidth <= n.clientWidth + 1
        })
        catat(terlihat, `tombol ${kata} tidak terpotong / keluar layar`)
    }

    // Href Edit harus menuju halaman edit pekerjaan itu, bukan tanggal.
    const href = await edit.first().getAttribute('href')
    const res = await page.request.get(new URL(href, BASE).toString())
    catat(/\/laporan-harian\/\d+\/edit$/.test(href), `href Edit benar: ${href}`)
    catat(res.status() === 200, `halaman Edit terbuka → ${res.status()}`)
    masalah.length = 0

    // Tombol "+ Tambah" di header laporan harian mengarah ke form tambah.
    await page.goto(`${BASE}/laporan-harian`, { waitUntil: 'networkidle' })
    const tambah = page.locator('a:has-text("Tambah")').first()
    const hrefTambah = await tambah.getAttribute('href').catch(() => null)
    catat(!!hrefTambah && /laporan-harian\/create$/.test(hrefTambah), `tombol Tambah → ${hrefTambah}`)

    catat(masalah.length === 0, `console/request bersih${masalah.length ? `: ${masalah.slice(0, 3).join(' | ')}` : ''}`)
    await page.close()
}

// ---------- Desktop: manajer ----------
console.log('\n== Desktop 1500x940 (manajer) ==')
{
    const { page, masalah } = await masuk('manajer', { width: 1500, height: 940 })
    for (const [path, label] of [
        ['/dashboard', 'Dashboard Manajer'],
        ['/manajer/laporan-harian', 'Pantau Laporan Harian'],
        ['/manajer/surat-jalan', 'Pantau Surat Jalan'],
    ]) await buka(page, path, label, masalah)
    await page.close()
}

// ---------- HP ----------
console.log('\n== HP 390x844 (tinter) ==')
{
    const { page, masalah } = await masuk('tinter', { width: 390, height: 844 })
    for (const [path, label] of [
        ['/dashboard', 'Dashboard HP'],
        ['/laporan-harian', 'Laporan Harian HP'],
        ['/surat-jalan', 'Surat Jalan HP'],
    ]) await buka(page, path, label, masalah)

    await page.goto(`${BASE}/laporan-harian`, { waitUntil: 'networkidle' })
    const tanggal = page.locator('summary', { hasText: 'Buka rincian pekerjaan' }).first()
    await tanggal.click()
    await page.waitForTimeout(400)
    const blok = tanggal.locator('xpath=ancestor::div[contains(@class,"bg-white")][1]')
    catat(await blok.locator('table').isVisible(), 'tabel rincian tampil di HP')
    const edit = blok.locator('tbody a:has-text("Edit")').first()
    const box = await edit.boundingBox()
    catat(!!box && box.width >= 55 && box.height >= 26, `tombol Edit di HP utuh (${box ? `${Math.round(box.width)}x${Math.round(box.height)}px` : 'tidak ada'})`)
    catat(masalah.length === 0, `console/request bersih${masalah.length ? `: ${masalah.slice(0, 3).join(' | ')}` : ''}`)
    await page.close()
}

await browser.close()
console.log(gagal === 0 ? '\nSEMUA CEK LULUS' : `\n${gagal} CEK GAGAL`)
process.exit(gagal === 0 ? 0 : 1)
