# WebSayur API Documentation

## Overview

WebSayur is a comprehensive food ordering API built with Laravel 11, designed for mobile food delivery applications. The API provides complete functionality for user authentication, menu management, order processing, and review systems.

## Base URL
```
http://localhost:8000/api
```
For production/ngrok: `https://your-ngrok-url.ngrok-free.dev/api`

## Database Schema

### Users Table
```sql
- id (bigint, primary key)
- username (varchar, unique)
- full_name (varchar)
- role (enum: admin, staff)
- password (varchar, hashed)
- last_login (timestamp, nullable)
- created_at, updated_at (timestamps)
```

### Categories Table
```sql
- id (bigint, primary key)
- name (varchar, unique)
- icon_path (varchar, nullable)
- created_at (timestamps - disabled)
```

### Menu Items Table
```sql
- id (bigint, primary key)
- category_id (bigint, foreign key)
- name (varchar)
- description (text, nullable)
- price (decimal: 10,2)
- image_path (varchar, nullable)
- is_available (boolean, default: true)
- created_at (timestamp)
- updated_at (timestamp - disabled)
```

### Orders Table
```sql
- id (bigint, primary key)
- user_id (bigint, foreign key)
- total_amount (decimal: 10,2)
- status (enum: pending, processing, delivered, cancelled)
- notes (text, nullable)
- delivery_address (text, nullable)
- phone_number (varchar, nullable)
- created_at, updated_at (timestamps)
```

### Order Items Table
```sql
- id (bigint, primary key)
- order_id (bigint, foreign key)
- menu_item_id (bigint, foreign key)
- quantity (integer)
- price (decimal: 10,2)
- subtotal (decimal: 10,2)
- created_at, updated_at (timestamps)
```

### Reviews Table
```sql
- id (bigint, primary key)
- user_id (bigint, foreign key)
- menu_item_id (bigint, foreign key)
- rating (integer: 1-5)
- comment (text, nullable)
- created_at, updated_at (timestamps)
- unique(user_id, menu_item_id)
```

## Models & Relationships

### User Model
- **Has Many:** Orders, Reviews
- **Roles:** admin, staff (default: staff)
- **Authentication:** Laravel Sanctum for API tokens

### Category Model
- **Has Many:** Menu Items
- **Timestamps:** Disabled (static data)

### MenuItem Model
- **Belongs To:** Category
- **Has Many:** Order Items, Reviews
- **Computed:** Average Rating, Total Reviews

### Order Model
- **Belongs To:** User
- **Has Many:** Order Items
- **Statuses:** pending, processing, delivered, cancelled

### OrderItem Model
- **Belongs To:** Order, Menu Item
- **Purpose:** Junction table with quantity and pricing

### Review Model
- **Belongs To:** User, Menu Item
- **Constraints:** One review per user per menu item
- **Rating:** 1-5 stars

## Authentication & Security

### Security Features
- **JWT-like Tokens:** Laravel Sanctum for stateless authentication
- **Password Hashing:** Bcrypt hashing with salt
- **Rate Limiting:** Configurable request limits per endpoint
- **Input Validation:** Comprehensive validation rules
- **SQL Injection Protection:** Eloquent ORM with prepared statements
- **CORS Protection:** Configured for mobile app origins
- **Data Sanitization:** Automatic input cleaning

### Token Management
- **Token Expiry:** Tokens remain valid until manually revoked
- **Multiple Devices:** Users can have multiple active sessions
- **Secure Storage:** Store tokens securely in mobile app keychain
- **Auto Refresh:** Handle token expiration gracefully

### Register User
**Endpoint:** `POST /api/auth/register`

**Request Headers:**
```
Content-Type: application/json
Accept: application/json
```

**Request Body:**
```json
{
    "username": "string (required, max:50, unique)",
    "password": "string (required, min:6)",
    "full_name": "string (required, max:100)",
    "role": "string (optional: 'admin' or 'staff', defaults to 'staff')"
}
```

**Response (201 Created):**
```json
{
    "status": true,
    "message": "User registered successfully",
    "data": {
        "id": 1,
        "username": "johndoe",
        "full_name": "John Doe",
        "role": "staff",
        "created_at": "2024-01-08T10:00:00.000000Z",
        "updated_at": "2024-01-08T10:00:00.000000Z"
    }
}
```

**Error Response (400 Bad Request):**
```json
{
    "status": false,
    "message": "The username field is required.",
    "data": {
        "username": ["The username field is required."]
    }
}
```

### Login User
**Endpoint:** `POST /api/auth/login`

**Request Headers:**
```
Content-Type: application/json
Accept: application/json
```

**Request Body:**
```json
{
    "username": "string (required)",
    "password": "string (required)"
}
```

**Response (200 OK):**
```json
{
    "status": true,
    "message": "Login successful",
    "data": {
        "user": {
            "id": 1,
            "username": "johndoe",
            "full_name": "John Doe",
            "role": "staff",
            "last_login": "2024-01-08T10:30:00.000000Z",
            "created_at": "2024-01-08T10:00:00.000000Z",
            "updated_at": "2024-01-08T10:30:00.000000Z"
        },
        "access_token": "1|abc123def456...",
        "token_type": "Bearer"
    }
}
```

### Logout User
**Endpoint:** `POST /api/auth/logout`

**Request Headers:**
```
Content-Type: application/json
Accept: application/json
Authorization: Bearer {access_token}
```

**Response (200 OK):**
```json
{
    "status": true,
    "message": "Logged out successfully"
}
```

## User Management (Protected Routes)

### Get User Profile
**Endpoint:** `GET /api/user/profile`

**Request Headers:**
```
Accept: application/json
Authorization: Bearer {access_token}
```

**Response (200 OK):**
```json
{
    "status": true,
    "message": "User profile retrieved successfully",
    "data": {
        "id": 1,
        "username": "johndoe",
        "full_name": "John Doe",
        "role": "staff",
        "last_login": "2024-01-08T10:30:00.000000Z",
        "created_at": "2024-01-08T10:00:00.000000Z",
        "updated_at": "2024-01-08T10:30:00.000000Z"
    }
}
```

### Update User Profile
**Endpoint:** `PUT /api/user/profile`

**Request Headers:**
```
Content-Type: application/json
Accept: application/json
Authorization: Bearer {access_token}
```

**Request Body:**
```json
{
    "full_name": "string (optional, max:100)"
}
```

**Response (200 OK):**
```json
{
    "status": true,
    "message": "Profile updated successfully",
    "data": {
        "id": 1,
        "username": "johndoe",
        "full_name": "Updated Name",
        "role": "staff",
        "last_login": "2024-01-08T10:30:00.000000Z",
        "created_at": "2024-01-08T10:00:00.000000Z",
        "updated_at": "2024-01-08T10:45:00.000000Z"
    }
}
```

## Categories Management (Protected Routes)

### List Categories
**Endpoint:** `GET /api/categories`

**Request Headers:**
```
Accept: application/json
Authorization: Bearer {access_token}
```

**Response (200 OK):**
```json
{
    "status": true,
    "message": "Categories retrieved successfully",
    "data": [
        {
            "id": 1,
            "name": "Beverages",
            "icon_path": "icons/drink.png",
            "created_at": "2024-01-08T10:00:00.000000Z",
            "updated_at": "2024-01-08T10:00:00.000000Z"
        }
    ]
}
```

### Create Category
**Endpoint:** `POST /api/categories`

**Request Headers:**
```
Content-Type: application/json
Accept: application/json
Authorization: Bearer {access_token}
```

**Request Body:**
```json
{
    "name": "string (required, max:255, unique)",
    "icon_path": "string (optional, max:255)"
}
```

**Response (201 Created):**
```json
{
    "status": true,
    "message": "Category created successfully",
    "data": {
        "id": 1,
        "name": "Beverages",
        "icon_path": "icons/drink.png",
        "created_at": "2024-01-08T10:00:00.000000Z",
        "updated_at": "2024-01-08T10:00:00.000000Z"
    }
}
```

### Show Category
**Endpoint:** `GET /api/categories/{id}`

**Response (200 OK):**
```json
{
    "status": true,
    "message": "Category retrieved successfully",
    "data": {
        "id": 1,
        "name": "Beverages",
        "icon_path": "icons/drink.png",
        "created_at": "2024-01-08T10:00:00.000000Z",
        "updated_at": "2024-01-08T10:00:00.000000Z"
    }
}
```

### Update Category
**Endpoint:** `PUT /api/categories/{id}`

**Request Body:**
```json
{
    "name": "string (optional, max:255, unique)",
    "icon_path": "string (optional, max:255)"
}
```

**Response (200 OK):**
```json
{
    "status": true,
    "message": "Category updated successfully",
    "data": {
        "id": 1,
        "name": "Hot Beverages",
        "icon_path": "icons/hot_drink.png",
        "created_at": "2024-01-08T10:00:00.000000Z",
        "updated_at": "2024-01-08T10:05:00.000000Z"
    }
}
```

### Delete Category
**Endpoint:** `DELETE /api/categories/{id}`

**Response (200 OK):**
```json
{
    "status": true,
    "message": "Category deleted successfully"
}
```

**Note:** Cannot delete categories that have associated menu items.

## Menu Items Management (Protected Routes)

### List Menu Items
**Endpoint:** `GET /api/menus`

**Request Headers:**
```
Accept: application/json
Authorization: Bearer {access_token}
```

**Response (200 OK):**
```json
{
    "status": true,
    "message": "Menu items retrieved successfully",
    "data": [
        {
            "id": 1,
            "category_id": 1,
            "name": "Ice Tea",
            "description": "Refreshing iced tea",
            "price": 5000,
            "image_path": null,
            "is_available": true,
            "created_at": "2024-01-08T10:00:00.000000Z",
            "category": {
                "id": 1,
                "name": "Beverages",
                "icon_path": "icons/drink.png"
            }
        }
    ]
}
```

### Create Menu Item
**Endpoint:** `POST /api/menus`

**Request Headers:**
```
Content-Type: application/json
Accept: application/json
Authorization: Bearer {access_token}
```

**Request Body:**
```json
{
    "category_id": "integer (required)",
    "name": "string (required)",
    "description": "string (optional)",
    "price": "number (required)",
    "is_available": "boolean (optional, defaults to true)"
}
```

### Show Menu Item
**Endpoint:** `GET /api/menus/{id}`

**Response (200 OK):**
```json
{
    "status": true,
    "message": "Menu item retrieved successfully",
    "data": {
        "id": 1,
        "category_id": 1,
        "name": "Fresh Green Fruits Juice Combo",
        "description": "Refreshing blend of apple, spinach, and kiwi for a healthy boost",
        "price": 9.20,
        "image_path": "images/juice_combo.jpg",
        "is_available": true,
        "created_at": "2024-01-08T10:00:00.000000Z",
        "updated_at": "2024-01-08T10:00:00.000000Z",
        "category": {
            "id": 1,
            "name": "Fruits",
            "icon_path": "icons/grape.png"
        },
        "average_rating": 4.6,
        "total_reviews": 97
    }
}
```

### Update Menu Item
**Endpoint:** `PUT /api/menus/{id}`

**Request Body:**
```json
{
    "category_id": "integer (optional)",
    "name": "string (optional, max:255)",
    "description": "string (optional)",
    "price": "number (optional, min:0)",
    "image_path": "string (optional, max:255)",
    "is_available": "boolean (optional)"
}
```

**Response (200 OK):**
```json
{
    "status": true,
    "message": "Menu item updated successfully",
    "data": {
        "id": 1,
        "category_id": 1,
        "name": "Fresh Green Fruits Juice Combo",
        "description": "Updated description",
        "price": 10.50,
        "image_path": "images/juice_combo.jpg",
        "is_available": true,
        "created_at": "2024-01-08T10:00:00.000000Z",
        "updated_at": "2024-01-08T10:05:00.000000Z",
        "category": {
            "id": 1,
            "name": "Fruits",
            "icon_path": "icons/grape.png"
        }
    }
}
```

### Delete Menu Item
**Endpoint:** `DELETE /api/menus/{id}`

**Response (200 OK):**
```json
{
    "status": true,
    "message": "Menu item deleted successfully"
}
```

**Note:** Cannot delete menu items that have associated orders.

## Orders Management (Protected Routes)

### List User Orders
**Endpoint:** `GET /api/orders`

**Request Headers:**
```
Accept: application/json
Authorization: Bearer {access_token}
```

**Query Parameters:**
- `status` (optional): Filter by order status (pending, processing, delivered, cancelled)

**Response (200 OK):**
```json
{
    "status": true,
    "message": "Orders retrieved successfully",
    "data": [
        {
            "id": 1,
            "user_id": 1,
            "total_amount": 25.80,
            "status": "pending",
            "notes": "Extra spicy please",
            "delivery_address": "123 Main St, City",
            "phone_number": "+1234567890",
            "created_at": "2024-01-08T10:00:00.000000Z",
            "updated_at": "2024-01-08T10:00:00.000000Z",
            "user": {
                "id": 1,
                "username": "johndoe",
                "full_name": "John Doe"
            },
            "order_items": [
                {
                    "id": 1,
                    "menu_item_id": 1,
                    "quantity": 2,
                    "price": 9.20,
                    "subtotal": 18.40,
                    "menu_item": {
                        "id": 1,
                        "name": "Fresh Green Fruits Juice Combo",
                        "price": 9.20
                    }
                }
            ]
        }
    ]
}
```

### Create Order
**Endpoint:** `POST /api/orders`

**Request Headers:**
```
Content-Type: application/json
Accept: application/json
Authorization: Bearer {access_token}
```

**Request Body:**
```json
{
    "items": [
        {
            "menu_item_id": 1,
            "quantity": 2
        },
        {
            "menu_item_id": 2,
            "quantity": 1
        }
    ],
    "notes": "Extra spicy please",
    "delivery_address": "123 Main St, City",
    "phone_number": "+1234567890"
}
```

**Response (201 Created):**
```json
{
    "status": true,
    "message": "Order created successfully",
    "data": {
        "id": 1,
        "user_id": 1,
        "total_amount": 25.80,
        "status": "pending",
        "notes": "Extra spicy please",
        "delivery_address": "123 Main St, City",
        "phone_number": "+1234567890",
        "created_at": "2024-01-08T10:00:00.000000Z",
        "updated_at": "2024-01-08T10:00:00.000000Z",
        "user": {
            "id": 1,
            "username": "johndoe",
            "full_name": "John Doe"
        },
        "order_items": [
            {
                "id": 1,
                "order_id": 1,
                "menu_item_id": 1,
                "quantity": 2,
                "price": 9.20,
                "subtotal": 18.40,
                "menu_item": {
                    "id": 1,
                    "name": "Fresh Green Fruits Juice Combo"
                }
            }
        ]
    }
}
```

### Show Order
**Endpoint:** `GET /api/orders/{id}`

**Response (200 OK):**
```json
{
    "status": true,
    "message": "Order retrieved successfully",
    "data": {
        "id": 1,
        "user_id": 1,
        "total_amount": 25.80,
        "status": "pending",
        "notes": "Extra spicy please",
        "delivery_address": "123 Main St, City",
        "phone_number": "+1234567890",
        "created_at": "2024-01-08T10:00:00.000000Z",
        "updated_at": "2024-01-08T10:00:00.000000Z",
        "user": {
            "id": 1,
            "username": "johndoe",
            "full_name": "John Doe"
        },
        "order_items": [
            {
                "id": 1,
                "order_id": 1,
                "menu_item_id": 1,
                "quantity": 2,
                "price": 9.20,
                "subtotal": 18.40,
                "menu_item": {
                    "id": 1,
                    "name": "Fresh Green Fruits Juice Combo",
                    "image_path": "images/juice_combo.jpg"
                }
            }
        ]
    }
}
```

### Update Order
**Endpoint:** `PUT /api/orders/{id}`

**Request Body (Users can only cancel pending orders or update notes/address):**
```json
{
    "status": "cancelled",
    "notes": "Updated notes",
    "delivery_address": "Updated address",
    "phone_number": "+0987654321"
}
```

**Response (200 OK):**
```json
{
    "status": true,
    "message": "Order updated successfully",
    "data": {
        "id": 1,
        "user_id": 1,
        "total_amount": 25.80,
        "status": "cancelled",
        "notes": "Updated notes",
        "delivery_address": "Updated address",
        "phone_number": "+0987654321",
        "created_at": "2024-01-08T10:00:00.000000Z",
        "updated_at": "2024-01-08T10:05:00.000000Z",
        "user": {
            "id": 1,
            "username": "johndoe",
            "full_name": "John Doe"
        }
    }
}
```

### Delete Order
**Endpoint:** `DELETE /api/orders/{id}`

**Response (200 OK):**
```json
{
    "status": true,
    "message": "Order cancelled successfully"
}
```

**Note:** Only pending orders can be cancelled by users.

## Reviews Management (Protected Routes)

### List Reviews for Menu Item
**Endpoint:** `GET /api/reviews?menu_item_id={id}`

**Response (200 OK):**
```json
{
    "status": true,
    "message": "Reviews retrieved successfully",
    "data": [
        {
            "id": 1,
            "user_id": 1,
            "menu_item_id": 1,
            "rating": 5,
            "comment": "Amazing dish!",
            "created_at": "2024-01-08T10:00:00.000000Z",
            "user": {
                "id": 1,
                "username": "johndoe",
                "full_name": "John Doe"
            },
            "menu_item": {
                "id": 1,
                "name": "Fresh Green Fruits Juice Combo"
            }
        }
    ]
}
```

### Create Review
**Endpoint:** `POST /api/reviews`

**Request Body:**
```json
{
    "menu_item_id": 1,
    "rating": 5,
    "comment": "Amazing dish!"
}
```

**Note:** Users can only review each menu item once.

### Show Review
**Endpoint:** `GET /api/reviews/{id}`

**Response (200 OK):**
```json
{
    "status": true,
    "message": "Review retrieved successfully",
    "data": {
        "id": 1,
        "user_id": 1,
        "menu_item_id": 1,
        "rating": 5,
        "comment": "Amazing dish!",
        "created_at": "2024-01-08T10:00:00.000000Z",
        "updated_at": "2024-01-08T10:00:00.000000Z",
        "user": {
            "id": 1,
            "username": "johndoe",
            "full_name": "John Doe"
        },
        "menu_item": {
            "id": 1,
            "name": "Fresh Green Fruits Juice Combo"
        }
    }
}
```

### Update Review
**Endpoint:** `PUT /api/reviews/{id}`

**Request Body:**
```json
{
    "rating": "integer (optional, 1-5)",
    "comment": "string (optional, max:500)"
}
```

**Response (200 OK):**
```json
{
    "status": true,
    "message": "Review updated successfully",
    "data": {
        "id": 1,
        "user_id": 1,
        "menu_item_id": 1,
        "rating": 4,
        "comment": "Updated review comment",
        "created_at": "2024-01-08T10:00:00.000000Z",
        "updated_at": "2024-01-08T10:05:00.000000Z",
        "user": {
            "id": 1,
            "username": "johndoe",
            "full_name": "John Doe"
        },
        "menu_item": {
            "id": 1,
            "name": "Fresh Green Fruits Juice Combo"
        }
    }
}
```

### Delete Review
**Endpoint:** `DELETE /api/reviews/{id}`

**Response (200 OK):**
```json
{
    "status": true,
    "message": "Review deleted successfully"
}
```

### Get User Reviews
**Endpoint:** `GET /api/user/reviews`

**Response (200 OK):**
```json
{
    "status": true,
    "message": "User reviews retrieved successfully",
    "data": [
        {
            "id": 1,
            "user_id": 1,
            "menu_item_id": 1,
            "rating": 5,
            "comment": "Amazing dish!",
            "created_at": "2024-01-08T10:00:00.000000Z",
            "menu_item": {
                "id": 1,
                "name": "Fresh Green Fruits Juice Combo",
                "image_path": "images/juice_combo.jpg"
            }
        }
    ]
}
```

## Admin Endpoints (Admin Only)

**Note:** These endpoints require admin authentication and are not available for regular users.

### Admin: Get All Orders
**Endpoint:** `GET /api/admin/orders`

**Query Parameters:**
- `status` (optional): Filter by order status
- `user_id` (optional): Filter by user ID
- `date_from` (optional): Filter from date (YYYY-MM-DD)
- `date_to` (optional): Filter to date (YYYY-MM-DD)

### Admin: Update Order Status
**Endpoint:** `PUT /api/admin/orders/{id}/status`

**Request Body:**
```json
{
    "status": "pending|processing|delivered|cancelled"
}
```

### Admin: Get All Reviews
**Endpoint:** `GET /api/admin/reviews`

**Query Parameters:**
- `menu_item_id` (optional): Filter by menu item
- `rating` (optional): Filter by rating (1-5)

### Admin: Delete Review
**Endpoint:** `DELETE /api/admin/reviews/{id}`

## Pagination

All list endpoints support pagination:
- `GET /api/categories?page=1&per_page=15`
- `GET /api/menus?page=2&per_page=10`

Response includes pagination metadata:
```json
{
    "status": true,
    "message": "Data retrieved successfully",
    "data": {
        "current_page": 1,
        "data": [...],
        "first_page_url": "...",
        "from": 1,
        "last_page": 3,
        "last_page_url": "...",
        "links": [...],
        "next_page_url": "...",
        "path": "...",
        "per_page": 15,
        "prev_page_url": null,
        "to": 15,
        "total": 45
    }
}
```

## Rate Limiting

API endpoints are protected with rate limiting:
- **Authentication endpoints:** 10 requests per minute
- **General endpoints:** 60 requests per minute
- **Admin endpoints:** 120 requests per minute

## Error Responses

All error responses follow this format:
```json
{
    "status": false,
    "message": "Error description",
    "data": null
}
```

**Validation Error Example:**
```json
{
    "status": false,
    "message": "The given data was invalid.",
    "data": {
        "name": ["The name field is required."],
        "price": ["The price must be a number."]
    }
}
```

Common HTTP status codes:
- `200` - OK (successful requests)
- `201` - Created (resource created)
- `400` - Bad Request (validation errors)
- `401` - Unauthorized (invalid/missing token)
- `403` - Forbidden (insufficient permissions)
- `404` - Not Found (resource not found)
- `422` - Unprocessable Entity (business logic errors)
- `429` - Too Many Requests (rate limiting)
- `500` - Internal Server Error (server errors)

## Mobile App Integration Notes

1. **Always include proper headers:**
   - `Content-Type: application/json`
   - `Accept: application/json`
   - `Authorization: Bearer {token}` (for protected routes)

2. **Token Storage:** Store the `access_token` securely in your mobile app for authenticated requests.

3. **Error Handling:** Check the `status` field in responses. If `false`, handle the error appropriately.

4. **CORS:** The API is configured to accept requests from various origins including ngrok URLs.

5. **Offline Support:** Cache categories and menu items locally for offline viewing.

6. **Real-time Updates:** Consider implementing WebSocket connections for order status updates.

7. **Image Handling:** Menu item images are served from `/storage/app/public/images/` path.

## Testing the API

### Quick Start

1. **Start the server:**
   ```bash
   php artisan serve --host=127.0.0.1 --port=8000
   ```

2. **Run database migrations and seeders:**
   ```bash
   php artisan migrate:fresh --seed
   ```

3. **Test authentication:**
   ```bash
   # Register a new user
   curl -X POST http://localhost:8000/api/auth/register \
     -H "Content-Type: application/json" \
     -H "Accept: application/json" \
     -d '{"username":"testuser","password":"password123","full_name":"Test User","role":"staff"}'
   ```

### Test Accounts

**Admin Account:**
- Username: `admin`
- Password: `admin123`

**Staff Accounts:**
- Username: `john_doe`, `jane_smith`, `bob_wilson`
- Password: `password123`

### Testing Tools

You can test the API using:
- **Postman** (import `postman_collection.json`)
- **Insomnia** (REST client)
- **cURL commands** (command line)
- **Your mobile app HTTP client**

### Example API Workflow

```bash
# 1. Register a new user
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"username":"testuser","password":"password123","full_name":"Test User","role":"staff"}'

# 2. Login to get token
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{"username":"testuser","password":"password123"}'

# 3. Get categories (replace YOUR_TOKEN with actual token)
curl -X GET http://localhost:8000/api/categories \
  -H "Accept: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN"

# 4. Get menu items
curl -X GET http://localhost:8000/api/menus \
  -H "Accept: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN"

# 5. Place an order
curl -X POST http://localhost:8000/api/orders \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{
    "items": [
      {"menu_item_id": 1, "quantity": 2},
      {"menu_item_id": 2, "quantity": 1}
    ],
    "notes": "Extra spicy please",
    "delivery_address": "123 Main St, City",
    "phone_number": "+1234567890"
  }'

# 6. Add a review
curl -X POST http://localhost:8000/api/reviews \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -d '{
    "menu_item_id": 1,
    "rating": 5,
    "comment": "Amazing dish!"
  }'
```

### Database Reset

To reset the database with fresh test data:
```bash
php artisan migrate:fresh --seed
```

This will create:
- 1 Admin user
- 3 Test users
- 8 Categories (Fruits, Vegetables, Beverages, etc.)
- 8 Menu items with sample data
- Sample reviews and ratings

## Deployment Guide

### Environment Setup

1. **Clone the repository:**
   ```bash
   git clone <repository-url>
   cd websayur
   ```

2. **Install dependencies:**
   ```bash
   composer install
   npm install
   ```

3. **Environment configuration:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database setup:**
   ```bash
   # Configure your database in .env file
   php artisan migrate:fresh --seed
   ```

5. **Storage setup:**
   ```bash
   php artisan storage:link
   ```

### Production Deployment

1. **Web Server Configuration:**
   - Apache/Nginx with PHP 8.1+
   - Configure virtual host to `public/` directory

2. **Environment Variables:**
   ```env
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://yourdomain.com

   DB_CONNECTION=mysql
   DB_HOST=your-db-host
   DB_DATABASE=websayur
   DB_USERNAME=your-db-user
   DB_PASSWORD=your-db-password

   SANCTUM_STATEFUL_DOMAINS=yourdomain.com
   ```

3. **SSL Certificate:**
   - Enable HTTPS for secure API communication
   - Configure CORS for mobile app domains

4. **File Permissions:**
   ```bash
   chown -R www-data:www-data storage/
   chown -R www-data:www-data bootstrap/cache/
   chmod -R 775 storage/
   chmod -R 775 bootstrap/cache/
   ```

5. **Queue Workers (Optional):**
   ```bash
   php artisan queue:work
   ```

### Monitoring & Maintenance

1. **Logs:** Check `storage/logs/laravel.log`
2. **Database Backup:** Regular backups of orders and user data
3. **Performance:** Monitor API response times
4. **Rate Limiting:** Adjust limits based on usage patterns

### API Versioning

Current API version: **v1**
- Base URL: `/api/v1/` (future versions)
- Backward compatibility maintained
- Deprecation notices provided for breaking changes

## Support

For API support and questions:
- **Documentation:** This document
- **Issues:** GitHub Issues
- **Email:** api-support@websayur.com

## Changelog

### Version 1.0.0
- Initial release
- Complete CRUD operations for all resources
- User authentication and authorization
- Order management system
- Review and rating system
- Admin dashboard integration

---

**Last Updated:** January 2026
**API Version:** 1.0.0
**Laravel Version:** 11.x
**PHP Version:** 8.1+