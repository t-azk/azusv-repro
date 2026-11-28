<script setup>
import { computed } from 'vue';
const props = defineProps({
  modelValue: { type: [String, Number], default: '' },
  type: { type: String, default: 'text' }, // 'text' | 'date' | 'datetime'
});
const text = computed(() => {
  const v = String(props.modelValue ?? '');
  if (v === '') return '---';
  if (props.type === 'date') return v.slice(0, 10).replaceAll('-', '/');
  if (props.type === 'datetime') return v.slice(0, 10).replaceAll('-', '/') + ' ' + v.slice(11, 16);
  return v;
});
</script>
<template>
  <span class="display">{{ text }}</span>
</template>
