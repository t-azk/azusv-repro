import { describe, test, expect, beforeAll } from 'vitest'
import { mount } from '@vue/test-utils'
import vuetify from '../src/plugins/vuetify.js'
import BroadRuleLayered from '../src/components/BroadRuleLayered.vue'
import { show, css, addLayersCss } from './helpers.js'

beforeAll(() => {
  addLayersCss()
})

describe('直した後: 自分の規則をレイヤーに入れ、順番をユーティリティより前にした', () => {
  // 記事に載せた形（ヘルパーを使わずに書いたもの）
  test('段落の下の余白は 16px のまま', () => {
    const wrapper = mount(BroadRuleLayered, { attachTo: document.body, global: { plugins: [vuetify] } })
    const el = wrapper.find('[data-test="para"]').element
    expect(getComputedStyle(el).getPropertyValue('margin-bottom')).toBe('16px')
  })
  test('@layer my-app-base { ul { padding: 0 } } と <ul class="pa-4">: どちらも 16px', () => {
    expect(css(show(BroadRuleLayered), 'list', 'padding-left')).toBe('16px')
  })
})
