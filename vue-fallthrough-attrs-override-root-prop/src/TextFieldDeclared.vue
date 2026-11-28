<script setup>
import { computed } from 'vue';
import DisplayValue from './DisplayValue.vue';
const props = defineProps({ modelValue: { type: [String, Number], default: '' }, readonly: Boolean, type: { type: String, default: 'text' } });
const displayType = computed(() => {
  if (props.type === 'datetime-local') return 'datetime';
  if (props.type === 'date') return 'date';
  return 'text';
});
</script>
<template>
  <DisplayValue v-if="readonly" :model-value="modelValue" :type="displayType" />
  <input v-else v-bind="$attrs" :type="type" :value="modelValue" />
</template>
