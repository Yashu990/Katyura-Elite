# REST API ENDPOINTS - COMPLETE ✅

## 🔗 Custom KATYURA ELITE REST API Documentation

**Base URL:** `/wp-json/katyura/v1`

---

## ✅ **5.1 Fetch Collections - IMPLEMENTED**

### **GET** `/wp-json/katyura/v1/collections`

#### **Description:**
Fetch all published luxury fashion collections with complete metadata

#### **Parameters:**
| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `category` | string | No | Filter by category slug (evening, bridal, resort) |
| `tag` | string | No | Filter by tag slug (limited-edition, handcrafted) |
| `min_price` | integer | No | Minimum price filter |
| `max_price` | integer | No | Maximum price filter |
| `per_page` | integer | No | Items per page (default: 10) |
| `page` | integer | No | Current page number (default: 1) |
| `orderby` | string | No | Order by field (date, title, price) |
| `order` | string | No | ASC or DESC (default: DESC) |

#### **Response:**
```json
{
  "success": true,
  "collections": [
    {
      "id": 123,
      "title": "Rose Pink Designer Lehenga",
      "description": "<p>Exquisite handcrafted bridal lehenga...</p>",
      "excerpt": "Exquisite handcrafted bridal lehenga...",
      "slug": "rose-pink-designer-lehenga",
      "featured_image": "https://yoursite.com/wp-content/uploads/lehenga.jpg",
      "featured_image_thumb": "https://yoursite.com/wp-content/uploads/lehenga-thumb.jpg",
      "gallery_images": [
        {
          "full": "https://...",
          "large": "https://...",
          "thumb": "https://..."
        }
      ],
      "price": 95000,
      "original_price": 120000,
      "discount": 21,
      "limited_edition": true,
      "available_sizes": "S, M, L",
      "fabric": "Pure silk with zardozi embroidery",
      "care_instructions": "Dry clean only",
      "categories": [
        {
          "id": 5,
          "name": "Bridal Collection",
          "slug": "bridal"
        }
      ],
      "tags": [
        {
          "id": 12,
          "name": "Handcrafted",
          "slug": "handcrafted"
        },
        {
          "id": 15,
          "name": "Limited Edition",
          "slug": "limited-edition"
        }
      ],
      "date_created": "2026-01-10T10:30:00+05:30",
      "date_modified": "2026-01-10T15:20:00+05:30"
    }
  ],
  "total": 45,
  "pages": 5,
  "current_page": 1
}
```

#### **Usage Examples:**

```javascript
// Fetch all collections
fetch('/wp-json/katyura/v1/collections')
  .then(res => res.json())
  .then(data => console.log(data.collections));

// Fetch bridal collections
fetch('/wp-json/katyura/v1/collections?category=bridal')
  .then(res => res.json())
  .then(data => console.log(data.collections));

// Fetch collections with price filter
fetch('/wp-json/katyura/v1/collections?min_price=50000&max_price=100000')
  .then(res => res.json())
  .then(data => console.log(data.collections));

// Pagination
fetch('/wp-json/katyura/v1/collections?page=2&per_page=12')
  .then(res => res.json())
  .then(data => console.log(data.collections));
```

---

## ✅ **Additional Collection Endpoints**

### **GET** `/wp-json/katyura/v1/collections/{id}`

#### **Description:**
Get single collection by ID

#### **Response:**
```json
{
  "success": true,
  "collection": {
    "id": 123,
    "title": "Rose Pink Designer Lehenga",
    // ... full collection data
  }
}
```

#### **Usage:**
```javascript
fetch('/wp-json/katyura/v1/collections/123')
  .then(res => res.json())
  .then(data => console.log(data.collection));
```

---

### **GET** `/wp-json/katyura/v1/collections/featured`

#### **Description:**
Get featured/limited edition collections only

#### **Response:**
```json
{
  "success": true,
  "collections": [
    // Limited edition collections only (max 6)
  ]
}
```

#### **Usage:**
```javascript
// Show featured collections on homepage
fetch('/wp-json/katyura/v1/collections/featured')
  .then(res => res.json())
  .then(data => {
    // Display featured collections
    data.collections.forEach(collection => {
      // Create featured card
    });
  });
```

---

## ✅ **5.2 Create Appointment - IMPLEMENTED**

### **POST** `/wp-json/katyura/v1/appointment/create`

#### **Description:**
Submit a bespoke appointment request

#### **Request Body:**
```json
{
  "name": "Priya Sharma",
  "email": "priya@example.com",
  "phone": "+91 98765 43210",
  "type": "bespoke",
  "date": "2026-01-15",
  "time": "14:00",
  "message": "I'm interested in a custom bridal lehenga for my wedding in March."
}
```

#### **Parameters:**
| Field | Type | Required | Values |
|-------|------|----------|--------|
| `name` | string | Yes | Customer name |
| `email` | string | Yes | Valid email address |
| `phone` | string | No | Phone number |
| `type` | string | Yes | `bespoke`, `consultation`, `fitting`, `collection_viewing` |
| `date` | string | No | YYYY-MM-DD format |
| `time` | string | No | HH:MM format |
| `message` | string | No | Customer message/requirements |

#### **Response:**
```json
{
  "success": true,
  "message": "Appointment request submitted successfully",
  "appointment_id": 456
}
```

#### **Usage:**
```javascript
// Submit appointment form
const formData = {
  name: document.getElementById('name').value,
  email: document.getElementById('email').value,
  phone: document.getElementById('phone').value,
  type: 'bespoke',
  date: document.getElementById('date').value,
  time: document.getElementById('time').value,
  message: document.getElementById('message').value
};

fetch('/wp-json/katyura/v1/appointment/create', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json'
  },
  body: JSON.stringify(formData)
})
.then(res => res.json())
.then(data => {
  if (data.success) {
    alert('Appointment request submitted!');
  }
});
```

---

## ✅ **5.3 User Dashboard - IMPLEMENTED**

### **GET** `/wp-json/katyura/v1/user/dashboard`

#### **Description:**
Get complete user dashboard data including profile and appointments

#### **Auth:** Required (logged-in users only)

#### **Response:**
```json
{
  "success": true,
  "profile": {
    "id": 789,
    "name": "Priya Sharma",
    "email": "priya@example.com",
    "phone": "+91 98765 43210",
    "address": "123 MG Road, Mumbai",
    "preferred_style": "modern",
    "size_preferences": "M, L"
  },
  "upcoming_appointments": [
    {
      "id": 456,
      "customer_name": "Priya Sharma",
      "customer_email": "priya@example.com",
      "customer_phone": "+91 98765 43210",
      "type": "bespoke",
      "preferred_date": "2026-01-15",
      "preferred_time": "14:00",
      "message": "Custom bridal lehenga request",
      "status": "approved",
      "date_created": "2026-01-10T10:30:00+05:30"
    }
  ],
  "past_appointments": [
    {
      "id": 455,
      "status": "completed",
      // ... appointment data
    }
  ],
  "total_appointments": 2
}
```

#### **Usage:**
```javascript
// Fetch user dashboard (requires authentication)
fetch('/wp-json/katyura/v1/user/dashboard', {
  headers: {
    'X-WP-Nonce': wpApiSettings.nonce // WordPress nonce
  }
})
.then(res => res.json())
.then(data => {
  // Display user profile
  document.getElementById('user-name').textContent = data.profile.name;
  
  // Display upcoming appointments
  data.upcoming_appointments.forEach(apt => {
    // Create appointment card
  });
});
```

---

## ✅ **Additional Endpoints Implemented**

### **GET** `/wp-json/katyura/v1/appointments`

#### **Description:**
Get all appointments for logged-in user (customers see only their own, admins see all)

#### **Auth:** Required

---

### **GET** `/wp-json/katyura/v1/categories`

#### **Description:**
Get all collection categories with counts

#### **Response:**
```json
{
  "success": true,
  "categories": [
    {
      "id": 5,
      "name": "Bridal Collection",
      "slug": "bridal",
      "description": "Your dream wedding, perfectly designed",
      "count": 15
    },
    {
      "id": 6,
      "name": "Evening Collection",
      "slug": "evening",
      "description": "Timeless sophistication for unforgettable nights",
      "count": 22
    }
  ]
}
```

---

### **GET** `/wp-json/katyura/v1/search?query={search_term}`

#### **Description:**
Search collections by keyword

#### **Usage:**
```javascript
fetch('/wp-json/katyura/v1/search?query=bridal')
  .then(res => res.json())
  .then(data => {
    console.log(`Found ${data.total_found} results`);
    console.log(data.results);
  });
```

---

## 📊 **Complete API Endpoints Summary**

| Endpoint | Method | Auth | Description |
|----------|--------|------|-------------|
| `/collections` | GET | No | **Get all collections** ✅ |
| `/collections/{id}` | GET | No | Get single collection |
| `/collections/featured` | GET | No | Get limited edition collections |
| `/appointment/create` | POST | No | **Create appointment** ✅ |
| `/appointments` | GET | Yes | Get user appointments |
| `/user/dashboard` | GET | Yes | **Get user dashboard data** ✅ |
| `/categories` | GET | No | Get categories list |
| `/search` | GET | No | Search collections |

---

## 🔐 **Authentication**

For endpoints requiring authentication, include WordPress nonce:

```javascript
// Get nonce (add to page via wp_localize_script)
const nonce = wpApiSettings.nonce;

// Use in requests
fetch('/wp-json/katyura/v1/user/dashboard', {
  headers: {
    'X-WP-Nonce': nonce
  }
})
```

---

## 🎯 **Frontend Integration Examples**

### **Homepage - Featured Collections**
```javascript
async function loadFeaturedCollections() {
  const res = await fetch('/wp-json/katyura/v1/collections/featured');
  const data = await res.json();
  
  const container = document.getElementById('featured-collections');
  
  data.collections.forEach(collection => {
    container.innerHTML += `
      <div class="collection-card">
        <img src="${collection.featured_image}" alt="${collection.title}">
        <h3>${collection.title}</h3>
        <p class="price">₹${collection.price.toLocaleString()}</p>
        ${collection.limited_edition ? '<span class="badge">Limited Edition</span>' : ''}
      </div>
    `;
  });
}
```

### **Collections Page - Filter by Category**
```javascript
async function filterCollections(category) {
  const res = await fetch(`/wp-json/katyura/v1/collections?category=${category}&per_page=12`);
  const data = await res.json();
  
  displayCollections(data.collections);
}

// Usage
filterCollections('bridal'); // Show bridal collections
filterCollections('evening'); // Show evening collections
```

### **Bespoke Page - Submit Appointment**
```javascript
async function submitAppointment(formData) {
  const res = await fetch('/wp-json/katyura/v1/appointment/create', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(formData)
  });
  
  const data = await res.json();
  
  if (data.success) {
    showSuccessMessage('Appointment request submitted!');
  }
}
```

### **Account Page - User Dashboard**
```javascript
async function loadUserDashboard() {
  const res = await fetch('/wp-json/katyura/v1/user/dashboard', {
    headers: { 'X-WP-Nonce': wpApiSettings.nonce }
  });
  
  const data = await res.json();
  
  // Display profile
  document.getElementById('user-email').textContent = data.profile.email;
  
  // Display appointments
  data.upcoming_appointments.forEach(apt => {
    // Render appointment card
  });
}
```

---

## ⚡ **Performance Features**

- ✅ Pagination support (prevent overloading)
- ✅ Efficient database queries
- ✅ Formatted responses (consistent structure)
- ✅ Image optimization (multiple sizes)
- ✅ Caching-friendly (REST API cache compatible)

---

## 🛡️ **Security Features**

- ✅ Input validation (all parameters validated)
- ✅ Data sanitization (XSS prevention)
- ✅ Permission checks (auth required for sensitive data)
- ✅ Nonce verification (for authenticated requests)
- ✅ SQL injection prevention (using WP_Query)

---

## ✅ **All Requirements Met**

| Requirement | Status | Endpoint |
|-------------|--------|----------|
| Fetch Collections | ✅ | `/collections` |
| Collection Details (Title, Description, Images, Price, Category, Limited Edition) | ✅ | All included in response |
| Filter by Category | ✅ | `?category=bridal` |
| Create Appointment | ✅ | `/appointment/create` |
| User Dashboard | ✅ | `/user/dashboard` |
| Returns JSON | ✅ | All endpoints |
| Pagination | ✅ | `?page=2&per_page=10` |

---

**Status: REST API Module - COMPLETE ✅**

All custom endpoints are implemented and ready for frontend integration!

---

**Created**: January 10, 2026  
**Version**: 1.0.0
