from http import HTTPStatus


def test_register_and_login(client):
    resp = client.post(
        "/auth/register",
        json={"email": "user@example.com", "password": "secret"},
    )
    assert resp.status_code == HTTPStatus.CREATED

    resp = client.post(
        "/auth/login",
        json={"email": "user@example.com", "password": "secret"},
    )
    assert resp.status_code == HTTPStatus.OK
    data = resp.get_json()
    assert "access_token" in data

