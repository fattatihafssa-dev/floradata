# FloraDesk Admin
Application PHP 8 + PDO, sans framework.

## Lancer
1. Dans `.env`, `DB_PASSWORD` doit être égal à `MYSQL_ROOT_PASSWORD`.
2. `docker compose up -d --build`
3. Si la base est vide, importer `database/schema.sql` puis `database/data.sql` sur http://localhost:8080
4. Ouvrir http://localhost:8000
