import { afterEach, beforeEach, vi } from 'vitest';
// 開発時の「Failed to resolve component」警告をテストの失敗にする
let unresolved;
beforeEach(() => {
  unresolved = [];
  vi.spyOn(console, 'warn').mockImplementation((msg) => {
    if (String(msg).includes('Failed to resolve component')) unresolved.push(String(msg).split('\n')[0]);
  });
});
afterEach(() => {
  vi.restoreAllMocks();
  if (unresolved.length) throw new Error('未解決の部品がある:\n' + unresolved.join('\n'));
});
