# Tashafe CMS API Documentation

## Base URL
```
http://xyz.com/api/v1
```

---

## Table of Contents

1. [Authentication](#authentication)
2. [Response Format](#response-format)
3. [Error Handling](#error-handling)
4. [HTTP Status Codes](#http-status-codes)
5. [Rate Limiting](#rate-limiting)
6. [Endpoints](#endpoints)
   - [Authentication Endpoints](#authentication-endpoints)
   - [User Endpoints](#user-endpoints)
   - [Media Endpoints](#media-endpoints)
   - [Page Endpoints](#page-endpoints)
   - [Page Section Endpoints](#page-section-endpoints)
   - [Content Block Endpoints](#content-block-endpoints)
   - [Mental Health Challenge Endpoints](#mental-health-challenge-endpoints)
   - [Therapy Value Endpoints](#therapy-value-endpoints)
   - [Navigation Item Endpoints](#navigation-item-endpoints)
   - [Site Setting Endpoints](#site-setting-endpoints)

---

## Authentication

### Method: Bearer Token (Laravel Sanctum)

All API endpoints (except `/register` and `/login`) require authentication using a Bearer token.

### How to Obtain a Token

#### 1. Register a New User

**Endpoint:** `POST /api/v1/register`

**Request Body:**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "SecurePass123!"
}
```

**Validation Rules:**
- `name`: required, string, max:255, regex pattern
- `email`: required, valid email, unique in users table
- `password`: required, string, minimum 8 characters

**Response (201 Created):**
```json
{
    "success": true,
    "status": 200,
    "message": "User registered successfully",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com",
            "created_at": "2025-11-17T10:00:00.000000Z",
            "updated_at": "2025-11-17T10:00:00.000000Z"
        },
        "token": "1|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx"
    }
}
```

**cURL Example:**
```bash
curl -X POST "http://your-domain.com/api/v1/register" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "SecurePass123!"
  }'
```

#### 2. Login

**Endpoint:** `POST /api/v1/login`

**Request Body:**
```json
{
    "email": "john@example.com",
    "password": "SecurePass123!"
}
```

**Validation Rules:**
- `email`: required, valid email
- `password`: required

**Response (200 OK):**
```json
{
    "success": true,
    "status": 200,
    "message": "Login successful",
    "data": {
        "user": {
            "id": 1,
            "name": "John Doe",
            "email": "john@example.com"
        },
        "token": "2|yyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyyy"
    }
}
```

**cURL Example:**
```bash
curl -X POST "http://your-domain.com/api/v1/login" \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "email": "john@example.com",
    "password": "SecurePass123!"
  }'
```

### Using the Token

Include the token in the `Authorization` header for all authenticated requests:

```http
Authorization: Bearer {your-token-here}
```

**Example:**
```bash
curl -X GET "http://your-domain.com/api/v1/user" \
  -H "Authorization: Bearer 1|xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx" \
  -H "Accept: application/json"
```

---

## Response Format

### Success Response

All successful responses follow this structure:

```json
{
    "success": true,
    "status": 200,
    "message": "Resource retrieved successfully",
    "data": {
        "resource": { ... }
    }
}
```

### Paginated Response

When pagination is enabled:

```json
{
    "success": true,
    "status": 200,
    "message": "Resources retrieved successfully",
    "data": {
        "resources": [...],
        "pagination": {
            "current_page": 1,
            "last_page": 10,
            "per_page": 15,
            "total": 150
        }
    }
}
```

---

## Error Handling

### Error Response Format

All error responses follow this structure:

```json
{
    "success": false,
    "status": 404,
    "message": "Resource not found",
    "errors": null,
    "data": {}
}
```

### Validation Error Response

When validation fails (422 Unprocessable Entity):

```json
{
    "success": false,
    "status": 422,
    "message": "Validation failed",
    "errors": {
        "email": [
            "The email field is required.",
            "The email must be a valid email address."
        ],
        "password": [
            "The password must be at least 8 characters."
        ]
    },
    "data": {}
}
```

---

## HTTP Status Codes

| Code | Meaning | Description |
|------|---------|-------------|
| 200 | OK | Request successful |
| 201 | Created | Resource created successfully |
| 400 | Bad Request | Invalid request format |
| 401 | Unauthorized | Authentication required or invalid token |
| 403 | Forbidden | Insufficient permissions |
| 404 | Not Found | Resource not found |
| 413 | Payload Too Large | Request size exceeds limit |
| 422 | Unprocessable Entity | Validation errors |
| 429 | Too Many Requests | Rate limit exceeded |
| 500 | Internal Server Error | Server error |

---

## Rate Limiting

- **Default Limit:** 60 requests per minute per user/IP
- **Headers:** 
  - `X-RateLimit-Limit`: Maximum requests allowed
  - `X-RateLimit-Remaining`: Remaining requests
  - `Retry-After`: Seconds to wait before retrying (when limit exceeded)

**Rate Limit Exceeded Response (429):**
```json
{
    "success": false,
    "status": 429,
    "message": "Too many requests. Please try again later.",
    "errors": null,
    "data": {}
}
```

---

## Endpoints

### Authentication Endpoints

#### Register User
- **Method:** `POST`
- **Endpoint:** `/api/v1/register`
- **Authentication:** Not required
- **Rate Limit:** 5 requests/minute

**Request Body:**
```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "SecurePass123!"
}
```

**cURL:**
```bash
curl -X POST "http://your-domain.com/api/v1/register" \
  -H "Content-Type: application/json" \
  -d '{"name":"John Doe","email":"john@example.com","password":"SecurePass123!"}'
```

#### Login
- **Method:** `POST`
- **Endpoint:** `/api/v1/login`
- **Authentication:** Not required
- **Rate Limit:** 5 requests/minute

**Request Body:**
```json
{
    "email": "john@example.com",
    "password": "SecurePass123!"
}
```

**cURL:**
```bash
curl -X POST "http://your-domain.com/api/v1/login" \
  -H "Content-Type: application/json" \
  -d '{"email":"john@example.com","password":"SecurePass123!"}'
```

---

### User Endpoints

#### Get All Users
- **Method:** `GET`
- **Endpoint:** `/api/v1/users`
- **Authentication:** Required
- **Query Parameters:**
  - `paginate` (boolean): Enable pagination
  - `per_page` (integer): Items per page (default: 15)

**cURL:**
```bash
curl -X GET "http://your-domain.com/api/v1/users?paginate=true&per_page=15" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

**Response:**
```json
{
    "success": true,
    "status": 200,
    "message": "Users retrieved successfully",
    "data": {
        "users": [
            {
                "id": 1,
                "name": "John Doe",
                "email": "john@example.com",
                "created_at": "2025-11-17T10:00:00.000000Z"
            }
        ]
    }
}
```

#### Get User by ID
- **Method:** `GET`
- **Endpoint:** `/api/v1/users/{userId}`
- **Authentication:** Required

**cURL:**
```bash
curl -X GET "http://your-domain.com/api/v1/users/1" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

#### Get Current User
- **Method:** `GET`
- **Endpoint:** `/api/v1/user`
- **Authentication:** Required

**cURL:**
```bash
curl -X GET "http://your-domain.com/api/v1/user" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

#### Logout
- **Method:** `POST`
- **Endpoint:** `/api/v1/logout`
- **Authentication:** Required

**cURL:**
```bash
curl -X POST "http://your-domain.com/api/v1/logout" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

---

### Media Endpoints

#### List Media
- **Method:** `GET`
- **Endpoint:** `/api/v1/media`
- **Authentication:** Required
- **Query Parameters:**
  - `paginate` (boolean): Enable pagination
  - `per_page` (integer): Items per page
  - `type` (string): Filter by type (image, video, icon, document)
  - `collection` (string): Filter by collection
  - `is_active` (boolean): Filter by active status
  - `order_by` (string): Field to order by
  - `order_direction` (string): asc or desc

**cURL:**
```bash
curl -X GET "http://your-domain.com/api/v1/media?paginate=true&type=image&collection=hero" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

**Response:**
```json
{
    "success": true,
    "status": 200,
    "message": "Media retrieved successfully",
    "data": {
        "media": [
            {
                "id": 1,
                "name": "Hero Image",
                "file_name": "hero.jpg",
                "file_path": "media/hero.jpg",
                "url": "http://your-domain.com/storage/media/hero.jpg",
                "mime_type": "image/jpeg",
                "file_size": 1024000,
                "formatted_file_size": "1000 KB",
                "type": "image",
                "alt_text": "Hero image",
                "description": "Main hero image",
                "collection": "hero",
                "order": 0,
                "is_active": true,
                "is_image": true,
                "is_video": false,
                "created_at": "2025-11-17T10:00:00.000000Z",
                "updated_at": "2025-11-17T10:00:00.000000Z"
            }
        ],
        "pagination": {
            "current_page": 1,
            "last_page": 5,
            "per_page": 15,
            "total": 75
        }
    }
}
```

#### Get Single Media
- **Method:** `GET`
- **Endpoint:** `/api/v1/media/{id}`
- **Authentication:** Required

**cURL:**
```bash
curl -X GET "http://your-domain.com/api/v1/media/1" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

#### Create Media
- **Method:** `POST`
- **Endpoint:** `/api/v1/media`
- **Authentication:** Required

**Request Body:**
```json
{
    "name": "New Image",
    "file_name": "image.jpg",
    "file_path": "media/image.jpg",
    "mime_type": "image/jpeg",
    "file_size": 1024000,
    "type": "image",
    "alt_text": "Description",
    "description": "Image description",
    "collection": "gallery",
    "order": 0,
    "is_active": true
}
```

**Validation Rules:**
- `name`: nullable, string, max:255, regex: `/^[a-zA-Z0-9\s\-_\.]+$/`
- `file_name`: required, string, max:255, regex: `/^[a-zA-Z0-9\s\-_\.]+$/`
- `file_path`: required, string, max:500, regex: `/^[a-zA-Z0-9\/\s\-_\.]+$/`
- `mime_type`: nullable, string, max:100, must be in allowed list
- `file_size`: nullable, integer, min:0, max:10485760 (10MB default)
- `type`: required, string, in:image,video,icon,document
- `alt_text`: nullable, string, max:500
- `description`: nullable, string, max:5000
- `collection`: nullable, string, max:100, alpha_dash
- `order`: nullable, integer, min:0, max:9999
- `is_active`: nullable, boolean

**cURL:**
```bash
curl -X POST "http://your-domain.com/api/v1/media" \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "New Image",
    "file_name": "image.jpg",
    "file_path": "media/image.jpg",
    "mime_type": "image/jpeg",
    "file_size": 1024000,
    "type": "image",
    "alt_text": "Description",
    "is_active": true
  }'
```

**Response (201 Created):**
```json
{
    "success": true,
    "status": 201,
    "message": "Media created successfully",
    "data": {
        "media": {
            "id": 1,
            "name": "New Image",
            "file_name": "image.jpg",
            ...
        }
    }
}
```

#### Update Media
- **Method:** `PUT` or `PATCH`
- **Endpoint:** `/api/v1/media/{id}`
- **Authentication:** Required

**Request Body:** (Same as Create, all fields optional)

**cURL:**
```bash
curl -X PUT "http://your-domain.com/api/v1/media/1" \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Updated Image Name",
    "is_active": false
  }'
```

#### Delete Media
- **Method:** `DELETE`
- **Endpoint:** `/api/v1/media/{id}`
- **Authentication:** Required

**cURL:**
```bash
curl -X DELETE "http://your-domain.com/api/v1/media/1" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

**Response:**
```json
{
    "success": true,
    "status": 200,
    "message": "Media deleted successfully",
    "data": {}
}
```

---

### Page Endpoints

#### List Pages
- **Method:** `GET`
- **Endpoint:** `/api/v1/pages`
- **Authentication:** Required
- **Query Parameters:**
  - `paginate` (boolean): Enable pagination
  - `per_page` (integer): Items per page
  - `is_active` (boolean): Filter by active status
  - `order_by` (string): Field to order by
  - `order_direction` (string): asc or desc

**cURL:**
```bash
curl -X GET "http://your-domain.com/api/v1/pages?paginate=true" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

#### Get Single Page
- **Method:** `GET`
- **Endpoint:** `/api/v1/pages/{id}`
- **Authentication:** Required
- **Query Parameters:**
  - `with` (string): Comma-separated relationships (e.g., "sections,activeSections")

**cURL:**
```bash
curl -X GET "http://your-domain.com/api/v1/pages/1?with=sections" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

#### Get Page by Slug
- **Method:** `GET`
- **Endpoint:** `/api/v1/pages/slug/{slug}`
- **Authentication:** Required

**cURL:**
```bash
curl -X GET "http://your-domain.com/api/v1/pages/slug/home" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

#### Create Page
- **Method:** `POST`
- **Endpoint:** `/api/v1/pages`
- **Authentication:** Required

**Request Body:**
```json
{
    "slug": "about-us",
    "title": "About Us",
    "meta_description": "About us page description",
    "meta_keywords": "about, us, company",
    "is_active": true,
    "order": 0
}
```

**Validation Rules:**
- `slug`: required, string, max:255, unique in pages table
- `title`: required, string, max:255
- `meta_description`: nullable, string, max:500
- `meta_keywords`: nullable, string, max:255
- `is_active`: nullable, boolean
- `order`: nullable, integer, min:0

**cURL:**
```bash
curl -X POST "http://your-domain.com/api/v1/pages" \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "slug": "about-us",
    "title": "About Us",
    "meta_description": "About us page",
    "is_active": true
  }'
```

#### Update Page
- **Method:** `PUT` or `PATCH`
- **Endpoint:** `/api/v1/pages/{id}`
- **Authentication:** Required

**cURL:**
```bash
curl -X PUT "http://your-domain.com/api/v1/pages/1" \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Updated Page Title",
    "is_active": false
  }'
```

#### Delete Page
- **Method:** `DELETE`
- **Endpoint:** `/api/v1/pages/{id}`
- **Authentication:** Required

**cURL:**
```bash
curl -X DELETE "http://your-domain.com/api/v1/pages/1" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

---

### Page Section Endpoints

#### List Page Sections
- **Method:** `GET`
- **Endpoint:** `/api/v1/page-sections`
- **Authentication:** Required
- **Query Parameters:**
  - `paginate` (boolean): Enable pagination
  - `page_id` (integer): Filter by page ID
  - `type` (string): Filter by type (hero, about_us, our_story, why_online, welcome, values)
  - `is_active` (boolean): Filter by active status

**cURL:**
```bash
curl -X GET "http://your-domain.com/api/v1/page-sections?page_id=1&type=hero" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

#### Get Single Page Section
- **Method:** `GET`
- **Endpoint:** `/api/v1/page-sections/{id}`
- **Authentication:** Required
- **Query Parameters:**
  - `with` (string): Comma-separated relationships

**cURL:**
```bash
curl -X GET "http://your-domain.com/api/v1/page-sections/1?with=contentBlocks,mentalHealthChallenges" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

#### Create Page Section
- **Method:** `POST`
- **Endpoint:** `/api/v1/page-sections`
- **Authentication:** Required

**Request Body:**
```json
{
    "page_id": 1,
    "type": "hero",
    "title": "Hero Section",
    "subtitle": "Welcome to Tashafe",
    "description": "Hero section description",
    "content": {
        "key": "value"
    },
    "background_image_id": 1,
    "icon": "star",
    "button_text": "Learn More",
    "button_link": "/about",
    "button_style": "primary",
    "order": 0,
    "is_active": true
}
```

**Validation Rules:**
- `page_id`: required, exists in pages table
- `type`: required, string, in:hero,about_us,our_story,why_online,welcome,values
- `title`: nullable, string, max:255
- `subtitle`: nullable, string, max:500
- `description`: nullable, string
- `content`: nullable, array
- `background_image_id`: nullable, exists in media table
- `icon`: nullable, string, max:100
- `button_text`: nullable, string, max:255
- `button_link`: nullable, string, max:500
- `button_style`: nullable, string, max:50
- `order`: nullable, integer, min:0
- `is_active`: nullable, boolean

**cURL:**
```bash
curl -X POST "http://your-domain.com/api/v1/page-sections" \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "page_id": 1,
    "type": "hero",
    "title": "Hero Section",
    "subtitle": "Welcome to Tashafe",
    "is_active": true
  }'
```

#### Update Page Section
- **Method:** `PUT` or `PATCH`
- **Endpoint:** `/api/v1/page-sections/{id}`
- **Authentication:** Required

**cURL:**
```bash
curl -X PUT "http://your-domain.com/api/v1/page-sections/1" \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Updated Hero Section",
    "is_active": false
  }'
```

#### Delete Page Section
- **Method:** `DELETE`
- **Endpoint:** `/api/v1/page-sections/{id}`
- **Authentication:** Required

**cURL:**
```bash
curl -X DELETE "http://your-domain.com/api/v1/page-sections/1" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

---

### Content Block Endpoints

#### List Content Blocks
- **Method:** `GET`
- **Endpoint:** `/api/v1/content-blocks`
- **Authentication:** Required
- **Query Parameters:**
  - `paginate` (boolean): Enable pagination
  - `page_section_id` (integer): Filter by page section ID
  - `type` (string): Filter by type (text, image, video, button, icon, paragraph)
  - `is_active` (boolean): Filter by active status

**cURL:**
```bash
curl -X GET "http://your-domain.com/api/v1/content-blocks?page_section_id=1" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

#### Get Single Content Block
- **Method:** `GET`
- **Endpoint:** `/api/v1/content-blocks/{id}`
- **Authentication:** Required

**cURL:**
```bash
curl -X GET "http://your-domain.com/api/v1/content-blocks/1" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

#### Create Content Block
- **Method:** `POST`
- **Endpoint:** `/api/v1/content-blocks`
- **Authentication:** Required

**Request Body:**
```json
{
    "page_section_id": 1,
    "type": "text",
    "title": "Content Title",
    "content": "Content text here",
    "media_id": 1,
    "icon": "star",
    "additional_data": {
        "key": "value"
    },
    "order": 0,
    "is_active": true
}
```

**Validation Rules:**
- `page_section_id`: required, exists in page_sections table
- `type`: required, string, in:text,image,video,button,icon,paragraph
- `title`: nullable, string, max:255
- `content`: nullable, string
- `media_id`: nullable, exists in media table
- `icon`: nullable, string, max:100
- `additional_data`: nullable, array
- `order`: nullable, integer, min:0
- `is_active`: nullable, boolean

**cURL:**
```bash
curl -X POST "http://your-domain.com/api/v1/content-blocks" \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "page_section_id": 1,
    "type": "text",
    "title": "Content Title",
    "content": "Content text",
    "is_active": true
  }'
```

#### Update Content Block
- **Method:** `PUT` or `PATCH`
- **Endpoint:** `/api/v1/content-blocks/{id}`
- **Authentication:** Required

**cURL:**
```bash
curl -X PUT "http://your-domain.com/api/v1/content-blocks/1" \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Updated Title",
    "content": "Updated content"
  }'
```

#### Delete Content Block
- **Method:** `DELETE`
- **Endpoint:** `/api/v1/content-blocks/{id}`
- **Authentication:** Required

**cURL:**
```bash
curl -X DELETE "http://your-domain.com/api/v1/content-blocks/1" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

---

### Mental Health Challenge Endpoints

#### List Mental Health Challenges
- **Method:** `GET`
- **Endpoint:** `/api/v1/mental-health-challenges`
- **Authentication:** Required
- **Query Parameters:**
  - `paginate` (boolean): Enable pagination
  - `is_active` (boolean): Filter by active status
  - `order_by` (string): Field to order by
  - `order_direction` (string): asc or desc

**cURL:**
```bash
curl -X GET "http://your-domain.com/api/v1/mental-health-challenges" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

**Response:**
```json
{
    "success": true,
    "status": 200,
    "message": "Mental health challenges retrieved successfully",
    "data": {
        "mental_health_challenges": [
            {
                "id": 1,
                "name": "Depression",
                "slug": "depression",
                "description": "Description text",
                "icon": "sad-face",
                "icon_image": null,
                "url": "http://your-domain.com/challenges/depression",
                "order": 0,
                "is_active": true,
                "created_at": "2025-11-17T10:00:00.000000Z",
                "updated_at": "2025-11-17T10:00:00.000000Z"
            }
        ]
    }
}
```

#### Get Single Mental Health Challenge
- **Method:** `GET`
- **Endpoint:** `/api/v1/mental-health-challenges/{id}`
- **Authentication:** Required

**cURL:**
```bash
curl -X GET "http://your-domain.com/api/v1/mental-health-challenges/1" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

#### Get Mental Health Challenge by Slug
- **Method:** `GET`
- **Endpoint:** `/api/v1/mental-health-challenges/slug/{slug}`
- **Authentication:** Required

**cURL:**
```bash
curl -X GET "http://your-domain.com/api/v1/mental-health-challenges/slug/depression" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

#### Create Mental Health Challenge
- **Method:** `POST`
- **Endpoint:** `/api/v1/mental-health-challenges`
- **Authentication:** Required

**Request Body:**
```json
{
    "name": "Anxiety",
    "slug": "anxiety",
    "description": "Anxiety description",
    "icon": "anxiety-icon",
    "icon_image_id": 1,
    "order": 1,
    "is_active": true
}
```

**Validation Rules:**
- `name`: required, string, max:255
- `slug`: nullable, string, max:255, unique in mental_health_challenges table
- `description`: nullable, string
- `icon`: nullable, string, max:100
- `icon_image_id`: nullable, exists in media table
- `order`: nullable, integer, min:0
- `is_active`: nullable, boolean

**cURL:**
```bash
curl -X POST "http://your-domain.com/api/v1/mental-health-challenges" \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Anxiety",
    "slug": "anxiety",
    "description": "Anxiety description",
    "is_active": true
  }'
```

#### Update Mental Health Challenge
- **Method:** `PUT` or `PATCH`
- **Endpoint:** `/api/v1/mental-health-challenges/{id}`
- **Authentication:** Required

**cURL:**
```bash
curl -X PUT "http://your-domain.com/api/v1/mental-health-challenges/1" \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Updated Anxiety",
    "description": "Updated description"
  }'
```

#### Delete Mental Health Challenge
- **Method:** `DELETE`
- **Endpoint:** `/api/v1/mental-health-challenges/{id}`
- **Authentication:** Required

**cURL:**
```bash
curl -X DELETE "http://your-domain.com/api/v1/mental-health-challenges/1" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

---

### Therapy Value Endpoints

#### List Therapy Values
- **Method:** `GET`
- **Endpoint:** `/api/v1/therapy-values`
- **Authentication:** Required
- **Query Parameters:**
  - `paginate` (boolean): Enable pagination
  - `category` (string): Filter by category
  - `is_active` (boolean): Filter by active status

**cURL:**
```bash
curl -X GET "http://your-domain.com/api/v1/therapy-values?category=emotional" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

#### Get Single Therapy Value
- **Method:** `GET`
- **Endpoint:** `/api/v1/therapy-values/{id}`
- **Authentication:** Required

**cURL:**
```bash
curl -X GET "http://your-domain.com/api/v1/therapy-values/1" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

#### Get Therapy Value by Slug
- **Method:** `GET`
- **Endpoint:** `/api/v1/therapy-values/slug/{slug}`
- **Authentication:** Required

**cURL:**
```bash
curl -X GET "http://your-domain.com/api/v1/therapy-values/slug/instillation-of-hope" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

#### Create Therapy Value
- **Method:** `POST`
- **Endpoint:** `/api/v1/therapy-values`
- **Authentication:** Required

**Request Body:**
```json
{
    "title": "Instillation of Hope",
    "slug": "instillation-of-hope",
    "description": "Description text here",
    "icon": "hope-icon",
    "icon_image_id": 1,
    "category": "emotional",
    "order": 0,
    "is_active": true
}
```

**Validation Rules:**
- `title`: required, string, max:255
- `slug`: nullable, string, max:255, unique in therapy_values table
- `description`: required, string
- `icon`: nullable, string, max:100
- `icon_image_id`: nullable, exists in media table
- `category`: nullable, string, max:100
- `order`: nullable, integer, min:0
- `is_active`: nullable, boolean

**cURL:**
```bash
curl -X POST "http://your-domain.com/api/v1/therapy-values" \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Instillation of Hope",
    "slug": "instillation-of-hope",
    "description": "Description text",
    "category": "emotional",
    "is_active": true
  }'
```

#### Update Therapy Value
- **Method:** `PUT` or `PATCH`
- **Endpoint:** `/api/v1/therapy-values/{id}`
- **Authentication:** Required

**cURL:**
```bash
curl -X PUT "http://your-domain.com/api/v1/therapy-values/1" \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "title": "Updated Title",
    "description": "Updated description"
  }'
```

#### Delete Therapy Value
- **Method:** `DELETE`
- **Endpoint:** `/api/v1/therapy-values/{id}`
- **Authentication:** Required

**cURL:**
```bash
curl -X DELETE "http://your-domain.com/api/v1/therapy-values/1" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

---

### Navigation Item Endpoints

#### List Navigation Items
- **Method:** `GET`
- **Endpoint:** `/api/v1/navigation-items`
- **Authentication:** Required
- **Query Parameters:**
  - `paginate` (boolean): Enable pagination
  - `parent_id` (integer|null): Filter by parent ID (null for root items)
  - `type` (string): Filter by type (link, dropdown, external)
  - `is_active` (boolean): Filter by active status

**cURL:**
```bash
curl -X GET "http://your-domain.com/api/v1/navigation-items?parent_id=null" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

#### Get Single Navigation Item
- **Method:** `GET`
- **Endpoint:** `/api/v1/navigation-items/{id}`
- **Authentication:** Required

**cURL:**
```bash
curl -X GET "http://your-domain.com/api/v1/navigation-items/1" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

#### Create Navigation Item
- **Method:** `POST`
- **Endpoint:** `/api/v1/navigation-items`
- **Authentication:** Required

**Request Body:**
```json
{
    "label": "Home",
    "url": "/",
    "type": "link",
    "parent_id": null,
    "icon": "home",
    "order": 0,
    "is_active": true,
    "is_external": false
}
```

**Validation Rules:**
- `label`: required, string, max:255
- `url`: nullable, string, max:500
- `type`: nullable, string, in:link,dropdown,external
- `parent_id`: nullable, exists in navigation_items table
- `icon`: nullable, string, max:100
- `order`: nullable, integer, min:0
- `is_active`: nullable, boolean
- `is_external`: nullable, boolean

**cURL:**
```bash
curl -X POST "http://your-domain.com/api/v1/navigation-items" \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "label": "Home",
    "url": "/",
    "type": "link",
    "is_active": true
  }'
```

#### Update Navigation Item
- **Method:** `PUT` or `PATCH`
- **Endpoint:** `/api/v1/navigation-items/{id}`
- **Authentication:** Required

**cURL:**
```bash
curl -X PUT "http://your-domain.com/api/v1/navigation-items/1" \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "label": "Updated Home",
    "is_active": false
  }'
```

#### Delete Navigation Item
- **Method:** `DELETE`
- **Endpoint:** `/api/v1/navigation-items/{id}`
- **Authentication:** Required

**cURL:**
```bash
curl -X DELETE "http://your-domain.com/api/v1/navigation-items/1" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

---

### Site Setting Endpoints

#### List Site Settings
- **Method:** `GET`
- **Endpoint:** `/api/v1/site-settings`
- **Authentication:** Required
- **Query Parameters:**
  - `paginate` (boolean): Enable pagination
  - `group` (string): Filter by group (general, header, footer, social, seo)
  - `type` (string): Filter by type (text, image, url, json, boolean, integer, float, array)

**cURL:**
```bash
curl -X GET "http://your-domain.com/api/v1/site-settings?group=header" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

#### Get Single Site Setting
- **Method:** `GET`
- **Endpoint:** `/api/v1/site-settings/{id}`
- **Authentication:** Required

**cURL:**
```bash
curl -X GET "http://your-domain.com/api/v1/site-settings/1" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

#### Get Site Setting by Key
- **Method:** `GET`
- **Endpoint:** `/api/v1/site-settings/key/{key}`
- **Authentication:** Required

**cURL:**
```bash
curl -X GET "http://your-domain.com/api/v1/site-settings/key/header.location" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

**Response:**
```json
{
    "success": true,
    "status": 200,
    "message": "Site setting retrieved successfully",
    "data": {
        "site_setting": {
            "id": 1,
            "key": "header.location",
            "value": "Riyadh, Saudi Arabia",
            "typed_value": "Riyadh, Saudi Arabia",
            "type": "text",
            "group": "header",
            "description": "Header location text",
            "created_at": "2025-11-17T10:00:00.000000Z",
            "updated_at": "2025-11-17T10:00:00.000000Z"
        }
    }
}
```

#### Create Site Setting
- **Method:** `POST`
- **Endpoint:** `/api/v1/site-settings`
- **Authentication:** Required

**Request Body:**
```json
{
    "key": "header.location",
    "value": "Riyadh, Saudi Arabia",
    "type": "text",
    "group": "header",
    "description": "Header location text"
}
```

**Validation Rules:**
- `key`: required, string, max:255, unique in site_settings table
- `value`: nullable, string
- `type`: nullable, string, in:text,image,url,json,boolean,integer,float,array
- `group`: nullable, string, max:100
- `description`: nullable, string

**cURL:**
```bash
curl -X POST "http://your-domain.com/api/v1/site-settings" \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "key": "header.location",
    "value": "Riyadh, Saudi Arabia",
    "type": "text",
    "group": "header",
    "description": "Header location text"
  }'
```

#### Update Site Setting
- **Method:** `PUT` or `PATCH`
- **Endpoint:** `/api/v1/site-settings/{id}`
- **Authentication:** Required

**cURL:**
```bash
curl -X PUT "http://your-domain.com/api/v1/site-settings/1" \
  -H "Authorization: Bearer {token}" \
  -H "Content-Type: application/json" \
  -d '{
    "value": "Updated Location",
    "description": "Updated description"
  }'
```

#### Delete Site Setting
- **Method:** `DELETE`
- **Endpoint:** `/api/v1/site-settings/{id}`
- **Authentication:** Required

**cURL:**
```bash
curl -X DELETE "http://your-domain.com/api/v1/site-settings/1" \
  -H "Authorization: Bearer {token}" \
  -H "Accept: application/json"
```

---

## Complete Endpoint Summary

| Method | Endpoint | Description | Auth Required |
|--------|----------|-------------|---------------|
| POST | `/api/v1/register` | Register new user | No |
| POST | `/api/v1/login` | Login user | No |
| GET | `/api/v1/users` | List all users | Yes |
| GET | `/api/v1/users/{userId}` | Get user by ID | Yes |
| GET | `/api/v1/user` | Get current user | Yes |
| POST | `/api/v1/logout` | Logout user | Yes |
| GET | `/api/v1/media` | List media | Yes |
| POST | `/api/v1/media` | Create media | Yes |
| GET | `/api/v1/media/{id}` | Get media by ID | Yes |
| PUT/PATCH | `/api/v1/media/{id}` | Update media | Yes |
| DELETE | `/api/v1/media/{id}` | Delete media | Yes |
| GET | `/api/v1/pages` | List pages | Yes |
| POST | `/api/v1/pages` | Create page | Yes |
| GET | `/api/v1/pages/{id}` | Get page by ID | Yes |
| GET | `/api/v1/pages/slug/{slug}` | Get page by slug | Yes |
| PUT/PATCH | `/api/v1/pages/{id}` | Update page | Yes |
| DELETE | `/api/v1/pages/{id}` | Delete page | Yes |
| GET | `/api/v1/page-sections` | List page sections | Yes |
| POST | `/api/v1/page-sections` | Create page section | Yes |
| GET | `/api/v1/page-sections/{id}` | Get page section by ID | Yes |
| PUT/PATCH | `/api/v1/page-sections/{id}` | Update page section | Yes |
| DELETE | `/api/v1/page-sections/{id}` | Delete page section | Yes |
| GET | `/api/v1/content-blocks` | List content blocks | Yes |
| POST | `/api/v1/content-blocks` | Create content block | Yes |
| GET | `/api/v1/content-blocks/{id}` | Get content block by ID | Yes |
| PUT/PATCH | `/api/v1/content-blocks/{id}` | Update content block | Yes |
| DELETE | `/api/v1/content-blocks/{id}` | Delete content block | Yes |
| GET | `/api/v1/mental-health-challenges` | List challenges | Yes |
| POST | `/api/v1/mental-health-challenges` | Create challenge | Yes |
| GET | `/api/v1/mental-health-challenges/{id}` | Get challenge by ID | Yes |
| GET | `/api/v1/mental-health-challenges/slug/{slug}` | Get challenge by slug | Yes |
| PUT/PATCH | `/api/v1/mental-health-challenges/{id}` | Update challenge | Yes |
| DELETE | `/api/v1/mental-health-challenges/{id}` | Delete challenge | Yes |
| GET | `/api/v1/therapy-values` | List therapy values | Yes |
| POST | `/api/v1/therapy-values` | Create therapy value | Yes |
| GET | `/api/v1/therapy-values/{id}` | Get therapy value by ID | Yes |
| GET | `/api/v1/therapy-values/slug/{slug}` | Get therapy value by slug | Yes |
| PUT/PATCH | `/api/v1/therapy-values/{id}` | Update therapy value | Yes |
| DELETE | `/api/v1/therapy-values/{id}` | Delete therapy value | Yes |
| GET | `/api/v1/navigation-items` | List navigation items | Yes |
| POST | `/api/v1/navigation-items` | Create navigation item | Yes |
| GET | `/api/v1/navigation-items/{id}` | Get navigation item by ID | Yes |
| PUT/PATCH | `/api/v1/navigation-items/{id}` | Update navigation item | Yes |
| DELETE | `/api/v1/navigation-items/{id}` | Delete navigation item | Yes |
| GET | `/api/v1/site-settings` | List site settings | Yes |
| POST | `/api/v1/site-settings` | Create site setting | Yes |
| GET | `/api/v1/site-settings/{id}` | Get site setting by ID | Yes |
| GET | `/api/v1/site-settings/key/{key}` | Get site setting by key | Yes |
| PUT/PATCH | `/api/v1/site-settings/{id}` | Update site setting | Yes |
| DELETE | `/api/v1/site-settings/{id}` | Delete site setting | Yes |

---

## Testing with cURL

### Quick Test Script

```bash
#!/bin/bash

BASE_URL="http://your-domain.com/api/v1"

# Register
echo "Registering user..."
REGISTER_RESPONSE=$(curl -s -X POST "${BASE_URL}/register" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test User",
    "email": "test@example.com",
    "password": "TestPass123!"
  }')

TOKEN=$(echo $REGISTER_RESPONSE | jq -r '.data.token')
echo "Token: $TOKEN"

# Get current user
echo "Getting current user..."
curl -X GET "${BASE_URL}/user" \
  -H "Authorization: Bearer ${TOKEN}" \
  -H "Accept: application/json"

# List pages
echo "Listing pages..."
curl -X GET "${BASE_URL}/pages" \
  -H "Authorization: Bearer ${TOKEN}" \
  -H "Accept: application/json"
```

---

## Notes

- All timestamps are in ISO 8601 format (UTC)
- All authenticated endpoints require the `Authorization: Bearer {token}` header
- Rate limiting: 60 requests per minute (configurable)
- Request size limit: 10MB default (configurable)
- All endpoints return JSON responses
- Use `Content-Type: application/json` header for POST/PUT/PATCH requests
- Use `Accept: application/json` header to ensure JSON responses

---

## Support

For issues or questions, please contact the development team or refer to the security documentation.

