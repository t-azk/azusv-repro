import { describe, test, expect, beforeAll } from 'vitest'
// helpers.js が Vuetify の CSS を読み込む。アプリと同じく、部品の CSS より先に読み込ませる
import { by, show, css, addLayersCss } from './helpers.js'
import ScopedBox from '../src/components/ScopedBox.vue'
import ScopedBoxFixed from '../src/components/ScopedBoxFixed.vue'
import OtherCases from '../src/components/OtherCases.vue'

let other
beforeAll(() => {
  // Vuetify の CSS より前に読み込まれる自分の CSS
  const early = document.createElement('style')
  early.textContent = '.early { display: block; }'
  document.head.prepend(early)
  addLayersCss()
  other = show(OtherCases)
})

describe('同じ要素に、自分の CSS とユーティリティで矛盾する指定を書いている', () => {
  test('scoped の .box { display: block } と d-flex: 3 系は flex、4 系は block', () => {
    expect(css(show(ScopedBox), 'box', 'display')).toBe(by('flex', 'block'))
  })
  test('直した版（自分の宣言を消した）: どちらも flex', () => {
    expect(css(show(ScopedBoxFixed), 'box', 'display')).toBe('flex')
  })
  test('scoped でない .plain { display: block } と d-flex: 3 系は flex、4 系は block', () => {
    expect(css(other, 'plain', 'display')).toBe(by('flex', 'block'))
  })
  test('Vuetify より前に読み込んだ .early { display: block } と d-flex: 3 系は flex、4 系は block', () => {
    expect(css(other, 'early', 'display')).toBe(by('flex', 'block'))
  })
})

describe('変わらないもの', () => {
  test('<v-btn class="px-8">: どちらも 32px（ユーティリティは Vuetify の部品には勝つ）', () => {
    expect(css(other, 'btn', 'padding-left')).toBe('32px')
  })
  test('<v-card-text class="pa-0">: どちらも 0px', () => {
    expect(css(other, 'card-text', 'padding-top')).toBe('0px')
  })
  test('pointer-events-none は 4 系でも !important 付き: 自分の通常の宣言はどちらでも負ける', () => {
    expect(css(other, 'pe', 'pointer-events')).toBe('none')
  })
  test('自分の側も !important にすると: 3 系は後に読み込んだ自分が勝つ（auto）、4 系は負ける（none）', () => {
    expect(css(other, 'pe-important', 'pointer-events')).toBe(by('auto', 'none'))
  })
})
