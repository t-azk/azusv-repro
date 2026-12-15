<script setup>
import { defineAsyncComponent } from 'vue'
import ScopedBox from './components/ScopedBox.vue'
import ScopedBoxFixed from './components/ScopedBoxFixed.vue'
import OtherCases from './components/OtherCases.vue'

// 直す前と直した後は同じセレクタを使うので、同じページには出さない。URL に ?fixed を付けると直した後を出す
const fixed = new URLSearchParams(location.search).has('fixed')
const BroadRule = defineAsyncComponent(() =>
  fixed ? import('./components/BroadRuleLayered.vue') : import('./components/BroadRule.vue'),
)
</script>

<template>
  <v-app>
    <v-main>
      <BroadRule />
      <ScopedBox />
      <ScopedBoxFixed />
      <OtherCases />
    </v-main>
  </v-app>
</template>
