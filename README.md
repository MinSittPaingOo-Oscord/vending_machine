
# Vending Machine Web Application 

A full-stack MVC Vending Machine application built with native PHP 8, PDO, MySQL, custom Attribute-based Routing, Role-Based Access Control (RBAC), PHPUnit automated tests, and a JWT-secured RESTful API.

## Live Demo & Login Credentials

- **Live Storefront:** [https://vending-machine-0qot.onrender.com/products](https://vending-machine-0qot.onrender.com/products)
- **Login Page:** [https://vending-machine-0qot.onrender.com/login](https://vending-machine-0qot.onrender.com/login)

| Role | Email | Password | Access |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@vending.com` | `admin123` | Storefront, Purchase, My History, Admin Product CRUD (`/admin/products`), All Transactions (`/admin/transactions`) |
| **User** | `user@vending.com` | `user123` | Storefront, Purchase, My History (`/transactions`) |

> *Note: Hosted on Render's free tier with Aiven Cloud MySQL. If the service has been idle, the first request may take 30–50 seconds to wake up.*

---

## Key Features

- **MVC Architecture & PDO:** Clean separation of Models, Views, and Controllers using prepared statements to prevent SQL injection.
- **Custom Front Controller & PHP 8 Attributes:** Clean, SEO-friendly URLs (`/products/{id}/{slug}/purchase`) powered by a custom `Router` and `#[Route]` attributes.
- **Authentication & RBAC:** Session-based login with `AuthMiddleware` enforcing `Admin` and `User` permissions.
- **Product Management & Purchasing:** Full Admin CRUD, live stock updates, real-time total price calculation, pagination, and column sorting.
- **Dual-Layer Validation:** Client-side JavaScript validation paired with server-side `ProductValidator` checks.
- **Transaction History:** Personal purchase history for logged-in users (`/transactions`) and full sales/revenue history for admins (`/admin/transactions`).
- **RESTful API & JWT Auth:** Stateless JSON endpoints protected by HS256 Bearer tokens (`JWTHelper`).
- **Unit Testing:** 12 PHPUnit tests covering CRUD, purchasing, and edge cases using Dependency Injection and Mock objects (zero database dependency).

---

## Tech Stack

- **Backend:** PHP 8.2, PDO, Custom Router, HS256 JWT
- **Database:** MySQL (Aiven Cloud MySQL in production)
- **Testing:** PHPUnit (with Mocking & Dependency Injection)
- **Frontend:** HTML5, Minimalist Monochrome CSS, Vanilla JavaScript
- **Deployment:** Docker on Render

---

## Project Structure

```text
VendingMachine/
├── config/          # Database connection (with SSL support) & dynamic BASE_URL config
├── controllers/     # ProductsController, AuthController, ApiController
├── core/            # Router, #[Route] Attribute, ProductValidator, JWTHelper
├── middleware/      # AuthMiddleware (RBAC & session guards)
├── models/          # Product, User, Transaction
├── tests/           # PHPUnit unit tests with mocked dependencies
├── views/           # Product & Transaction HTML views
├── database.sql     # Database schema & seed data
├── Dockerfile       # Apache + PHP 8.2 container config for Render
├── index.php        # Front Controller
└── .htaccess        # Apache URL rewriting & Authorization header passthrough

```

---

## REST API Documentation

**Base URL:** `https://vending-machine-0qot.onrender.com`

**Content-Type:** `application/json`

**Protected Routes Header:** `Authorization: Bearer <your_jwt_token>`

### Endpoints Overview

| Method | Endpoint | Auth Required | Description |
| --- | --- | --- | --- |
| `POST` | `/api/login` | Public | Authenticate with email/passcode and receive a JWT Bearer token |
| `GET` | `/api/products` | Public | List products (supports `?page=1&perPage=10&sort=price&order=ASC`) |
| `GET` | `/api/products/{id}` | Public | Get details of a single product by ID |
| `POST` | `/api/products` | **Admin JWT** | Create a new product |
| `PUT` | `/api/products/{id}` | **Admin JWT** | Update an existing product |
| `DELETE` | `/api/products/{id}` | **Admin JWT** | Delete a product |
| `POST` | `/api/products/{id}/purchase` | **User / Admin JWT** | Purchase a product, deduct stock, and log the transaction |

### Example Requests

#### 1. Login & Get JWT Token (`POST /api/login`)

```json
{
  "email": "admin@vending.com",
  "passcode": "admin123"
}

```

#### 2. Create a Product (`POST /api/products`) — *Admin Token Required*

```json
{
  "name": "Sprite",
  "price": 2.500,
  "quantityAvailable": 25
}

```

#### 3. Update a Product (`PUT /api/products/{id}`) — *Admin Token Required*

```json
{
  "name": "Sprite Zero",
  "price": 2.750,
  "quantityAvailable": 40
}

```

#### 4. Purchase a Product (`POST /api/products/{id}/purchase`) — *User or Admin Token Required*

```json
{
  "quantity": 2
}

```

---

## Local Setup (XAMPP)

1. Clone this repository into `htdocs/VendingMachine`:
```bash
git clone [https://github.com/MinSittPaingOo-Oscord/vending_machine.git](https://github.com/MinSittPaingOo-Oscord/vending_machine.git) VendingMachine

```


2. Import `database.sql` into MySQL via phpMyAdmin.
3. Install dev dependencies (PHPUnit):
```bash
composer install

```


4. Open `http://localhost/VendingMachine/products` in your browser.

---

## Running Unit Tests

```bash
vendor/bin/phpunit tests/ProductsControllerTest.php

```

```[cite: 11, 28, 29]

```
