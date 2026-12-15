<template>
  <div>
    <div class="detail">
      <p class="mb-4" data-test="para">段落の下だけ余白を空けたい</p>
    </div>
    <ul class="pa-4" data-test="list"><li>棚 A</li></ul>
  </div>
</template>

<!-- 直す前。広い規則と要素名だけの規則（リセット）に、ユーティリティで例外を付けている -->
<style>
.detail p { margin: 0; }
ul { padding: 0; }
</style>
