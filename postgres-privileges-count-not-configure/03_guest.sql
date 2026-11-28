\echo '=== A. 誰も GRANT していない関数が、ログイン前ロールから実行できる'
SELECT p.oid::regprocedure AS function, p.proacl, has_function_privilege('web_guest', p.oid, 'EXECUTE') AS guest_can_execute
FROM pg_proc p WHERE p.pronamespace = 'app'::regnamespace ORDER BY 1;
SELECT app.normalize_name('  Foo  ');
\echo '=== C. 値は読めないが、テーブル名・列名・コメントは読める'
SELECT * FROM app.users;
SELECT count(*) AS columns_visible_via_information_schema FROM information_schema.columns WHERE table_schema = 'app' AND table_name = 'users';
SELECT attname, format_type(atttypid, atttypmod) AS type, col_description(attrelid, attnum) AS comment
FROM pg_attribute WHERE attrelid = 'app.users'::regclass AND attnum > 0 AND NOT attisdropped ORDER BY attnum;
SELECT relname FROM pg_class WHERE relnamespace = 'app'::regnamespace AND relkind = 'r' ORDER BY 1;
