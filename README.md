# Laravel 12 Sanctum REST API

A robust REST API built with Laravel 12 and Laravel Sanctum for secure API token-based authentication. This project provides user management and post CRUD operations, demonstrating modern Laravel practices for API development.

## Features

- **User Authentication**: Register, login, logout with Sanctum API tokens
- **Post Management**: Full CRUD operations for posts (Create, Read, Update, Delete)
- **Secure API**: Protected routes using Sanctum middleware
- **User-Post Relationships**: Posts are associated with authenticated users
- **Validation**: Comprehensive request validation
- **JSON Responses**: Consistent API responses with proper HTTP status codes

## Tech Stack

- **Laravel**: 12.0
- **PHP**: 8.2+
- **Authentication**: Laravel Sanctum 4.0
- **Database**: MySQL/PostgreSQL/SQLite (configurable)
- **Testing**: PHPUnit
- **Code Quality**: Laravel Pint

## Installation

### Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js and npm (for frontend assets)
- Database (MySQL, PostgreSQL, or SQLite)

### Setup

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd laravel12-sanctum-api
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment configuration**
   ```bash
   cp .env.example .env
   ```
   Update the `.env` file with your database credentials and other settings.

4. **Generate application key**
   ```bash
   php artisan key:generate
   ```

5. **Run migrations**
   ```bash
   php artisan migrate
   ```

6. **Build assets** (optional, for frontend)
   ```bash
   npm run build
   ```

### Quick Setup (using Composer script)

Alternatively, use the provided setup script:
```bash
composer run setup
```

This will install dependencies, copy environment file, generate key, run migrations, and build assets.

## Usage

### Development Server

Start the development server:
```bash
php artisan serve
```

For full development environment (server, queue, logs, vite):
```bash
composer run dev
```

### API Endpoints

#### Authentication Endpoints

**Register a new user**
```
POST /api/register
```
Request body:
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123"
}
```
Response:
```json
{
  "message": "User registered successfully"
}
```

**Login**
```
POST /api/login
```
Request body:
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```
Response:
```json
{
  "token": "1|abc123def456..."
}
```

**Get authenticated user details**
```
GET /api/user
Authorization: Bearer {token}
```
Response:
```json
{
  "id": 1,
  "name": "John Doe",
  "email": "john@example.com",
  "email_verified_at": null,
  "created_at": "2025-12-16T07:00:00.000000Z",
  "updated_at": "2025-12-16T07:00:00.000000Z"
}
```

**Logout (revoke token)**
```
POST /api/logout
Authorization: Bearer {token}
```
Response:
```json
{
  "message": "Logged out successfully"
}
```

#### Posts Endpoints

All post endpoints require authentication (`Authorization: Bearer {token}`).

**Get all posts**
```
GET /api/posts
```
Response:
```json
[
  {
    "id": 1,
    "user_id": 1,
    "title": "My First Post",
    "body": "This is the content of my post.",
    "created_at": "2025-12-16T07:00:00.000000Z",
    "updated_at": "2025-12-16T07:00:00.000000Z",
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com"
    }
  }
]
```

**Create a new post**
```
POST /api/posts
```
Request body:
```json
{
  "title": "New Post Title",
  "body": "Post content here"
}
```
Response:
```json
{
  "message": "Post created",
  "post": {
    "id": 2,
    "user_id": 1,
    "title": "New Post Title",
    "body": "Post content here",
    "created_at": "2025-12-16T07:05:00.000000Z",
    "updated_at": "2025-12-16T07:05:00.000000Z"
  }
}
```

**Get a specific post**
```
GET /api/posts/{id}
```
Response: Same as individual post object above.

**Update a post**
```
PUT /api/posts/{id}
```
Request body:
```json
{
  "title": "Updated Title",
  "body": "Updated content"
}
```
Response:
```json
{
  "message": "Post updated",
  "post": {
    "id": 2,
    "user_id": 1,
    "title": "Updated Title",
    "body": "Updated content",
    "created_at": "2025-12-16T07:05:00.000000Z",
    "updated_at": "2025-12-16T07:10:00.000000Z"
  }
}
```

**Delete a post**
```
DELETE /api/posts/{id}
```
Response:
```json
{
  "message": "Post deleted"
}
```

## Testing

Run the test suite:
```bash
composer run test
```

Or directly:
```bash
php artisan test
```

## Project Structure

```
app/
├── Http/Controllers/
│   ├── API/AuthenticationController.php  # Auth endpoints
│   └── PostController.php                # Post CRUD
├── Interfaces/                           # Repository interfaces (placeholders)
├── Models/
│   ├── User.php                          # User model with Sanctum
│   └── Post.php                          # Post model
└── Repository/                           # Repository implementations (empty)

database/migrations/
├── 0001_01_01_000000_create_users_table.php
├── 2025_12_16_071205_create_personal_access_tokens_table.php
└── 2025_12_16_073120_create_posts_table.php

routes/
└── api.php                               # API routes
```

## API Response Format

All API responses follow a consistent JSON format:

- **Success responses**: JSON data with appropriate HTTP status codes (200, 201, etc.)
- **Error responses**: JSON with error message and appropriate HTTP status codes (400, 401, 404, 422, etc.)
- **Validation errors**: 422 status with detailed field errors

## Security

- API endpoints are protected using Laravel Sanctum token authentication
- Passwords are hashed using Laravel's built-in hashing
- CSRF protection is disabled for API routes
- Input validation on all endpoints

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.
