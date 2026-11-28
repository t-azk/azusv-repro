import { it, expect } from 'vitest';
import { mount } from '@vue/test-utils';
import DisplayValue from '../src/DisplayValue.vue';
import TextField from '../src/TextField.vue';
import TextFieldFixed from '../src/TextFieldFixed.vue';

const mountReadonly = (Comp) =>
  mount(Comp, { props: { modelValue: '2026-07-28T19:04', readonly: true }, attrs: { type: 'datetime-local' } });

it('直す前: フォールスルーの type="datetime-local" が子の prop に入り、整形されない', () => {
  const w = mountReadonly(TextField);
  expect(w.findComponent(DisplayValue).props('type')).toBe('datetime-local');
  expect(w.text()).toBe('2026-07-28T19:04');
});

it('直した後（inheritAttrs: false）: 読み替え後の type が届き、整形される', () => {
  const w = mountReadonly(TextFieldFixed);
  expect(w.findComponent(DisplayValue).props('type')).toBe('datetime');
  expect(w.text()).toBe('2026/07/28 19:04');
});
