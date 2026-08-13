# Mystery Shopping API – Implementation Plan

## Overview

REST API built with Laravel 10 + Sanctum.

Two clients:
- Admin / Supervisor (Web)
- Shopper (Android)

Same APIs, controlled via roles.

---

## Authentication APIs

Base: /api/auth

### Login
POST /api/auth/login

Request:
{
  "email": "admin@example.com",
  "password": "password",
  "device_token": "optional"
}

Response:
{
  "token": "sanctum_token",
  "user": {
    "id": "uuid",
    "role": "ADMIN"
  }
}

---

### Get Current User
GET /api/auth/me

Header:
Authorization: Bearer {token}

---

### Logout
POST /api/auth/logout

---

## Roles

- ADMIN
- SUPERVISOR
- SHOPPER

Middleware example:
Route::middleware(['auth:sanctum', 'role:admin'])

---

## User APIs

GET    /api/users
POST   /api/users
GET    /api/users/{id}
PUT    /api/users/{id}
DELETE /api/users/{id}

Extra:
PUT    /api/users/{id}/change-password
PATCH  /api/users/{id}/status

---

## Shopper APIs

GET    /api/shoppers
POST   /api/shoppers
GET    /api/shoppers/{id}
PUT    /api/shoppers/{id}

Self:
GET /api/shopper/me
GET /api/shopper/assignments
GET /api/shopper/payments
GET /api/shopper/bank-details

---

## Project APIs

GET    /api/projects
POST   /api/projects
GET    /api/projects/{id}
PUT    /api/projects/{id}

Stats:
GET /api/projects/{id}/stats

---

## Branch APIs

GET    /api/projects/{id}/branches
POST   /api/projects/{id}/branches
GET    /api/branches/{id}
PUT    /api/branches/{id}
DELETE /api/branches/{id}

Validation:
POST /api/branches/{id}/validate-qr
POST /api/branches/{id}/validate-task-code

---

## Assignment APIs

GET    /api/assignments
POST   /api/assignments
GET    /api/assignments/{id}

Actions:
PATCH /api/assignments/{id}/start
PATCH /api/assignments/{id}/submit
PATCH /api/assignments/{id}/approve
PATCH /api/assignments/{id}/reject

Status Flow:
ASSIGNED → IN_PROGRESS → SUBMITTED → APPROVED / REJECTED

---

## Media APIs

GET    /api/assignments/{id}/media
POST   /api/assignments/{id}/media
GET    /api/media/{id}
DELETE /api/media/{id}

Upload fields:
- file
- latitude
- longitude
- device_id
- camera_type

---

## Expense APIs

GET    /api/assignments/{id}/expenses
POST   /api/assignments/{id}/expenses
PATCH  /api/expenses/{id}/approve
PATCH  /api/expenses/{id}/reject
DELETE /api/expenses/{id}

---

## Review APIs

GET    /api/assignments/{id}/reviews
POST   /api/assignments/{id}/reviews
DELETE /api/reviews/{id}

---

## Payment APIs

GET  /api/payments
POST /api/payments
GET  /api/payments/{id}

Actions:
PATCH /api/payments/{id}/approve
PATCH /api/payments/{id}/mark-paid
POST  /api/payments/calculate

---

## Bank Details APIs

GET    /api/users/{id}/bank-details
POST   /api/users/{id}/bank-details
PUT    /api/bank-details/{id}
DELETE /api/bank-details/{id}

---

## Notification APIs

GET    /api/notifications
PATCH  /api/notifications/{id}/read
PATCH  /api/notifications/read-all
DELETE /api/notifications/{id}

---

## Dashboard APIs

Admin:
GET /api/dashboard/admin

Shopper:
GET /api/dashboard/shopper

---

## Services

AuditLogService:
log(userId, action, entityType, entityId)

NotificationService:
send(userId, title, message)

PaymentCalculationService:
calculate(shopperId, projectId)

---

## Testing (Postman)

1. Login:
POST /api/auth/login

2. Add Header:
Authorization: Bearer {token}

3. Test Flow:
- Create assignment (admin)
- Start (shopper)
- Submit (shopper)
- Approve (admin)

---

## Important Notes

- Use UUID everywhere
- Use uuidMorphs() instead of morphs()
- Ensure all foreign keys are UUID
