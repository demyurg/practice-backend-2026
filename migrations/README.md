Migrations are managed by Flask-Migrate (Alembic).

To initialize locally:

```bash
flask db init
flask db migrate -m "initial"
flask db upgrade
```

In Docker, `flask db upgrade` is executed automatically on container start.

