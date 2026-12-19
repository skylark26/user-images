# API Documentation

## Authentication

### Register

`POST /api/auth/register`

| Parameter               | Type |
|:------------------------| :--- |
| `name`                  | `string` |
| `email`                 | `string` |
| `password`              | `string` |
| `password_confirmation` | `string` |


### Login

`POST /api/auth/login`

| Parameter  | Type |
|:-----------| :--- |
| `email`    | `string` |
| `password` | `string` |

---

## Images

Auth: Bearer Token in `Authorization` header

| Method | Endpoint              | Action |
| :--- |:----------------------| :--- |
| `GET` | `/api/images`         | List images |
| `POST` | `/api/images`         | Create image |
| `GET` | `/api/images/{image}` | Get image |
| `DELETE` | `/api/images/{image}` | Delete image |

| Parameter               | Type |
|:------------------------| :--- |
| `image`                  | `File multipart/form-data` |
