from flask import Flask, jsonify
from flask_migrate import Migrate

from .config import get_config
from .extensions import db, migrate, jwt
from . import models  # noqa: F401
from .auth import bp as auth_bp
from .surveys import bp as surveys_bp
from .analytics import bp as analytics_bp


def create_app() -> Flask:
    app = Flask(__name__)
    app.config.from_object(get_config())

    db.init_app(app)
    migrate.init_app(app, db)
    jwt.init_app(app)

    app.register_blueprint(auth_bp)
    app.register_blueprint(surveys_bp)
    app.register_blueprint(analytics_bp)

    @app.get("/health")
    def health():
        return jsonify({"status": "ok"})

    return app

