import { it, expect } from 'vitest';
import { mount } from '@vue/test-utils';
import { createVuetify } from 'vuetify';
import { VBtn } from 'vuetify/components';
import App from '../src/App.vue';
it('probe', () => {
  const w = mount(App, { global: { plugins: [createVuetify()] }, attachTo: document.body });
  const byDefined = [...document.querySelectorAll(':not(:defined)')].map((e) => e.tagName);
  const byHyphen = [...document.querySelectorAll('*')].filter((e) => e.tagName.includes('-') && !customElements.get(e.tagName.toLowerCase())).map((e) => e.tagName);
  console.log('NOT_DEFINED:', JSON.stringify(byDefined), 'HYPHEN:', JSON.stringify(byHyphen), 'HTML_MATCH:', /<v-[a-z]/.test(w.html()));
  w.unmount();
  const w2 = mount(App, { global: { plugins: [createVuetify({ components: { VBtn } })] } });
  console.log('GLOBAL_REG_STRING_TAG:', w2.find('#dynamic-string').element.tagName);
});
