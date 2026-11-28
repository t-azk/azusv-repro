<script setup>
import { VChip } from 'vuetify/components/VChip';
const byName = 'v-btn';        // 文字列で指定（このファイルで v-btn を静的には使っていない）
const byObject = VChip;        // import した部品そのもの
</script>
<template>
  <v-card id="static">static v-card</v-card>
  <component :is="byName" id="dynamic-string">dynamic (string)</component>
  <component :is="byObject" id="dynamic-object">dynamic (object)</component>
</template>
