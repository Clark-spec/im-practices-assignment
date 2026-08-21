# Class Schedule System — Backend (Laravel)

JSON API for the Next.js app in `../first-act-frontend`.

## Run with Docker

```bash
cd first-act-backend
docker compose up -d
```

API: http://localhost:9000

## Admin login

- Email: `admin@school.test`
- Password: `password`

## Main endpoints

| Method | Path | Auth |
| --- | --- | --- |
| POST | `/api/login` | no |
| POST | `/api/logout` | yes |
| GET | `/api/user` | yes |
| GET | `/api/dashboard` | yes |
| GET/POST | `/api/subjects` | yes |
| GET/PUT/DELETE | `/api/subjects/{id}` | yes |
| GET/POST | `/api/instructors` | yes |
| GET/PUT/DELETE | `/api/instructors/{id}` | yes |
| GET/POST | `/api/rooms` | yes |
| GET/PUT/DELETE | `/api/rooms/{id}` | yes |
| GET | `/api/schedules/options` | yes |
| GET/POST | `/api/schedules` | yes |
| GET/PUT/DELETE | `/api/schedules/{id}` | yes |

Send `Authorization: Bearer {token}` after login.
