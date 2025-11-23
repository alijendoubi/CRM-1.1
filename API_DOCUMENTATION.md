# API Documentation - CRM Renovation

Base URL: `http://localhost:8000/api`

All authenticated endpoints require a Bearer token in the Authorization header:
```
Authorization: Bearer {access_token}
```

---

## Authentication

### POST /auth/login
Login with email and password.

**Request:**
```json
{
  "email": "admin@crm.local",
  "password": "password"
}
```

**Response:**
```json
{
  "access_token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
  "token_type": "bearer",
  "expires_in": 3600,
  "user": {
    "id": 1,
    "email": "admin@crm.local",
    "first_name": "Admin",
    "last_name": "User",
    "roles": [...]
  }
}
```

### POST /auth/register
Register a new user.

**Request:**
```json
{
  "first_name": "John",
  "last_name": "Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123",
  "phone": "+33123456789"
}
```

### GET /auth/me
Get authenticated user information. Requires authentication.

### POST /auth/refresh
Refresh JWT token. Requires authentication.

### POST /auth/logout
Logout user. Requires authentication.

---

## Leads

### GET /leads
Get paginated list of leads with filters.

**Query Parameters:**
- `status` - Filter by status (new, contacted, qualified, etc.)
- `source` - Filter by source (website, phone, email, etc.)
- `assigned_to` - Filter by assigned user ID
- `per_page` - Results per page (default: 15)
- `page` - Page number
- `sort` - Sort field (created_at, last_contact_at, estimated_value)

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "first_name": "Jane",
      "last_name": "Smith",
      "email": "jane@example.com",
      "phone": "+33123456789",
      "status": "new",
      "source": "website",
      "assigned_to": 2,
      "created_at": "2024-01-15T10:30:00Z"
    }
  ],
  "meta": {
    "current_page": 1,
    "per_page": 15,
    "total": 50
  }
}
```

### POST /leads
Create a new lead.

**Request:**
```json
{
  "first_name": "Jane",
  "last_name": "Smith",
  "email": "jane@example.com",
  "phone": "+33123456789",
  "address": "123 Main St",
  "city": "Paris",
  "postal_code": "75001",
  "source": "website",
  "interest_type": "PAC",
  "estimated_value": 15000,
  "notes": "Interested in heat pump installation",
  "assigned_to": 2
}
```

### GET /leads/{id}
Get specific lead details with relationships.

**Response:**
```json
{
  "id": 1,
  "first_name": "Jane",
  "last_name": "Smith",
  "email": "jane@example.com",
  "phone": "+33123456789",
  "status": "qualified",
  "assigned_user": {...},
  "activities": [...],
  "documents": [...],
  "project": null
}
```

### PUT /leads/{id}
Update lead information.

### DELETE /leads/{id}
Delete a lead (soft delete).

### GET /leads/statistics
Get lead statistics.

**Response:**
```json
{
  "total": 150,
  "by_status": {
    "new": 45,
    "contacted": 30,
    "qualified": 25,
    "won": 20,
    "lost": 30
  },
  "by_source": {
    "website": 60,
    "phone": 40,
    "email": 30,
    "referral": 20
  },
  "total_value": 450000,
  "recent": 15
}
```

### POST /leads/{id}/convert
Convert lead to project.

### POST /leads/{id}/assign
Assign lead to user.

**Request:**
```json
{
  "user_id": 3
}
```

---

## Projects

### GET /projects
Get paginated list of projects with filters.

**Query Parameters:**
- `status` - Filter by status
- `type` - Filter by type (pac, ite, combles)
- `manager_id` - Filter by project manager
- `per_page` - Results per page
- `page` - Page number

### POST /projects
Create a new project.

**Request:**
```json
{
  "lead_id": 5,
  "manager_id": 2,
  "type": "pac",
  "title": "Heat Pump Installation - Smith Residence",
  "description": "Install air-source heat pump",
  "address": "123 Main St",
  "city": "Paris",
  "postal_code": "75001",
  "estimated_value": 15000,
  "technical_details": {
    "surface_area": 120,
    "equipment": "Daikin 12kW",
    "installation_complexity": "medium"
  },
  "start_date": "2024-02-01",
  "notes": "Customer prefers morning installations"
}
```

### GET /projects/{id}
Get project details.

### PUT /projects/{id}
Update project.

### DELETE /projects/{id}
Delete project.

### GET /projects/statistics
Get project statistics.

### PATCH /projects/{id}/status
Update project status.

**Request:**
```json
{
  "status": "in_progress"
}
```

---

## Calendar Events

### GET /calendar/events
Get calendar events.

**Query Parameters:**
- `start_date` - Filter events from date
- `end_date` - Filter events until date
- `type` - Filter by event type

### POST /calendar/events
Create calendar event.

**Request:**
```json
{
  "title": "Technical Visit - Smith",
  "description": "Initial site assessment",
  "type": "visit",
  "start_at": "2024-02-15T14:00:00Z",
  "end_at": "2024-02-15T16:00:00Z",
  "location": "123 Main St, Paris",
  "attendees": [2, 5],
  "eventable_type": "App\\Models\\Project",
  "eventable_id": 3
}
```

### GET /calendar/events/{id}
Get event details.

### PUT /calendar/events/{id}
Update event.

### DELETE /calendar/events/{id}
Delete event.

### POST /calendar/sync/google
Sync with Google Calendar.

### POST /calendar/sync/outlook
Sync with Outlook Calendar.

---

## Documents

### GET /documents
Get list of documents with filters.

**Query Parameters:**
- `type` - Filter by document type
- `documentable_type` - Filter by related model type
- `documentable_id` - Filter by related model ID

### POST /documents/upload
Upload a document.

**Request:** (multipart/form-data)
```
file: [File]
name: "Contract - Smith Project"
type: "contract"
documentable_type: "App\Models\Project"
documentable_id: 3
```

### GET /documents/{id}
Get document metadata.

### GET /documents/{id}/download
Download document file.

### DELETE /documents/{id}
Delete document.

### POST /documents/{id}/sign
Request electronic signature.

**Request:**
```json
{
  "provider": "yousign",
  "signers": [
    {
      "email": "customer@example.com",
      "first_name": "John",
      "last_name": "Doe"
    }
  ]
}
```

---

## Users (Admin Only)

### GET /users
Get list of users.

### POST /users
Create new user.

**Request:**
```json
{
  "first_name": "John",
  "last_name": "Doe",
  "email": "john@crm.local",
  "password": "password123",
  "phone": "+33123456789",
  "is_active": true
}
```

### GET /users/{id}
Get user details.

### PUT /users/{id}
Update user.

### DELETE /users/{id}
Delete user.

### POST /users/{id}/roles
Assign role to user.

**Request:**
```json
{
  "role": "sales_representative"
}
```

### DELETE /users/{id}/roles/{role}
Remove role from user.

---

## Dashboard

### GET /dashboard/statistics
Get dashboard statistics.

**Response:**
```json
{
  "leads": {
    "total": 150,
    "new_this_month": 15,
    "conversion_rate": 25.5
  },
  "projects": {
    "active": 45,
    "completed_this_month": 8
  },
  "revenue": {
    "this_month": 120000,
    "this_year": 850000
  }
}
```

### GET /dashboard/recent-activities
Get recent activities.

**Response:**
```json
{
  "activities": [
    {
      "id": 1,
      "type": "lead_created",
      "description": "New lead: Jane Smith",
      "user": {...},
      "created_at": "2024-01-15T10:30:00Z"
    }
  ]
}
```

---

## Error Responses

### 401 Unauthorized
```json
{
  "error": "Unauthenticated"
}
```

### 403 Forbidden
```json
{
  "error": "This action is unauthorized"
}
```

### 422 Validation Error
```json
{
  "errors": {
    "email": ["The email field is required"],
    "password": ["The password must be at least 6 characters"]
  }
}
```

### 404 Not Found
```json
{
  "error": "Resource not found"
}
```

### 500 Server Error
```json
{
  "error": "Internal server error"
}
```

---

## Rate Limiting

API endpoints are rate-limited to:
- **Public endpoints**: 60 requests per minute
- **Authenticated endpoints**: 120 requests per minute

Rate limit headers are included in responses:
```
X-RateLimit-Limit: 120
X-RateLimit-Remaining: 115
```

---

## Pagination

All list endpoints support pagination with these query parameters:
- `page` - Page number (default: 1)
- `per_page` - Items per page (default: 15, max: 100)

Response includes pagination metadata:
```json
{
  "data": [...],
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 5,
    "per_page": 15,
    "to": 15,
    "total": 75
  }
}
```

---

## Filtering & Sorting

Many endpoints support filtering and sorting via query parameters:

**Filtering:**
```
GET /leads?status=qualified&source=website
```

**Sorting:**
```
GET /leads?sort=-created_at  (descending)
GET /leads?sort=created_at   (ascending)
```

**Including relationships:**
```
GET /leads?include=assignedUser,activities
```
