import { describe, test, expect, beforeAll } from 'vitest'
// helpers.js が Vuetify の CSS を読み込む。アプリと同じく、部品の CSS より先に読み込ませる
import { by, show, css, addLayersCss } from './helpers.js'
import BroadRule from '../src/components/BroadRule.vue'

let wrapper
beforeAll(() => {
  addLayersCss()
  wrapper = show(BroadRule)
})

describe('直す前: 広い規則やリセットに、ユーティリティで例外を付けている', () => {
  test('.detail p { margin: 0 } の中の <p class="mb-4">: 3 系は 16px、4 系は 0px', () => {
    expect(css(wrapper, 'para', 'margin-bottom')).toBe(by('16px', '0px'))
  })
  test('ul { padding: 0 } と <ul class="pa-4">: 3 系は 16px、4 系は 0px', () => {
    expect(css(wrapper, 'list', 'padding-left')).toBe(by('16px', '0px'))
  })
})
