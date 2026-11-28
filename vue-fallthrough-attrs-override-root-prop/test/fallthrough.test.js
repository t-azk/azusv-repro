import { describe, it, expect, vi } from 'vitest';
import { mount } from '@vue/test-utils';
import DisplayValue from '../src/DisplayValue.vue';
import TextField from '../src/TextField.vue';
import TextFieldFixed from '../src/TextFieldFixed.vue';
import TextFieldDeclared from '../src/TextFieldDeclared.vue';

const cases = [
  ['datetime-local', '2026-07-28T19:04'],
  ['date', '2026-07-27'],
];
for (const [Comp, name] of [[TextField, 'TextField (broken)'], [TextFieldFixed, 'TextFieldFixed (inheritAttrs:false)'], [TextFieldDeclared, 'TextFieldDeclared (type を prop に宣言)']]) {
  describe(name, () => {
    for (const [type, value] of cases) {
      it(`type=${type}`, () => {
        const warn = vi.spyOn(console, 'warn').mockImplementation(() => {});
        const w = mount(Comp, { props: { modelValue: value, readonly: true }, attrs: { type, class: 'col-6' } });
        const child = w.findComponent(DisplayValue);
        console.log(`${name} type=${type}: html=${w.html()} / DisplayValue.props.type=${JSON.stringify(child.props('type'))} / warns=${warn.mock.calls.length}`);
        warn.mockRestore();
      });
    }
  });
}
