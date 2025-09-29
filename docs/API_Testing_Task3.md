# 🧪 API Testing Guide for Task 3

## Authentication Endpoints

### 1. Login Test
```bash
curl -X POST http://127.0.0.1:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "developer@chocolateshop.com",
    "password": "developer123"
  }'
```

### 2. Get User Info (requires token)
```bash
curl -X GET http://127.0.0.1:8000/api/auth/user \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

### 3. Logout (requires token)
```bash
curl -X POST http://127.0.0.1:8000/api/auth/logout \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

## Test Users Created

| Role | Email | Password |
|------|-------|----------|
| Developer (Main Admin) | developer@chocolateshop.com | developer123 |
| Manager | manager@chocolateshop.com | manager123 |
| Cashier | cashier1@chocolateshop.com | cashier123 |
| Cashier | cashier2@chocolateshop.com | cashier123 |

## Role Permissions

### Developer (Full Access)
- All user management operations
- All category/product operations
- All transaction operations
- All payment method operations
- All reports access
- System administration

### Manager
- User creation, read, update (no delete)
- Full category/product management
- Transaction creation, read, update (no delete)
- Payment method read/update
- Reports access

### Cashier
- Product read only
- Transaction creation and read
- Payment method read only

## Testing Instructions

1. **Start the Laravel server** (should be running on http://127.0.0.1:8000)
2. **Test login** with any of the test users above
3. **Copy the token** from the login response
4. **Use the token** in subsequent API calls
5. **Test role permissions** by trying different endpoints with different user roles

## Expected Response Format

### Success Response
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": {
      "id": 1,
      "name": "Developer Admin",
      "email": "developer@chocolateshop.com",
      "role": "developer",
      "last_login_at": "2025-09-29T23:02:00.000000Z"
    },
    "token": "1|abc123...",
    "abilities": ["user:create", "user:read", ...]
  }
}
```

### Error Response
```json
{
  "success": false,
  "message": "Invalid credentials"
}
```