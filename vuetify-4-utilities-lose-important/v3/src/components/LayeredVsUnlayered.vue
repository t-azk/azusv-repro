<template>
  <p class="note strong-note" data-test="note">レイヤーに入れた規則と、入れていない規則</p>
</template>

<!-- レイヤーに入れた自分の規則は、詳細度が高くても、レイヤーに入れていない自分の規則に負ける -->
<style>
@layer my-app-base {
  .note.strong-note { margin-top: 3px; }
}
p { margin-top: 7px; }
</style>
