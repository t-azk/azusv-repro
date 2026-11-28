import { describe, it, expect, vi } from 'vitest';
import { mount } from '@vue/test-utils';
import { createVuetify } from 'vuetify';
import App from '../src/App.vue';

describe('vite-plugin-vuetify autoImport と <component :is>', () => {
  it('静的タグは本物の VCard、文字列の :is は未解決', () => {
    const warn = vi.spyOn(console, 'warn').mockImplementation(() => {});
    const w = mount(App, { global: { plugins: [createVuetify()] } });
    console.log('HTML:\n' + w.html());
    console.log('WARN:', warn.mock.calls.map((c) => c[0]).join('\n'));
    expect(w.find('#static').element.tagName).toBe('DIV');
    expect(w.find('#dynamic-object').element.tagName).toBe('SPAN');
    expect(w.find('#dynamic-string').element.tagName).toBe('V-BTN');
  });

  // 記事の「直ったことの確かめ方」のガード。この App は文字列の :is が残っているので赤になる（it.fails で赤を期待）
  it.fails('記事のガード: <v- で始まるタグが残っていないこと（この App では赤）', () => {
    const w = mount(App, { global: { plugins: [createVuetify()] } });
    expect(w.html()).not.toMatch(/<v-[a-z]/);
  });
});
