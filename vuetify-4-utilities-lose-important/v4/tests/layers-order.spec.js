import { describe, test, expect } from 'vitest'
// helpers.js が Vuetify の CSS を読み込む。このファイルでは layers.css を先頭に入れない
import { by, show, css, layersCss } from './helpers.js'
import BroadRuleLayered from '../src/components/BroadRuleLayered.vue'
import LayeredVsUnlayered from '../src/components/LayeredVsUnlayered.vue'

describe('レイヤーの順番の宣言を Vuetify の CSS より後に置いた', () => {
  test('直した後の部品でも、3 系は 16px、4 系は 0px（順番は最初に出てきた宣言で決まる）', () => {
    const layers = document.createElement('style')
    layers.textContent = layersCss
    document.head.append(layers)
    expect(css(show(BroadRuleLayered), 'para', 'margin-bottom')).toBe(by('16px', '0px'))
  })
})

describe('レイヤーに入れた自分の規則と、入れていない自分の規則', () => {
  test('@layer my-app-base { .note.strong-note { margin-top: 3px } } と p { margin-top: 7px }: どちらも 7px', () => {
    expect(css(show(LayeredVsUnlayered), 'note', 'margin-top')).toBe('7px')
  })
})
