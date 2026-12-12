# Workshop 5 · Course search and student pagination

The Training Institute app uses session authentication for Blade pages and Sanctum tokens for the JSON API. Users manage their own courses. Admins can manage any course.

## Dashboard search

- **Courses** searches by course name. The authenticated `GET /courses/search` endpoint returns only courses the signed-in user can see. Clearing the search restores their full list.
- **Students** loads 10 records at a time through the authenticated `GET /students/data` endpoint. Search matches names and email addresses and resets the list to page 1. Use **Previous** and **Next** to move through the matching records.
- Both dashboards wait 300 ms after typing, cancel superseded requests and show a message when a request fails.

## Local setup

Use PHP 8.4.1 or newer within PHP 8, Composer, and SQLite. From this folder, install dependencies and create the local configuration.

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Set `DB_DATABASE` in `.env` to `database/database.sqlite` (or its absolute path), then create the file if it does not exist:

```bash
touch database/database.sqlite
php artisan migrate
php artisan serve
```

Open the [Blade app](http://127.0.0.1:8000/register) to create an account. Each account starts with the `user` role.

To test admin access locally, register a separate test account, then update its role with SQLite:

```sql
UPDATE users SET role = 'admin' WHERE email = 'admin@example.test';
```

Courses carried over from a database that predates ownership remain available to admins.

## API

In Postman, send `POST http://127.0.0.1:8000/api/tokens` with `Accept: application/json` and a JSON body containing the registered account's `email`, `password`, and a `device_name` such as `Postman`. The response returns HTTP 201 and a `token` field. Paste that value under **Authorization → Bearer Token** for requests to `/api/students` or `/api/courses`.

Try a `GET /api/courses` with the token for HTTP 200, then send the same request without it for HTTP 401.

The same five CRUD routes are available under both resources.

| Method | Path suffix | Response |
| --- | --- | --- |
| GET | collection | 200 with a JSON list |
| POST | collection | 201 with the created record |
| GET | `/{id}` | 200 with the requested record |
| PUT or PATCH | `/{id}` | 200 with the updated record |
| DELETE | `/{id}` | 204 with an empty body |

Send JSON for writes and include all required fields on updates, including PATCH. Validation errors return 422, requests to another user's course return 403, and unknown records return 404.

```bash
php artisan route:list --path=api
php artisan test
```

See the [Workshop 4 test report](docs/workshop-4-test-report.docx) for the authentication and API screenshots.
