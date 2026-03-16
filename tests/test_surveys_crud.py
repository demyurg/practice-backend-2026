from http import HTTPStatus


def test_create_survey(client, author_token):
    resp = client.post(
        "/surveys",
        headers={"Authorization": f"Bearer {author_token}"},
        json={"title": "My survey"},
    )
    assert resp.status_code == HTTPStatus.CREATED
    data = resp.get_json()
    assert data["status"] == "draft"


def test_edit_published_forbidden(client, author_token):
    # create survey
    resp = client.post(
        "/surveys",
        headers={"Authorization": f"Bearer {author_token}"},
        json={"title": "My survey"},
    )
    survey_id = resp.get_json()["id"]

    # publish
    client.post(
        f"/surveys/{survey_id}/publish",
        headers={"Authorization": f"Bearer {author_token}"},
    )

    # try edit
    resp = client.patch(
        f"/surveys/{survey_id}",
        headers={"Authorization": f"Bearer {author_token}"},
        json={"title": "New title"},
    )
    assert resp.status_code == HTTPStatus.BAD_REQUEST

