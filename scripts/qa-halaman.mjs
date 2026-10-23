// QA read-only tambahan: membuka halaman form tambah/edit dan pratinjau PDF
// tiap modul. Tidak ada form yang disubmit, jadi data tidak berubah.
// Jalankan: node scripts/qa-halaman.mjs
import { chromium } from 'playwright'

const BASE = process.env.APP_BASE_URL ?? 'http://laporan-fiqri.test'
const browser = await chromium.launch()
const page = await browser.newPage({ viewport: { width: 1500, height: 940 } })
let gagal = 0
const masalah = []
page.on('console', (m) => m.type() === 'error' && masalah.push(`console: ${m.text()}`))
page.on('pageerror', (e) => masalah.push(`js: ${e.message}`))

await page.goto(`${BASE}/login`, { waitUntil: 'networkidle' })
await page.fill('input[name="email"]', 'tinter@warnatanjungjaya.com')
await page.fill('input[name="password"]', 'password')
await Promise.all([
    page.waitForURL((u) => !u.pathname.includes('login'), { timeout: 30000 }),
    page.click('button[type="submit"]'),
])

async function cek(path, label, tipe = 'teks') {
    await page.goto(`${BASE}${path}`, { waitUntil: 'networkidle' })
    const res = await page.waitForLoadState('load').then(() => page.evaluate(() => document.readyState))
    const info = await page.evaluate(() => ({
        url: location.href,
        judul: document.title,
        error: /Whoops|Server Error|Undefined variable|Exception/i.test(document.body.innerText),
    }))
    // Status HTTP diambil dari navigasi terakhir.
    const status = (await page.request.get(`${BASE}${path}`)).status()
    const ok = status === 200 && res === 'complete'
    if (!ok && tipe === 'teks') gagal++
    console.log(`${ok || tipe !== 'teks' ? '✓' : '✗'} ${label} → ${status} (${info.judul || 'tanpa judul'})`)
    if (tipe === 'teks' && info.error) {
        gagal++
        console.log(`✗ ${label} memuat halaman error`)
    }
    return info
}

console.log('== Form tambah ==')
for (const [path, label] of [
    ['/laporan-harian/create', 'Tambah Laporan Harian'],
    ['/laporan-oplosan/create', 'Tambah Laporan Oplosan'],
    ['/riwayat-order/create', 'Tambah Riwayat Order'],
    ['/surat-jalan/create', 'Tambah Surat Jalan'],
]) await cek(path, label)

console.log('\n== Halaman Edit (baris pertama tiap modul) ==')
// Ambil satu id per modul dari halaman edit laporan harian & href tabel daftar.
for (const [daftar, pola, label] of [
    ['/laporan-harian', /\/laporan-harian\/\d+\/edit/, 'Edit Laporan Harian'],
    ['/laporan-oplosan', /\/laporan-oplosan\/\d+\/edit/, 'Edit Laporan Oplosan'],
    ['/riwayat-order', /\/riwayat-order\/\d+\/edit/, 'Edit Riwayat Order'],
    ['/surat-jalan', /\/surat-jalan\/\d+\/edit/, 'Edit Surat Jalan'],
]) {
    await page.goto(`${BASE}${daftar}`, { waitUntil: 'networkidle' })
    const href = await page.evaluate((re) => {
        const r = new RegExp(re.source)
        for (const a of document.querySelectorAll('a[href]')) if (r.test(a.pathname)) return a.pathname
        return null
    }, { source: pola.source })
    if (!href) {
        console.log(`… ${label}: tidak ada tautan edit di halaman daftar (dilewati)`)
        continue
    }
    await cek(href, label)
}

console.log('\n== Pratinjau PDF ==')
for (const [path, label] of [
    ['/laporan-harian/preview/pdf/raw', 'PDF Laporan Harian'],
    ['/laporan-oplosan/preview/pdf/raw', 'PDF Laporan Oplosan'],
    ['/riwayat-order/preview/pdf/raw', 'PDF Riwayat Order'],
    ['/surat-jalan/preview/pdf/raw', 'PDF Surat Jalan'],
]) {
    const res = await page.request.get(`${BASE}${path}`)
    const tipe = res.headers()['content-type'] ?? ''
    const ok = res.status() === 200 && /pdf/.test(tipe)
    if (!ok) gagal++
    console.log(`${ok ? '✓' : '✗'} ${label} → ${res.status()} ${tipe.split(';')[0]} (${Math.round((await res.body()).length / 1024)} KB)`)
}

console.log(`\nConsole/JS error: ${masalah.length === 0 ? 'tidak ada' : masalah.join(' | ')}`)
if (masalah.length) gagal++
await browser.close()
console.log(gagal === 0 ? 'SEMUA CEK LULUS' : `${gagal} CEK GAGAL`)
process.exit(gagal === 0 ? 0 : 1)
