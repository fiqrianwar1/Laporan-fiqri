// Dokumentasi README: rincian pekerjaan laporan harian yang sudah dibuka,
// supaya tombol Edit / Hapus tiap pekerjaan ikut terlihat di README.
// Jalankan: node scripts/ambil-screenshot-rincian.mjs

import { chromium } from 'playwright'

const BASE = process.env.APP_BASE_URL ?? 'http://laporan-fiqri.test'
const OUT = 'docs/screenshots'

const browser = await chromium.launch()
const page = await browser.newPage({ viewport: { width: 1500, height: 940 } })

await page.goto(`${BASE}/login`, { waitUntil: 'networkidle' })
await page.fill('input[name="email"]', 'tinter@warnatanjungjaya.com')
await page.fill('input[name="password"]', 'password')
await Promise.all([
  page.waitForURL((u) => !u.pathname.includes('login'), { timeout: 30000 }),
  page.click('button[type="submit"]'),
])

await page.goto(`${BASE}/laporan-harian`, { waitUntil: 'networkidle' })

// Tanggal dengan 3 pekerjaan: ukurannya pas, tidak terlalu panjang.
const tanggal = page.locator('summary', { hasText: 'Buka rincian pekerjaan (3)' }).first()
await tanggal.click()
await page.waitForTimeout(800)

const blok = tanggal.locator('xpath=ancestor::div[contains(@class,"bg-white")][1]')
await blok.scrollIntoViewIfNeeded()
await page.waitForTimeout(500)
await blok.screenshot({ path: `${OUT}/laporan-harian-rincian.png` })
console.log(`✓ ${OUT}/laporan-harian-rincian.png`)

await browser.close()
