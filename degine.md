

# 🎨 KATYURA ELITE — WordPress Frontend Markdown

---

# 👗 1. Website Identity

**Name:** KATYURA ELITE
**Tagline:** *“Luxury Crafted for the Exceptional Woman”*
**Purpose:** Showcase exclusive, handcrafted women’s couture collections and bespoke designs online.

---

# 🏗 2. Frontend Tech Stack

* **WordPress + Gutenberg / Elementor**
* **TailwindCSS / Custom CSS**
* **Swiper.js / Slick Slider** (for carousels)
* **AOS.js** (scroll animations)
* **Contact Form 7 / WPForms** (forms)

---

# 🌐 3. WordPress Theme / Project Structure

```
/wp-content/themes/katyura-elite
  /assets
    /images
    /fonts
    /css
    /js
  /templates
    header.php
    footer.php
    home.php
    page-collections.php
    page-about.php
    page-bespoke.php
    page-contact.php
    single-collection.php
  /inc
    custom-post-types.php
    enqueue-scripts.php
    theme-functions.php
```

---

# 📌 4. MAIN PAGES & SECTIONS

## 4.1 Home Page (`home.php` / Gutenberg blocks)

**Sections**:

1. Hero Banner

   * Full-width image (ASTRA NOIR)
   * Overlay text:

     ```
     INTRODUCING ASTRA NOIR
     Celestial Elegance. Limitless Luxury.
     [DISCOVER THE COLLECTION]
     ```
   * CTA button styling: luxury hover effect

2. Signature Couture

   * 3-column grid (Evening / Bridal / Resort)
   * Hover overlay: `View Details`
   * Connect to **Collections CPT** (dynamic)

3. Brand Essence

   * Title: `THE ESSENCE OF KATYURA ELITE`
   * Subtitle: `Luxury. Exclusivity. Artistry. Designed by Yogesh Katyura`
   * CTA: `LEARN MORE`

4. Featured Collections

   * Latest 3–4 couture pieces from **Collections CPT**
   * Lightbox popup for images

5. Footer

   * Left: About / Behind the Scenes
   * Right: Newsletter signup
   * Social icons: Instagram, Pinterest, Facebook

---

## 4.2 Collections Page (`page-collections.php`)

* Custom Post Type: **Collection**
* Taxonomy: Category → Evening, Bridal, Resort
* Grid layout (3–4 per row)
* Hover overlay: `View Details`
* Pagination or “Load More”

---

## 4.3 About Page (`page-about.php`)

* Brand story
* Designer philosophy
* Atelier photography section
* Call-to-action: `Request Private Consultation`

---

## 4.4 Bespoke / Private Orders Page (`page-bespoke.php`)

* Form for custom orders
* Fields: Name, Email, Phone, Preferred Date, Notes
* Calendar picker integration
* Submit → Notification email to admin

---

## 4.5 Contact Page (`page-contact.php`)

* Contact form (WPForms)
* Email / WhatsApp links
* Studio location (Google Maps embed)
* Social media links

---

# 👤 5. User Account / Dashboard

* Use **WordPress User Registration & Login**
* Dashboard:

  * Upcoming appointments
  * Past orders / collections
  * Profile edit
* Tabs: Dashboard | Book Appointment | Orders | Profile

---

# 🧩 6. Reusable UI Components

* Buttons (Primary / Secondary)
* Input fields / textareas / dropdowns
* Modals for confirmations
* Notification Toasts
* Image cards / collection grids
* Loaders / spinners

---

# 📱 7. Mobile Responsive Rules

* Hamburger menu for header
* Grid sections stack vertically on mobile
* Carousel swipe for collections
* Forms single-column layout
* CTA buttons full-width on small screens

---

# 🎯 8. WordPress Custom Post Types (CPT)

1. **Collection**

   * Fields: Title, Description, Image, Category, Price, Limited Edition (Yes/No)
2. **Appointment / Bespoke Requests**

   * Fields: Name, Email, Phone, Date, Notes, Status (Pending / Approved / Completed)

---

# 🚀 9. Frontend User Flow

```
Home → Learn Brand → Browse Collections → Register/Login → Book Private Appointment → Await Approval → Receive Confirmation → View Orders
```

---

# ✅ 10. Development Notes

* Build **frontend first** only: hero, sections, CPT display, forms layout
* Ensure all templates are **Gutenberg / Elementor compatible**
* Dynamic content pulled via **CPT or WordPress loops**
* Styling: luxury, minimalist, editorial feel
* Animate with **AOS.js** for subtle fade-in and hover effects

---

# ⚡ 11. Next Steps (Backend Part 2)

* Connect CPT to admin dashboards
* Manage user appointments / approvals
* Email notifications / confirmation
* WooCommerce integration for product sales (optional)

---

This Markdown is **WordPress-ready**, covers **all frontend templates, CPTs, user flows, UI components, responsive rules**, and is structured for an AI agent to **start building immediately**.

---

If you want, I can **also create a visual sitemap + frontend block diagram** so your AI agent can **see all pages, sections, and CPTs in one glance** — which speeds up WordPress frontend creation.

Do you want me to create that visual diagram next?
