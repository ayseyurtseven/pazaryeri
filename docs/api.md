# ARMA REST API v1

Base URL: `/api/v1`

## Public endpoints

- `GET /products?per_page=20` — approved products with category, brand and variants. `per_page` is limited to 1–50.
- `GET /categories` — categories and child categories.
- `POST /auth/login` — JSON body `{ "email": "...", "password": "..." }`; returns a bearer token.

## Authenticated endpoints

Send `Authorization: Bearer <token>`.

- `GET /auth/me` — current account.
- `GET /orders` — orders belonging to the authenticated customer.

Tokens are stored as SHA-256 hashes in `api_tokens`; never store or publish the returned plaintext token. Login is rate-limited. Revoke a token by deleting its row from `api_tokens`.

## Example

```bash
curl http://127.0.0.1:8000/api/v1/products
curl -X POST http://127.0.0.1:8000/api/v1/auth/login \
  -H 'Content-Type: application/json' \
  -d '{"email":"musteri1@example.com","password":"Password123!"}'
curl http://127.0.0.1:8000/api/v1/orders -H 'Authorization: Bearer TOKEN'
```

Errors use JSON `message` fields and standard HTTP status codes.
