<template>
  <div>
    <!-- scoped でない自分の CSS と d-flex -->
    <div class="plain d-flex" data-test="plain">scoped でない style</div>
    <!-- Vuetify より前に読み込んだ自分の CSS と d-flex（規則はテストが head の先頭に入れる） -->
    <div class="early d-flex" data-test="early">先に読み込んだ CSS</div>

    <!-- ユーティリティで Vuetify の部品を上書きしている形 -->
    <v-btn class="px-8" data-test="btn">追加</v-btn>
    <v-card><v-card-text class="pa-0" data-test="card-text">メモ</v-card-text></v-card>

    <!-- 4 系でも !important が残っているユーティリティ -->
    <div class="mine pointer-events-none" data-test="pe">押せない</div>
    <div class="mine-important pointer-events-none" data-test="pe-important">押せない</div>
  </div>
</template>

<style>
.plain { display: block; }
.mine { pointer-events: auto; }
.mine-important { pointer-events: auto !important; }
</style>
