# docker build --no-cache はキャッシュマウントも捨てる（再現）

記事: https://zenn.dev/t_azk/articles/docker-build-no-cache-clears-cache-mounts

`RUN --mount=type=cache,target=/cache` に時刻を書くだけの Dockerfile を、`--no-cache` で 2 回、レイヤーキャッシュだけ外した通常ビルド（`--build-arg BUST=<毎回違う値>`）で 2 回、最後にもう一度 `--no-cache`、の順にビルドします。`--no-cache` のたびにキャッシュマウントが空から始まり（MISS）、通常ビルドでは前回の時刻が残る（HIT）ことを見ます。

## 環境

Docker 29.4.2（Docker Desktop、WSL2）/ 既定ビルダーの BuildKit v0.29.0。古い版は docker-container ドライバで `moby/buildkit:v0.12.5` と `v0.20.2` を立てて試しました。Docker 以外は要りません。

## 使い方

```sh
./run.sh                           # 既定ビルダー。Dockerfile（mode 無しのキャッシュマウント）
./run.sh Dockerfile.mode           # mode=0755 付きのキャッシュマウント
./run-old-buildkit.sh v0.12.5      # 古い BuildKit を立ててほぼ同じ順（通常ビルドは 1 回）に流す（終わったらビルダーは消す）
./run-old-buildkit.sh v0.12.5 Dockerfile.mode
./clean.sh                         # 作ったイメージとキャッシュマウントを消す（他のキャッシュマウントも消えるので注意）
```

## 期待する出力（`results/2026-12-08.md` に全文）

```
== 1: --no-cache
#7 0.317 CACHE MISS: wrote 2026-12-08T05:33:32Z
== 2: --no-cache
#7 0.328 CACHE MISS: wrote 2026-12-08T05:33:34Z
== 3: --build-arg BUST=<時刻>-1（通常ビルド。レイヤーキャッシュだけ外す）
#7 0.290 CACHE HIT: 2026-12-08T05:33:34Z
== 4: --build-arg BUST=<時刻>-2（通常ビルド）
#7 0.297 CACHE HIT: 2026-12-08T05:33:34Z
== 5: --no-cache
#7 0.363 CACHE MISS: wrote 2026-12-08T05:33:40Z
```

| BuildKit | Dockerfile（mode 無し） | Dockerfile.mode（mode=0755） |
|---|---|---|
| v0.12.5 | `--no-cache` で毎回 MISS | `--no-cache` でも 2 回目は HIT（issue #5305 のバグ） |
| v0.20.2 | 毎回 MISS | 毎回 MISS |
| v0.29.0 | 毎回 MISS | 毎回 MISS |

- `--no-cache` を付けると、そのビルドが使うキャッシュマウントは始まる前に解放されます（BuildKit PR #1092、2019 年。v0.6.0 から）
- `mode`・`uid`・`gid` を付けたキャッシュマウントは、v0.16.0 より前では `--no-cache` でも残りました（issue #5305、PR #5306 で修正）
- 通常ビルドでレイヤーキャッシュだけが外れた場合（ARG を変える、スクリプトを変える）は、キャッシュマウントは残ります。これが公式ドキュメントの「Contents of the cache directories persists between builder invocations without invalidating the instruction cache」の意味です
- `docker buildx du --filter type=exec.cachemount` で、キャッシュマウントの記録が見えます。`--no-cache` の後は、同じキャッシュマウント（同じ id・同じ mode）の記録は新しい 1 つだけになります（mode 違いは別の記録として残ります）

## 注意

- `clean.sh` の `docker builder prune --filter type=exec.cachemount` は、この再現以外のキャッシュマウントも消します（イメージは消えません）
- `run-old-buildkit.sh` は `moby/buildkit:<版>` のイメージを pull します
