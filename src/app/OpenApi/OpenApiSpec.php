<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Dance Studio Booking API',
    description: 'REST API системы записи на занятия в студии танцев'
)]
#[OA\Server(url: 'http://localhost:8000', description: 'Local server')]
#[OA\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'JWT'
)]
class OpenApiSpec
{
    #[OA\Post(
        path: '/api/register',
        tags: ['Auth'],
        summary: 'Регистрация пользователя',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'email', 'password'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', example: 'Иван'),
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'user@example.com'),
                    new OA\Property(property: 'password', type: 'string', minLength: 8, example: 'password'),
                ]
            )
        ),
        responses: [new OA\Response(response: 201, description: 'Created')]
    )]
    public function register(): void
    {
    }

    #[OA\Post(
        path: '/api/login',
        tags: ['Auth'],
        summary: 'Вход в систему',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'password'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email'),
                    new OA\Property(property: 'password', type: 'string'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'OK'),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function login(): void
    {
    }

    #[OA\Get(
        path: '/api/me',
        tags: ['Auth'],
        summary: 'Текущий пользователь',
        security: [['bearerAuth' => []]],
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    public function me(): void
    {
    }

    #[OA\Get(path: '/api/halls', tags: ['Halls'], summary: 'Список залов', responses: [new OA\Response(response: 200, description: 'OK')])]
    public function hallsList(): void
    {
    }

    #[OA\Post(
        path: '/api/halls',
        tags: ['Halls'],
        summary: 'Создать зал (admin)',
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'capacity', 'location'],
                properties: [
                    new OA\Property(property: 'name', type: 'string'),
                    new OA\Property(property: 'description', type: 'string', nullable: true),
                    new OA\Property(property: 'capacity', type: 'integer', minimum: 1),
                    new OA\Property(property: 'location', type: 'string'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Created'),
            new OA\Response(response: 403, description: 'Forbidden'),
        ]
    )]
    public function hallsCreate(): void
    {
    }

    #[OA\Get(path: '/api/classes', tags: ['Classes'], summary: 'Список занятий', responses: [new OA\Response(response: 200, description: 'OK')])]
    #[OA\Get(path: '/api/classes/schedule/day', tags: ['Classes'], summary: 'Расписание на день', responses: [new OA\Response(response: 200, description: 'OK')])]
    #[OA\Get(path: '/api/classes/schedule/week', tags: ['Classes'], summary: 'Расписание на неделю', responses: [new OA\Response(response: 200, description: 'OK')])]
    #[OA\Get(path: '/api/classes/search', tags: ['Classes'], summary: 'Поиск занятий', responses: [new OA\Response(response: 200, description: 'OK')])]
    public function classesRead(): void
    {
    }

    #[OA\Post(
        path: '/api/classes',
        tags: ['Classes'],
        summary: 'Создать занятие (admin)',
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['title', 'dance_style_id', 'hall_id', 'instructor_name', 'level', 'class_date', 'start_time', 'end_time', 'capacity'],
                properties: [
                    new OA\Property(property: 'title', type: 'string'),
                    new OA\Property(property: 'dance_style_id', type: 'integer'),
                    new OA\Property(property: 'hall_id', type: 'integer'),
                    new OA\Property(property: 'instructor_name', type: 'string'),
                    new OA\Property(property: 'level', type: 'string', enum: ['beginner', 'intermediate', 'advanced']),
                    new OA\Property(property: 'class_date', type: 'string', format: 'date'),
                    new OA\Property(property: 'start_time', type: 'string', example: '18:00'),
                    new OA\Property(property: 'end_time', type: 'string', example: '19:00'),
                    new OA\Property(property: 'capacity', type: 'integer', minimum: 1),
                    new OA\Property(property: 'price', type: 'number', format: 'float', nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Created'),
            new OA\Response(response: 409, description: 'Conflict'),
        ]
    )]
    public function classesCreate(): void
    {
    }

    #[OA\Get(path: '/api/bookings/my', tags: ['Bookings'], summary: 'Мои бронирования', security: [['bearerAuth' => []]], responses: [new OA\Response(response: 200, description: 'OK')])]
    #[OA\Get(path: '/api/bookings', tags: ['Bookings'], summary: 'Все бронирования (admin)', security: [['bearerAuth' => []]], responses: [new OA\Response(response: 200, description: 'OK')])]
    public function bookingsList(): void
    {
    }

    #[OA\Post(
        path: '/api/bookings',
        tags: ['Bookings'],
        summary: 'Запись на занятие',
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(required: ['class_id'], properties: [new OA\Property(property: 'class_id', type: 'integer')])
        ),
        responses: [
            new OA\Response(response: 201, description: 'Created'),
            new OA\Response(response: 409, description: 'Conflict'),
        ]
    )]
    #[OA\Delete(
        path: '/api/bookings/{id}',
        tags: ['Bookings'],
        summary: 'Отмена бронирования',
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 204, description: 'No Content')]
    )]
    public function bookingsWrite(): void
    {
    }

    #[OA\Get(
        path: '/api/classes/{id}/reviews',
        tags: ['Reviews'],
        summary: 'Отзывы занятия',
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [new OA\Response(response: 200, description: 'OK')]
    )]
    #[OA\Post(
        path: '/api/classes/{id}/reviews',
        tags: ['Reviews'],
        summary: 'Оставить отзыв',
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['rating', 'comment'],
                properties: [
                    new OA\Property(property: 'rating', type: 'integer', minimum: 1, maximum: 5),
                    new OA\Property(property: 'comment', type: 'string'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Created'),
            new OA\Response(response: 422, description: 'Unprocessable Entity'),
        ]
    )]
    public function reviews(): void
    {
    }
}
