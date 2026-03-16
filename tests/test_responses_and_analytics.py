from http import HTTPStatus


def setup_survey_with_answers(client, author_token):
    resp = client.post(
        "/surveys",
        headers={"Authorization": f"Bearer {author_token}"},
        json={"title": "Analytics"},
    )
    survey_id = resp.get_json()["id"]

    # single choice question
    q1 = client.post(
        f"/surveys/{survey_id}/questions",
        headers={"Authorization": f"Bearer {author_token}"},
        json={"text": "Single?", "type": "single", "order": 1},
    ).get_json()["id"]
    client.post(
        f"/surveys/questions/{q1}/choices",
        headers={"Authorization": f"Bearer {author_token}"},
        json={"choices": ["A", "B"]},
    )

    # text question
    q2 = client.post(
        f"/surveys/{survey_id}/questions",
        headers={"Authorization": f"Bearer {author_token}"},
        json={"text": "Comment", "type": "text", "order": 2},
    ).get_json()["id"]

    client.post(
        f"/surveys/{survey_id}/publish",
        headers={"Authorization": f"Bearer {author_token}"},
    )

    survey = client.get(f"/surveys/{survey_id}").get_json()
    q1_data = next(q for q in survey["questions"] if q["id"] == q1)
    choice_id = q1_data["choices"][0]["id"]

    client.post(
        f"/surveys/{survey_id}/responses",
        headers={"Authorization": f"Bearer {author_token}"},
        json={
            "answers": [
                {"question_id": q1, "choice_ids": [choice_id]},
                {"question_id": q2, "text": "Nice"},
            ]
        },
    )

    return survey_id


def test_analytics_and_export(client, author_token):
    survey_id = setup_survey_with_answers(client, author_token)

    stats = client.get(
        f"/surveys/{survey_id}/stats",
        headers={"Authorization": f"Bearer {author_token}"},
    )
    assert stats.status_code == HTTPStatus.OK
    data = stats.get_json()
    assert data["responses_count"] == 1

    export = client.get(
        f"/surveys/{survey_id}/export",
        headers={"Authorization": f"Bearer {author_token}"},
    )
    assert export.status_code == HTTPStatus.OK
    exp = export.get_json()
    assert exp["survey"]["id"] == survey_id
    assert len(exp["responses"]) == 1

