import { it } from 'vitest';
import { mount } from '@vue/test-utils';
import { createVuetify } from 'vuetify';
import App from '../src/App.vue';
it('本番と同じ登録（部品を全登録しない）で描画できる', () => {
  mount(App, { global: { plugins: [createVuetify()] } });
});
