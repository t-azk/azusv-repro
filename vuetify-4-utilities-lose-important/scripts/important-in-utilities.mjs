// ビルドした CSS を波括弧でたどり、@layer vuetify-utilities… の中で !important を持つ規則のセレクタを出す
import { readdirSync, readFileSync } from 'node:fs'
const dir = `${process.argv[2]}/dist/assets`
const cssText = readdirSync(dir).filter((f) => f.endsWith('.css')).map((f) => readFileSync(`${dir}/${f}`, 'utf8')).join('\n')
const stack = []; const found = new Set(); let head = ''; let body = ''
for (const ch of cssText) {
  if (ch === '{') { stack.push(head.trim()); head = ''; body = '' }
  else if (ch === '}') {
    const selector = stack.pop()
    if (body.includes('!important') && stack.some((s) => s.startsWith('@layer vuetify-utilities'))) found.add(selector)
    head = ''; body = ''
  } else { head += ch; body += ch }
}
const names = [...found].map((s) => s.replace(/-(sm|md|lg|xl|xxl)-and-(up|down)|-(xs|sm|md|lg|xl|xxl)$/g, '-*'))
console.log(found.size === 0 ? '  （無し）' : `  ${found.size} 個: ${[...new Set(names)].join(' ')}`)
