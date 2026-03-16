from flask import Blueprint, jsonify
from flask_jwt_extended import jwt_required, get_jwt_identity

from .extensions import db
from .models import Survey, SurveyStatus, QuestionType, Response, Answer, User


bp = Blueprint("analytics", __name__, url_prefix="/surveys")


def _get_current_user() -> User:
    user_id = get_jwt_identity()
    return User.query.get_or_404(user_id)


@bp.get("/<int:survey_id>/stats")
@jwt_required()
def survey_stats(survey_id: int):
    user = _get_current_user()
    survey = Survey.query.filter_by(id=survey_id, author_id=user.id).first_or_404()

    total_responses = Response.query.filter_by(survey_id=survey.id).count()

    questions_stats = []
    for q in survey.questions:
        if q.type in {QuestionType.SINGLE, QuestionType.MULTIPLE}:
            counts = (
                db.session.query(Answer.choice_id, db.func.count(Answer.id))
                .filter(Answer.question_id == q.id)
                .group_by(Answer.choice_id)
                .all()
            )
            total_for_question = sum(c for _, c in counts) or 1
            stats_choices = []
            for choice in q.choices:
                count = next((c for cid, c in counts if cid == choice.id), 0)
                percent = round(count * 100.0 / total_for_question, 2)
                stats_choices.append(
                    {"id": choice.id, "text": choice.text, "count": count, "percent": percent}
                )
            questions_stats.append(
                {
                    "id": q.id,
                    "text": q.text,
                    "type": q.type,
                    "choices": stats_choices,
                }
            )
        else:
            # text question
            texts = [
                a.text
                for a in Answer.query.filter_by(question_id=q.id)
                .order_by(Answer.id.asc())
                .all()
                if a.text
            ]
            questions_stats.append(
                {
                    "id": q.id,
                    "text": q.text,
                    "type": q.type,
                    "answers": texts,
                }
            )

    return jsonify(
        {
            "survey_id": survey.id,
            "responses_count": total_responses,
            "questions": questions_stats,
        }
    )


@bp.get("/<int:survey_id>/export")
@jwt_required()
def survey_export(survey_id: int):
    user = _get_current_user()
    survey = Survey.query.filter_by(id=survey_id, author_id=user.id).first_or_404()

    responses = Response.query.filter_by(survey_id=survey.id).all()
    payload = []
    for r in responses:
        answers = []
        for a in r.answers:
            item: dict[str, object] = {
                "question_id": a.question_id,
            }
            if a.choice_id:
                item["choice_id"] = a.choice_id
            if a.text:
                item["text"] = a.text
            answers.append(item)
        payload.append(
            {
                "response_id": r.id,
                "user_id": r.user_id,
                "created_at": r.created_at.isoformat(),
                "answers": answers,
            }
        )

    return jsonify(
        {
            "survey": {
                "id": survey.id,
                "title": survey.title,
                "status": survey.status,
            },
            "responses": payload,
        }
    )

