\echo '=== D1. aclexplode(NULL) は 0 行: 既定のままの関数がスナップショットから消える'
SELECT p.oid::regprocedure AS function, a.grantee, a.privilege_type
FROM pg_proc p, aclexplode(p.proacl) a WHERE p.pronamespace = 'app'::regnamespace ORDER BY 1, 2;
\echo '=== D2. coalesce(acl, acldefault) で既定 ACL を実体化する'
SELECT p.oid::regprocedure AS function, a.grantee, a.privilege_type
FROM pg_proc p, aclexplode(coalesce(p.proacl, acldefault('f', p.proowner))) a WHERE p.pronamespace = 'app'::regnamespace ORDER BY 1, 2;
\echo '=== D3. pg_roles と JOIN すると PUBLIC (grantee = 0) が黙って消える'
SELECT p.oid::regprocedure AS function, r.rolname, a.privilege_type
FROM pg_proc p, aclexplode(coalesce(p.proacl, acldefault('f', p.proowner))) a JOIN pg_roles r ON r.oid = a.grantee
WHERE p.pronamespace = 'app'::regnamespace ORDER BY 1, 2;
\echo '=== D4. PUBLIC を明示の行にする'
SELECT p.oid::regprocedure AS function,
       CASE WHEN a.grantee = 0 THEN 'PUBLIC' ELSE pg_get_userbyid(a.grantee) END AS grantee,
       a.privilege_type, p.prosecdef AS security_definer
FROM pg_proc p, aclexplode(coalesce(p.proacl, acldefault('f', p.proowner))) a
WHERE p.pronamespace = 'app'::regnamespace ORDER BY p.proname, a.grantee;
\echo '=== D5. スキーマ非依存の既定権限は pg_namespace と INNER JOIN すると消える'
ALTER DEFAULT PRIVILEGES GRANT USAGE ON SCHEMAS TO app_rw;
SELECT d.defaclobjtype, n.nspname FROM pg_default_acl d JOIN pg_namespace n ON n.oid = d.defaclnamespace ORDER BY 1;
SELECT d.defaclobjtype, coalesce(n.nspname, '{GLOBAL}') AS scope FROM pg_default_acl d LEFT JOIN pg_namespace n ON n.oid = d.defaclnamespace ORDER BY 1;
\echo '=== E. 型の既定 ACL と配列型'
CREATE TYPE app.status AS ENUM ('draft', 'done');
SELECT t.typname, t.typacl, aclexplode(coalesce(t.typacl, acldefault('T', t.typowner))) FROM pg_type t WHERE t.typnamespace = 'app'::regnamespace AND t.typname = 'status';
GRANT USAGE ON TYPE app._status TO app_rw;
