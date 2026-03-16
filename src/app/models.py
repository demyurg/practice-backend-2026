from datetime import datetime

from .extensions import db


class User(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    email = db.Column(db.String(255), unique=True, nullable=False)
    password_hash = db.Column(db.String(255), nullable=False)
    name = db.Column(db.String(255), nullable=True)
    is_author = db.Column(db.Boolean, default=True)
    is_respondent = db.Column(db.Boolean, default=True)
    created_at = db.Column(db.DateTime, default=datetime.utcnow)

    surveys = db.relationship("Survey", back_populates="author", lazy="dynamic")
    responses = db.relationship("Response", back_populates="user", lazy="dynamic")


class SurveyStatus:
    DRAFT = "draft"
    PUBLISHED = "published"
    CLOSED = "closed"


class Survey(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    title = db.Column(db.String(255), nullable=False)
    description = db.Column(db.Text, nullable=True)
    status = db.Column(db.String(32), default=SurveyStatus.DRAFT, nullable=False)
    created_at = db.Column(db.DateTime, default=datetime.utcnow)

    author_id = db.Column(db.Integer, db.ForeignKey("user.id"), nullable=False)
    author = db.relationship("User", back_populates="surveys")

    questions = db.relationship(
        "Question",
        back_populates="survey",
        order_by="Question.order",
        cascade="all, delete-orphan",
    )
    responses = db.relationship(
        "Response", back_populates="survey", cascade="all, delete-orphan"
    )


class QuestionType:
    SINGLE = "single"
    MULTIPLE = "multiple"
    TEXT = "text"


class Question(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    text = db.Column(db.String(500), nullable=False)
    type = db.Column(db.String(32), nullable=False)
    order = db.Column(db.Integer, nullable=False, default=0)

    survey_id = db.Column(db.Integer, db.ForeignKey("survey.id"), nullable=False)
    survey = db.relationship("Survey", back_populates="questions")

    choices = db.relationship(
        "Choice", back_populates="question", cascade="all, delete-orphan"
    )
    answers = db.relationship("Answer", back_populates="question")


class Choice(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    text = db.Column(db.String(255), nullable=False)

    question_id = db.Column(db.Integer, db.ForeignKey("question.id"), nullable=False)
    question = db.relationship("Question", back_populates="choices")

    answers = db.relationship("Answer", back_populates="choice")


class Response(db.Model):
    id = db.Column(db.Integer, primary_key=True)
    created_at = db.Column(db.DateTime, default=datetime.utcnow)

    user_id = db.Column(db.Integer, db.ForeignKey("user.id"), nullable=False)
    survey_id = db.Column(db.Integer, db.ForeignKey("survey.id"), nullable=False)

    user = db.relationship("User", back_populates="responses")
    survey = db.relationship("Survey", back_populates="responses")
    answers = db.relationship(
        "Answer", back_populates="response", cascade="all, delete-orphan"
    )

    __table_args__ = (
        db.UniqueConstraint("user_id", "survey_id", name="uq_response_user_survey"),
    )


class Answer(db.Model):
    id = db.Column(db.Integer, primary_key=True)

    response_id = db.Column(db.Integer, db.ForeignKey("response.id"), nullable=False)
    question_id = db.Column(db.Integer, db.ForeignKey("question.id"), nullable=False)
    choice_id = db.Column(db.Integer, db.ForeignKey("choice.id"), nullable=True)
    text = db.Column(db.Text, nullable=True)

    response = db.relationship("Response", back_populates="answers")
    question = db.relationship("Question", back_populates="answers")
    choice = db.relationship("Choice", back_populates="answers")

