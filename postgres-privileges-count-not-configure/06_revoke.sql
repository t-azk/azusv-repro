\echo '=== F1. IN SCHEMA 付きの既定権限 REVOKE は効かない'
ALTER DEFAULT PRIVILEGES IN SCHEMA app REVOKE EXECUTE ON FUNCTIONS FROM PUBLIC;
CREATE FUNCTION app.f_after_schema_revoke(text) RETURNS text LANGUAGE sql AS $$ SELECT $1 $$;
SELECT has_function_privilege('web_guest', 'app.f_after_schema_revoke(text)', 'EXECUTE');
\echo '=== F2. スキーマを指定しない既定権限 REVOKE は効く'
ALTER DEFAULT PRIVILEGES REVOKE EXECUTE ON FUNCTIONS FROM PUBLIC;
CREATE FUNCTION app.f_after_global_revoke(text) RETURNS text LANGUAGE sql AS $$ SELECT $1 $$;
SELECT has_function_privilege('web_guest', 'app.f_after_global_revoke(text)', 'EXECUTE');
\echo '=== F3. 既存の関数は REVOKE ... ON ALL FUNCTIONS で'
REVOKE EXECUTE ON ALL FUNCTIONS IN SCHEMA app FROM PUBLIC;
SELECT p.oid::regprocedure, has_function_privilege('web_guest', p.oid, 'EXECUTE') FROM pg_proc p WHERE p.pronamespace = 'app'::regnamespace ORDER BY 1;
