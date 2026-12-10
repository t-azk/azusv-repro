// ビルド出力（dist/）のソースマップから、バンドルに入ったパッケージを数え、npm audit の検出と突き合わせる。
// 使い方: npm run build && node count-bundled.mjs
import { readdirSync, readFileSync } from 'node:fs';
import { execFileSync } from 'node:child_process';

const dir = 'dist/assets';
const bundled = new Set();
for (const f of readdirSync(dir).filter((n) => n.endsWith('.js.map'))) {
  const { sources } = JSON.parse(readFileSync(`${dir}/${f}`, 'utf8'));
  for (const s of sources) {
    // 最後の node_modules/ の直後をパッケージ名にする（入れ子の node_modules や scoped パッケージに対応）
    const m = s.match(/.*node_modules\/((?:@[^/]+\/)?[^/]+)/);
    if (m) bundled.add(m[1]);
  }
}

let audit;
try {
  execFileSync('npm', ['audit', '--json'], { stdio: ['ignore', 'pipe', 'inherit'] });
  audit = {};
} catch (e) {
  // 検出があると npm audit は終了コード 1。それ以外（通信失敗など）はそのまま落とす
  if (e.status !== 1 || !e.stdout) throw e;
  const r = JSON.parse(e.stdout.toString());
  if (!r.vulnerabilities) throw new Error(`npm audit failed: ${JSON.stringify(r.error ?? r)}`);
  audit = r.vulnerabilities;
}

console.log(`バンドルに入ったパッケージ: ${bundled.size}`);
for (const p of [...bundled].sort()) console.log(`  ${p}`);
console.log(`npm audit の検出: ${Object.keys(audit).length} パッケージ`);
for (const [name, v] of Object.entries(audit)) {
  // via にオブジェクトがあれば自分の勧告、文字列だけなら脆弱なパッケージに依存しているだけ
  const own = v.via.some((x) => typeof x === 'object') ? '勧告あり' : '依存経由';
  const reach = bundled.has(name) ? '→ バンドルに入る（利用者に届く）' : '→ 入らない（ビルド時・テスト時だけ）';
  console.log(`  ${name.padEnd(10)} ${v.severity.padEnd(9)} ${own}  ${reach}`);
}
