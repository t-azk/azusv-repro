<script setup>
import { computed, useAttrs } from 'vue';
import DisplayValue from './DisplayValue.vue';
defineOptions({ inheritAttrs: false });
defineProps({ modelValue: { type: [String, Number], default: '' }, readonly: Boolean });
const attrs = useAttrs();
const displayType = computed(() => attrs.type === 'datetime-local' ? 'datetime' : attrs.type === 'date' ? 'date' : 'text');
</script>
<template>
  <DisplayValue v-if="readonly" :model-value="modelValue" v-bind="$attrs" :type="displayType" />
  <input v-else v-bind="$attrs" :value="modelValue" />
</template>
