SET app.org_id = '1';
\echo '=== B. GRANT を書いていないのに CRUD が付いている。RLS を張り忘れた表は全組織の行が見える'
SELECT table_name, string_agg(privilege_type, ',' ORDER BY privilege_type) AS privileges
FROM information_schema.role_table_grants WHERE grantee = 'app_rw' AND table_schema = 'app' GROUP BY 1 ORDER BY 1;
SELECT 'users' AS t, count(*) FROM app.users UNION ALL SELECT 'notes', count(*) FROM app.notes;
SELECT relname, relrowsecurity FROM pg_class WHERE relnamespace = 'app'::regnamespace AND relkind = 'r' ORDER BY 1;
