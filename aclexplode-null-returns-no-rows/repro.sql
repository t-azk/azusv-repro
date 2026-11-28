-- aclexplode(NULL) は 0 行。PostgreSQL の権限一覧から、既定の PUBLIC EXECUTE が黙って消える
-- https://zenn.dev/t_azk/articles/aclexplode-null-returns-no-rows
-- postgres（スーパーユーザー）で、空のデータベースに流す
\set ON_ERROR_STOP off

\echo '=== 準備: 所有者 app_owner のスキーマ app に関数を 2 つ。lookup にだけ GRANT と REVOKE'
CREATE ROLE app_owner;
CREATE ROLE reader;
CREATE SCHEMA app AUTHORIZATION app_owner;
SET ROLE app_owner;
CREATE FUNCTION app.normalize_name(text) RETURNS text LANGUAGE sql IMMUTABLE AS $$ SELECT lower(btrim($1)) $$;
CREATE FUNCTION app.lookup(text) RETURNS text LANGUAGE sql AS $$ SELECT $1 $$;
REVOKE EXECUTE ON FUNCTION app.lookup(text) FROM PUBLIC;
GRANT EXECUTE ON FUNCTION app.lookup(text) TO reader;
RESET ROLE;

\echo '=== 症状: GRANT も REVOKE もしていない normalize_name が 1 行も出ない'
SELECT p.oid::regprocedure AS function, pg_get_userbyid(a.grantee) AS grantee, a.privilege_type
FROM pg_proc p, aclexplode(p.proacl) a
WHERE p.pronamespace = 'app'::regnamespace;

\echo '=== ところが reader は実行できる（t）'
SELECT has_function_privilege('reader', 'app.normalize_name(text)', 'EXECUTE');

\echo '=== 原因: proacl が NULL（既定のまま）で、aclexplode(NULL) は 0 行'
SELECT p.oid::regprocedure AS function, p.proacl FROM pg_proc p WHERE p.pronamespace = 'app'::regnamespace ORDER BY 1;
SELECT count(*) AS rows_from_aclexplode_null FROM aclexplode(NULL::aclitem[]);

\echo '=== 直し方: coalesce(proacl, acldefault(''f'', proowner)) で既定を補い、grantee = 0 は PUBLIC にする'
SELECT p.oid::regprocedure AS function,
       CASE WHEN a.grantee = 0 THEN 'PUBLIC' ELSE pg_get_userbyid(a.grantee) END AS grantee,
       a.privilege_type
FROM pg_proc p, aclexplode(coalesce(p.proacl, acldefault('f', p.proowner))) a
WHERE p.pronamespace = 'app'::regnamespace ORDER BY p.proname, a.grantee;

\echo '=== 注意: pg_roles と JOIN すると PUBLIC（grantee = 0）の行だけ消える'
SELECT p.oid::regprocedure AS function, r.rolname, a.privilege_type
FROM pg_proc p, aclexplode(coalesce(p.proacl, acldefault('f', p.proowner))) a
JOIN pg_roles r ON r.oid = a.grantee
WHERE p.pronamespace = 'app'::regnamespace ORDER BY 1, 2;

\echo '=== 直ったことの確かめ方: reader が実行できるのに一覧に無い関数。(0 rows) なら漏れなし'
WITH listed AS (
  SELECT p.oid, a.grantee
  FROM pg_proc p, aclexplode(coalesce(p.proacl, acldefault('f', p.proowner))) a
  WHERE p.pronamespace = 'app'::regnamespace AND a.privilege_type = 'EXECUTE'
)
SELECT p.oid::regprocedure AS missing FROM pg_proc p
WHERE p.pronamespace = 'app'::regnamespace
  AND has_function_privilege('reader', p.oid, 'EXECUTE')
  AND NOT EXISTS (SELECT 1 FROM listed l WHERE l.oid = p.oid AND l.grantee IN (0, 'reader'::regrole::oid));

\echo '=== 同じ確かめ方で coalesce を外すと normalize_name が「漏れ」として返る'
WITH listed AS (
  SELECT p.oid, a.grantee
  FROM pg_proc p, aclexplode(p.proacl) a
  WHERE p.pronamespace = 'app'::regnamespace AND a.privilege_type = 'EXECUTE'
)
SELECT p.oid::regprocedure AS missing FROM pg_proc p
WHERE p.pronamespace = 'app'::regnamespace
  AND has_function_privilege('reader', p.oid, 'EXECUTE')
  AND NOT EXISTS (SELECT 1 FROM listed l WHERE l.oid = p.oid AND l.grantee IN (0, 'reader'::regrole::oid));

SELECT version();
