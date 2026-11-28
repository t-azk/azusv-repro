CREATE SCHEMA app;
GRANT USAGE ON SCHEMA app TO app_rw, web_guest;
-- 新しいテーブルには自動で CRUD を付ける（migration ごとに GRANT を書かなくて済むように）
ALTER DEFAULT PRIVILEGES IN SCHEMA app GRANT SELECT, INSERT, UPDATE, DELETE ON TABLES TO app_rw;
ALTER DEFAULT PRIVILEGES IN SCHEMA app GRANT USAGE, SELECT ON SEQUENCES TO app_rw;

CREATE TABLE app.site_settings (id int PRIMARY KEY, display_name text NOT NULL, support_email text);
INSERT INTO app.site_settings VALUES (1, 'Demo Portal', 'help@example.com');
GRANT SELECT (display_name) ON app.site_settings TO web_guest;  -- ログイン前の画面に出す名前だけ

CREATE TABLE app.users (id bigserial PRIMARY KEY, org_id int NOT NULL, email text NOT NULL, password text NOT NULL);
COMMENT ON COLUMN app.users.password IS 'bcrypt のハッシュ。平文は保存しない';
ALTER TABLE app.users ENABLE ROW LEVEL SECURITY;
CREATE POLICY users_by_org ON app.users USING (org_id = current_setting('app.org_id', true)::int);
INSERT INTO app.users (org_id, email, password) VALUES (1, 'a@example.com', '$2y$10$dummy'), (2, 'b@example.com', '$2y$10$dummy');

CREATE TABLE app.notes (id bigserial PRIMARY KEY, org_id int NOT NULL, body text NOT NULL);  -- RLS を張り忘れた
INSERT INTO app.notes (org_id, body) VALUES (1, 'org 1 のメモ'), (2, 'org 2 のメモ');

CREATE FUNCTION app.normalize_name(text) RETURNS text LANGUAGE sql IMMUTABLE AS $$ SELECT lower(btrim($1)) $$;
CREATE FUNCTION app.lookup_user_for_login(text) RETURNS TABLE (id bigint, email text)
  LANGUAGE sql SECURITY DEFINER AS $$ SELECT id, email FROM app.users WHERE email = $1 $$;
REVOKE EXECUTE ON FUNCTION app.lookup_user_for_login(text) FROM PUBLIC;
GRANT EXECUTE ON FUNCTION app.lookup_user_for_login(text) TO web_guest;
