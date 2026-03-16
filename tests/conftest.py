import os
import tempfile

import pytest
from flask_jwt_extended import create_access_token

from src.app import create_app
from src.app.extensions import db
from src.app.models import User


@pytest.fixture()
def app():
    db_fd, db_path = tempfile.mkstemp()
    os.close(db_fd)

    os.environ["DATABASE_URL"] = f"sqlite:///{db_path}"
    os.environ["JWT_SECRET_KEY"] = "test-secret"

    app = create_app()
    app.config.update(
        TESTING=True,
        SQLALCHEMY_DATABASE_URI=os.environ["DATABASE_URL"],
    )

    with app.app_context():
        db.create_all()

    yield app

    with app.app_context():
        db.drop_all()
    os.unlink(db_path)


@pytest.fixture()
def client(app):
    return app.test_client()


@pytest.fixture()
def author(app):
    with app.app_context():
        user = User(email="author@example.com", password_hash="hash")
        db.session.add(user)
        db.session.commit()
        return user


@pytest.fixture()
def author_token(app, author):
    with app.app_context():
        return create_access_token(identity=author.id)

