<template>
  <div>
    <div class="detail">
      <p class="mb-4" data-test="para">段落の下だけ余白を空けたい</p>
    </div>
    <ul class="pa-4" data-test="list"><li>棚 A</li></ul>
  </div>
</template>

<!-- 直した後。自分の規則をレイヤーに入れた。レイヤーの順番は public/layers.css -->
<style>
@layer my-app-base {
  .detail p { margin: 0; }
  ul { padding: 0; }
}
</style>
