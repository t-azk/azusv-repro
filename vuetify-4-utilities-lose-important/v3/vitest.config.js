import { defineConfig, mergeConfig } from 'vitest/config'
import { playwright } from '@vitest/browser-playwright'
import viteConfig from './vite.config.js'

// 実際の Chromium で動かす（計算後のスタイルを見るため）
export default mergeConfig(viteConfig, defineConfig({
  // 初回の実行で Vite が依存を後から見つけてテストを読み込み直し、テストファイルの読み込みに失敗することがあるので、先に挙げておく
  optimizeDeps: {
    include: ['vue', 'vuetify', '@vue/test-utils', 'vuetify/components/VBtn', 'vuetify/components/VCard'],
  },
  test: {
    include: ['tests/**/*.spec.js'],
    browser: {
      enabled: true,
      provider: playwright(),
      headless: true,
      instances: [{ browser: 'chromium' }],
    },
  },
}))
