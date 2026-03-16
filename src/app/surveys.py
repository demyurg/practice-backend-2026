from http import HTTPStatus
from flask import Blueprint, jsonify, request
from flask_jwt_extended import jwt_required, get_jwt_identity

from .extensions import db
from .models import (
    Survey,
    Question,
    Choice,
    SurveyStatus,
    QuestionType,
    Response,
    Answer,
    User,
)


bp = Blueprint("surveys", __name__, url_prefix="/surveys")


def _get_current_user() -> User:
    user_id = get_jwt_identity()
    return User.query.get_or_404(user_id)


@bp.post("")
@jwt_required()
def create_survey():
    user = _get_current_user()
    data = request.get_json() or {}
    title = data.get("title")
    description = data.get("description")

    if not title:
        return jsonify({"message": "title is required"}), HTTPStatus.BAD_REQUEST

    survey = Survey(title=title, description=description, author=user)
    db.session.add(survey)
    db.session.commit()
    return jsonify({"id": survey.id, "status": survey.status}), HTTPStatus.CREATED


@bp.get("/my")
@jwt_required()
def list_my_surveys():
    user = _get_current_user()
    query = Survey.query.filter_by(author_id=user.id)

    status_filter = request.args.get("status")
    if status_filter in {SurveyStatus.DRAFT, SurveyStatus.PUBLISHED, SurveyStatus.CLOSED}:
        query = query.filter_by(status=status_filter)

    page = int(request.args.get("page", 1))
    per_page = int(request.args.get("per_page", 10))
    pagination = query.order_by(Survey.created_at.desc()).paginate(page=page, per_page=per_page, error_out=False)

    items = [
        {
            "id": s.id,
            "title": s.title,
            "status": s.status,
            "responses_count": s.responses.count(),
        }
        for s in pagination.items
    ]
    return jsonify(
        {
            "items": items,
            "page": pagination.page,
            "pages": pagination.pages,
            "total": pagination.total,
        }
    )


@bp.patch("/<int:survey_id>")
@jwt_required()
def update_survey(survey_id: int):
    user = _get_current_user()
    survey = Survey.query.filter_by(id=survey_id, author_id=user.id).first_or_404()

    if survey.status != SurveyStatus.DRAFT:
        return jsonify({"message": "only draft surveys can be edited"}), HTTPStatus.BAD_REQUEST

    data = request.get_json() or {}
    if "title" in data:
        survey.title = data["title"]
    if "description" in data:
        survey.description = data["description"]

    db.session.commit()
    return jsonify({"id": survey.id, "title": survey.title, "description": survey.description})


@bp.post("/<int:survey_id>/publish")
@jwt_required()
def publish_survey(survey_id: int):
    user = _get_current_user()
    survey = Survey.query.filter_by(id=survey_id, author_id=user.id).first_or_404()
    if survey.status != SurveyStatus.DRAFT:
        return jsonify({"message": "survey must be in draft status"}), HTTPStatus.BAD_REQUEST
    survey.status = SurveyStatus.PUBLISHED
    db.session.commit()
    return jsonify({"id": survey.id, "status": survey.status})


@bp.post("/<int:survey_id>/close")
@jwt_required()
def close_survey(survey_id: int):
    user = _get_current_user()
    survey = Survey.query.filter_by(id=survey_id, author_id=user.id).first_or_404()
    if survey.status != SurveyStatus.PUBLISHED:
        return jsonify({"message": "only published surveys can be closed"}), HTTPStatus.BAD_REQUEST
    survey.status = SurveyStatus.CLOSED
    db.session.commit()
    return jsonify({"id": survey.id, "status": survey.status})


@bp.post("/<int:survey_id>/questions")
@jwt_required()
def add_question(survey_id: int):
    user = _get_current_user()
    survey = Survey.query.filter_by(id=survey_id, author_id=user.id).first_or_404()
    if survey.status != SurveyStatus.DRAFT:
        return jsonify({"message": "cannot modify questions of non-draft survey"}), HTTPStatus.BAD_REQUEST

    data = request.get_json() or {}
    text = data.get("text")
    qtype = data.get("type")
    order = data.get("order", len(survey.questions) + 1)

    if not text or qtype not in {QuestionType.SINGLE, QuestionType.MULTIPLE, QuestionType.TEXT}:
        return jsonify({"message": "invalid question payload"}), HTTPStatus.BAD_REQUEST

    question = Question(text=text, type=qtype, order=order, survey=survey)
    db.session.add(question)
    db.session.commit()
    return jsonify({"id": question.id}), HTTPStatus.CREATED


@bp.post("/questions/<int:question_id>/choices")
@jwt_required()
def add_choices(question_id: int):
    user = _get_current_user()
    question = (
        Question.query.join(Survey)
        .filter(Question.id == question_id, Survey.author_id == user.id)
        .first_or_404()
    )

    if question.type == QuestionType.TEXT:
        return jsonify({"message": "text questions cannot have choices"}), HTTPStatus.BAD_REQUEST

    data = request.get_json() or {}
    choices = data.get("choices") or []
    if not isinstance(choices, list) or not choices:
        return jsonify({"message": "choices must be a non-empty list"}), HTTPStatus.BAD_REQUEST

    created = []
    for text in choices:
        choice = Choice(text=text, question=question)
        db.session.add(choice)
        db.session.flush()
        created.append({"id": choice.id, "text": choice.text})

    db.session.commit()
    return jsonify({"choices": created}), HTTPStatus.CREATED


@bp.get("/active")
@jwt_required(optional=True)
def list_active_surveys():
    query = Survey.query.filter_by(status=SurveyStatus.PUBLISHED)
    page = int(request.args.get("page", 1))
    per_page = int(request.args.get("per_page", 10))
    pagination = query.order_by(Survey.created_at.desc()).paginate(page=page, per_page=per_page, error_out=False)
    items = [
        {
            "id": s.id,
            "title": s.title,
            "description": s.description,
        }
        for s in pagination.items
    ]
    return jsonify(
        {
            "items": items,
            "page": pagination.page,
            "pages": pagination.pages,
            "total": pagination.total,
        }
    )


@bp.get("/<int:survey_id>")
@jwt_required(optional=True)
def get_survey_for_passing(survey_id: int):
    survey = Survey.query.filter_by(id=survey_id, status=SurveyStatus.PUBLISHED).first_or_404()
    return jsonify(
        {
            "id": survey.id,
            "title": survey.title,
            "description": survey.description,
            "questions": [
                {
                    "id": q.id,
                    "text": q.text,
                    "type": q.type,
                    "order": q.order,
                    "choices": [{"id": c.id, "text": c.text} for c in q.choices],
                }
                for q in survey.questions
            ],
        }
    )


@bp.post("/<int:survey_id>/responses")
@jwt_required()
def submit_response(survey_id: int):
    user = _get_current_user()
    survey = Survey.query.filter_by(id=survey_id).first_or_404()

    if survey.status != SurveyStatus.PUBLISHED:
        return jsonify({"message": "survey is not accepting responses"}), HTTPStatus.BAD_REQUEST

    if Response.query.filter_by(user_id=user.id, survey_id=survey.id).first():
        return jsonify({"message": "survey already completed"}), HTTPStatus.BAD_REQUEST

    data = request.get_json() or {}
    answers_payload = data.get("answers") or []
    if not isinstance(answers_payload, list) or not answers_payload:
        return jsonify({"message": "answers must be a non-empty list"}), HTTPStatus.BAD_REQUEST

    response = Response(user=user, survey=survey)
    db.session.add(response)
    db.session.flush()

    # Validate per question
    questions_by_id = {q.id: q for q in survey.questions}

    for item in answers_payload:
        question_id = item.get("question_id")
        question = questions_by_id.get(question_id)
        if not question:
            db.session.rollback()
            return jsonify({"message": f"invalid question_id {question_id}"}), HTTPStatus.BAD_REQUEST

        choice_ids = item.get("choice_ids")
        text = item.get("text")

        if question.type == QuestionType.TEXT:
            if not text:
                db.session.rollback()
                return jsonify({"message": "text answer required"},), HTTPStatus.BAD_REQUEST
            answer = Answer(response=response, question=question, text=text)
            db.session.add(answer)
            continue

        # For choice questions, validate choices
        if not choice_ids:
            db.session.rollback()
            return jsonify({"message": "choice_ids required for choice questions"}), HTTPStatus.BAD_REQUEST

        if not isinstance(choice_ids, list):
            db.session.rollback()
            return jsonify({"message": "choice_ids must be a list"}), HTTPStatus.BAD_REQUEST

        choices = Choice.query.filter(
            Choice.id.in_(choice_ids), Choice.question_id == question.id
        ).all()
        if len(choices) != len(set(choice_ids)):
            db.session.rollback()
            return jsonify({"message": "invalid choices for question"}), HTTPStatus.BAD_REQUEST

        if question.type == QuestionType.SINGLE and len(choice_ids) != 1:
            db.session.rollback()
            return jsonify({"message": "single choice question must have exactly one choice"},), HTTPStatus.BAD_REQUEST

        for choice in choices:
            answer = Answer(response=response, question=question, choice=choice)
            db.session.add(answer)

    db.session.commit()
    return jsonify({"id": response.id}), HTTPStatus.CREATED

