// ビルドしたアプリ（vite build → vite preview）を実際の Chromium で開き、計算後の値を取る。
// 使い方: v3 か v4 の中で  npm run build && node ../scripts/measure-built.mjs
import { createRequire } from 'node:module'

const require = createRequire(`${process.cwd()}/`)
const { chromium } = require('playwright')
const { preview } = await import(require.resolve('vite'))
const { version } = require('vuetify/package.json')

const server = await preview({ preview: { port: 4179, strictPort: true }, logLevel: 'silent' })
const browser = await chromium.launch()

const measure = async (path) => {
  const page = await browser.newPage()
  await page.goto(`http://localhost:4179${path}`)
  await page.waitForSelector('[data-test="para"]')
  const values = await page.evaluate(() => {
    const get = (key, prop) => getComputedStyle(document.querySelector(`[data-test="${key}"]`)).getPropertyValue(prop)
    const first = document.head.querySelector('link[rel="stylesheet"], style')
    return {
      first: first.getAttribute('href') ?? '(style)',
      para: get('para', 'margin-bottom'),
      list: get('list', 'padding-left'),
    }
  })
  await page.close()
  return values
}

for (const [label, path] of [['直す前（/）', '/'], ['直した後（/?fixed）', '/?fixed']]) {
  const v = await measure(path)
  console.log(`vuetify ${version}  ${label}  head の最初のスタイル: ${v.first}  <p class="mb-4"> margin-bottom: ${v.para}  <ul class="pa-4"> padding-left: ${v.list}`)
}

await browser.close()
await new Promise((resolve) => server.httpServer.close(resolve))
