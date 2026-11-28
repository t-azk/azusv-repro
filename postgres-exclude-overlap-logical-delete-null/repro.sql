-- PostgreSQL の EXCLUDE 制約に deleted_at WITH = を足すと、生きている行どうしの期間の重複が通ってしまう
-- https://zenn.dev/t_azk/articles/postgres-exclude-overlap-logical-delete-null
-- postgres（スーパーユーザー）で、空のデータベースに流す
\set ON_ERROR_STOP off

\echo '=== 1. 表と制約。btree_gist を入れる前は integer WITH = が張れない（エラーが正しい）'
CREATE TABLE org_units (
  id           serial PRIMARY KEY,
  unit_id      integer NOT NULL,     -- 組織 ID。改名などで同じ ID の行が複数ある
  name         text    NOT NULL,
  valid_during tsrange NOT NULL,     -- 適用期間
  deleted_at   timestamp             -- 論理削除。NULL なら生きている
);
ALTER TABLE org_units ADD CONSTRAINT org_units_no_overlap
  EXCLUDE USING gist (unit_id WITH =, valid_during WITH &&);
CREATE EXTENSION IF NOT EXISTS btree_gist;
ALTER TABLE org_units ADD CONSTRAINT org_units_no_overlap
  EXCLUDE USING gist (unit_id WITH =, valid_during WITH &&);

\echo '=== 2. 同じ ID で期間が重なる INSERT は止まる（エラーが正しい）'
INSERT INTO org_units (unit_id, name, valid_during) VALUES (1, '第一部', '[2024-04-01,2025-04-01)');
INSERT INTO org_units (unit_id, name, valid_during) VALUES (1, '第一部', '[2025-01-01,)');

\echo '=== 3. 論理削除してから同じ ID を登録し直すと、削除済みの行と重なって止まる（困りごと）'
UPDATE org_units SET deleted_at = now() WHERE unit_id = 1;
INSERT INTO org_units (unit_id, name, valid_during) VALUES (1, '第一部', '[2024-04-01,)');

\echo '=== 4. 症状: deleted_at WITH = を足すと、生きている行どうしの重複が通る（NULL = NULL は TRUE にならない）'
ALTER TABLE org_units DROP CONSTRAINT org_units_no_overlap;
ALTER TABLE org_units ADD CONSTRAINT org_units_no_overlap
  EXCLUDE USING gist (unit_id WITH =, deleted_at WITH =, valid_during WITH &&);
INSERT INTO org_units (unit_id, name, valid_during) VALUES (1, '第一部', '[2024-04-01,)');
INSERT INTO org_units (unit_id, name, valid_during) VALUES (1, '第一部（重複）', '[2024-10-01,)');
SELECT id, unit_id, name, valid_during, deleted_at FROM org_units WHERE deleted_at IS NULL ORDER BY id;

\echo '=== 5. 直し方の注意: 生きている行の重複が残っていると ADD CONSTRAINT が失敗し、BEGIN で囲んであるので DROP も戻る'
BEGIN;
ALTER TABLE org_units DROP CONSTRAINT org_units_no_overlap;
ALTER TABLE org_units ADD CONSTRAINT org_units_no_overlap
  EXCLUDE USING gist (unit_id WITH =, valid_during WITH &&) WHERE (deleted_at IS NULL);
COMMIT;
SELECT conname FROM pg_constraint WHERE conrelid = 'org_units'::regclass AND contype = 'x';

\echo '=== 6. 直し方: 重複を解消してから、部分制約 WHERE (deleted_at IS NULL) に張り替える'
DELETE FROM org_units WHERE name = '第一部（重複）';
BEGIN;
ALTER TABLE org_units DROP CONSTRAINT org_units_no_overlap;
ALTER TABLE org_units ADD CONSTRAINT org_units_no_overlap
  EXCLUDE USING gist (unit_id WITH =, valid_during WITH &&) WHERE (deleted_at IS NULL);
COMMIT;

\echo '=== 7. 直ったことの確かめ方: 削除済みと同じ ID の登録し直しは通り、生きている行との重複は止まる'
INSERT INTO org_units (unit_id, name, valid_during) VALUES (2, '第二部', '[2024-04-01,2025-04-01)');
UPDATE org_units SET deleted_at = now() WHERE unit_id = 2;
INSERT INTO org_units (unit_id, name, valid_during) VALUES (2, '第二部', '[2024-04-01,)');
INSERT INTO org_units (unit_id, name, valid_during) VALUES (1, '第一部（重複）', '[2024-10-01,)');
SELECT conname, pg_get_constraintdef(oid) FROM pg_constraint WHERE conrelid = 'org_units'::regclass AND contype = 'x';

\echo '=== 8. 参考（記事には無い別案）: coalesce(deleted_at, ''infinity'') WITH = でも止まる'
BEGIN;
ALTER TABLE org_units DROP CONSTRAINT org_units_no_overlap;
ALTER TABLE org_units ADD CONSTRAINT org_units_no_overlap
  EXCLUDE USING gist (unit_id WITH =, coalesce(deleted_at, 'infinity') WITH =, valid_during WITH &&);
COMMIT;
INSERT INTO org_units (unit_id, name, valid_during) VALUES (1, '第一部（重複）', '[2024-10-01,)');

SELECT version();
