import { mount } from '@vue/test-utils'
import { version } from 'vuetify'
import vuetify from '../src/plugins/vuetify.js'
import layersCss from '../public/layers.css?raw'

export { layersCss }

// 期待値は版ごとに違う。v3/ と v4/ でテストは同じで、入っている vuetify の版で分ける
const v4 = version.startsWith('4.')
export const by = (v3Value, v4Value) => (v4 ? v4Value : v3Value)

export const show = (c) => mount(c, { attachTo: document.body, global: { plugins: [vuetify] } })

export const css = (wrapper, key, prop) => {
  const value = getComputedStyle(wrapper.find(`[data-test="${key}"]`).element).getPropertyValue(prop)
  console.log(`vuetify ${version}  ${key}  ${prop}: ${value}`)
  return value
}

// index.html の <link rel="stylesheet" href="/layers.css"> の代わり。Vuetify の CSS より前に順番を宣言する
export const addLayersCss = () => {
  const layers = document.createElement('style')
  layers.textContent = layersCss
  document.head.prepend(layers)
}
