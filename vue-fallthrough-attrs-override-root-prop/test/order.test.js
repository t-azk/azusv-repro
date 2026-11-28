import { it } from 'vitest';
import { mount } from '@vue/test-utils';
import DisplayValue from '../src/DisplayValue.vue';
import A from '../src/OrderA.vue';
import B from '../src/OrderB.vue';
import C from '../src/OrderC.vue';
for (const [Comp, name] of [[A, 'A inheritAttrs 既定 + v-bind=$attrs の後に :type'], [B, 'B inheritAttrs:false + v-bind=$attrs の後に :type'], [C, 'C inheritAttrs:false + :type の後に v-bind=$attrs']]) {
  it(name, () => {
    const w = mount(Comp, { props: { modelValue: '2026-07-28T19:04', readonly: true }, attrs: { type: 'datetime-local' } });
    console.log(`${name}: ${w.html()} / props.type=${w.findComponent(DisplayValue).props('type')}`);
  });
}
