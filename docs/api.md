# API Link

Base URL: `http://localhost:8000/api`
Header: `Accept: application/json`

## Endpoint

| Aksi | Method | Path | Sukses |
|---|---|---|---|
| Store | POST | `/links` | 201 `LINK_CREATED` |
| Show | GET | `/links/{code}` | 200 |
| Update | PUT | `/links/{code}` | 200 `LINK_UPDATED` |
| Delete | DELETE | `/links/{code}` | 200 `LINK_DELETED` (soft delete) |

## Store
![Store link berhasil](images/crud/store_link.png)
Request (`alias` opsional, tanpa alias dibuat kode acak 7 karakter):

```json
{ "original_url": "https://laravel.com/docs", "alias": "docs-laravel" }
```

Response 201:

```json
{
    "message": "LINK_CREATED",
    "data": {
        "click_count": 0,
        "is_active": true,
        "disabled_by_admin": false,
        "original_url": "https://laravel.com/docs",
        "code": "docs-laravel",
        "updated_at": "2026-12-31T01:55:24.000000Z",
        "created_at": "2026-12-31T01:55:24.000000Z",
        "id": 1
    }
}
```

## Show
![Store link berhasil](images/crud/show_link.png)
Response 200:

```json
{
    "data": {
        "id": 1,
        "user_id": null,
        "original_url": "https://laravel.com/docs",
        "code": "docs-laravel",
        "click_count": 0,
        "is_active": true,
        "disabled_by_admin": false,
        "created_at": "2026-12-31T01:55:24.000000Z",
        "updated_at": "2026-12-31T01:55:24.000000Z",
        "deleted_at": null
    }
}
```

## Update
![Store link berhasil](images/crud/update_link.png)
Request (kedua field wajib):

```json
{ "original_url": "https://laravel.com/docs/13.x", "is_active": false }
```

Response 200:

```json
{
    "message": "LINK_UPDATED",
    "data": {
        "id": 1,
        "user_id": null,
        "original_url": "https://laravel.com/docs/13.x",
        "code": "docs-laravel",
        "click_count": 0,
        "is_active": false,
        "disabled_by_admin": false,
        "created_at": "2026-12-31T01:55:24.000000Z",
        "updated_at": "2026-12-31T02:11:34.000000Z",
        "deleted_at": null
    }
}
```

## Delete
![Store link berhasil](images/crud/delete_link.png)
Response 200:

```json
{ "message": "LINK_DELETED" }
```

## Error validasi (422)

```json
{
    "message": "URL_REQUIRED",
    "errors": { "original_url": ["URL_REQUIRED"] }
}
```

| Field | Pesan | Kondisi |
|---|---|---|
| original_url | `URL_REQUIRED` | kosong |
| original_url | `URL_INVALID` | bukan URL http/https |
| original_url | `URL_TOO_LONG` | lebih dari 2048 karakter |
| original_url | `URL_OWN_DOMAIN` | domain aplikasi sendiri |
| alias (Store) | `ALIAS_TOO_SHORT` | kurang dari 3 karakter |
| alias (Store) | `ALIAS_TOO_LONG` | lebih dari 30 karakter |
| alias (Store) | `ALIAS_INVALID_FORMAT` | selain huruf, angka, `-`, `_` |
| alias (Store) | `ALIAS_FORBIDDEN` | kata terlarang |
| alias (Store) | `ALIAS_TAKEN` | sudah dipakai, termasuk link terhapus |
| is_active (Update) | `IS_ACTIVE_REQUIRED` | tidak dikirim |
| is_active (Update) | `IS_ACTIVE_INVALID` | bukan boolean |

## Error lain

| Status | Pesan | Kondisi |
|---|---|---|
| 404 | `LINK_NOT_FOUND` | kode tidak ada atau sudah dihapus |
| 403 | `LINK_DISABLED_BY_ADMIN` | mengaktifkan link yang dinonaktifkan admin |
