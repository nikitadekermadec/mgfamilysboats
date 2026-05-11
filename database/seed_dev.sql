-- MG FAMILY'S BOATS - Seed de développement uniquement
-- NE PAS UTILISER EN PRODUCTION.
-- Crée un compte admin local pour les tests si aucun vrai compte n'est encore configuré.

INSERT INTO admins (full_name, email, password_hash, role, is_active)
VALUES ('Admin MG Family Boats', 'admin@admin.fr', '$2y$12$Pyg/qekd1Wzk4PWvWy.0lep8CEkDEy.p8SyZsn2ZiNn14gLg9G4RC', 'super_admin', 1)
ON DUPLICATE KEY UPDATE
updated_at = CURRENT_TIMESTAMP;
