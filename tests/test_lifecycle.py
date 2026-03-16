from http import HTTPStatus


def create_full_survey(client, token):
    resp = client.post(
        "/surveys",
        headers={"Authorization": f"Bearer {token}"},
        json={"title": "Lifecycle"},
    )
    survey_id = resp.get_json()["id"]

    # add question
    resp = client.post(
        f"/surveys/{survey_id}/questions",
        headers={"Authorization": f"Bearer {token}"},
        json={"text": "Q1", "type": "single", "order": 1},
    )
    question_id = resp.get_json()["id"]

    # add choices
    client.post(
        f"/surveys/questions/{question_id}/choices",
        headers={"Authorization": f"Bearer {token}"},
        json={"choices": ["A", "B"]},
    )
    return survey_id


def test_lifecycle_and_double_pass_forbidden(client, author_token):
    survey_id = create_full_survey(client, author_token)

    # publish
    resp = client.post(
        f"/surveys/{survey_id}/publish",
        headers={"Authorization": f"Bearer {author_token}"},
    )
    assert resp.status_code == HTTPStatus.OK

    survey = client.get(f"/surveys/{survey_id}").get_json()
    q = survey["questions"][0]
    choice_id = q["choices"][0]["id"]

    # first pass
    resp = client.post(
        f"/surveys/{survey_id}/responses",
        headers={"Authorization": f"Bearer {author_token}"},
        json={"answers": [{"question_id": q["id"], "choice_ids": [choice_id]}]},
    )
    assert resp.status_code == HTTPStatus.CREATED

    # second pass must fail
    resp = client.post(
        f"/surveys/{survey_id}/responses",
        headers={"Authorization": f"Bearer {author_token}"},
        json={"answers": [{"question_id": q["id"], "choice_ids": [choice_id]}]},
    )
    assert resp.status_code == HTTPStatus.BAD_REQUEST

