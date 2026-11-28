<script setup>
import { computed, useAttrs } from 'vue';
defineOptions({ inheritAttrs: false });
import DisplayValue from './DisplayValue.vue';
defineProps({ modelValue: { type: [String, Number], default: '' }, readonly: Boolean });
const attrs = useAttrs();
const displayType = computed(() => {
  if (attrs.type === 'datetime-local') return 'datetime';
  if (attrs.type === 'date') return 'date';
  return 'text';
});
</script>
<template>
  <DisplayValue v-if="readonly" :model-value="modelValue" :type="displayType" :class="$attrs.class" :style="$attrs.style" />
  <input v-else v-bind="$attrs" :value="modelValue" />
</template>
