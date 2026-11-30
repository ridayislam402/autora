# AUTORA — Premium Automotive & Car Showroom Website
> **"Drive Beyond Ordinary."**  
> A bespoke, luxury automotive digital experience designed for premier car showrooms, automobile dealerships, and vehicle importers in **Dhaka, Bangladesh**.

Showcased as a portfolio masterpiece under **[Webmaker](https://trywebmaker.com/)**.

---

## 💎 Brand Identity & Visual Design

- **Brand Name**: AUTORA
- **Tagline**: Drive Beyond Ordinary.
- **Theme**: Cinematic Luxury Dark Automotive Palette
  - **Primary Background**: `#090B0F`
  - **Secondary Background**: `#11151C`
  - **Card Background**: `#171D26`
  - **Accent Gold**: `#D6AD60`
  - **Primary Text**: `#FFFFFF`
  - **Secondary Text**: `#A5AAB4`
  - **Borders**: `rgba(255, 255, 255, 0.10)`
- **Typography**:
  - Headings: `Space Grotesk`
  - Body: `Inter`
- **Bangladeshi Showroom Features**:
  - Currency: BDT (৳) formatted in Lakh and Crore (e.g., `৳ 4.85 Crore`, `৳ 85.00 Lakh`)
  - Dhaka Showroom Locations: **Gulshan-2** & **Tejgaon Industrial Area**
  - Hotline & WhatsApp Concierge: `+880 1711-987654`
  - Japanese Auction Sheet Verification (USS, TAA, CAA Grade 4.5 & 5.0)
  - BRTA Fast Registration & Bank Car Loan Assistance

---

## 🚀 Live Demo & Local Running

### Option 1: Double-Click Launcher (Windows)
Double-click [`start-server.bat`](file:///f:/Riday/Others/Anti%20Gravity/autora/start-server.bat).  
It automatically finds the local PHP 8.3 build, launches the showroom server at `http://localhost:8000`, and opens your browser.

### Option 2: PowerShell Terminal
```powershell
& "F:\Riday\Others\Anti Gravity\car\php\php.exe" -S localhost:8000 -t "F:\Riday\Others\Anti Gravity\autora"
```
Then open: **`http://localhost:8000`**

---

## 🔐 Admin Dashboard

Access the administrative console at:  
👉 **`http://localhost:8000/admin/login.php`**

- **Default Username**: `admin`
- **Default Password**: `admin123`

### Admin Features:
1. **Dashboard Overview**: Metrics on inventory count, pending test drives, consignments, customer leads, and Chart.js brand distribution graphs.
2. **Vehicle Management**: Add, edit, delete, toggle featured status, update prices in BDT, upload photos, and update showroom availability (`Available`, `Booked`, `Sold`).
3. **Test Drive Bookings**: View customer requests with date/time slots, customer phone numbers, update status (`Pending`, `Confirmed`, `Completed`, `Cancelled`), and save internal staff notes.
4. **Sell Your Car / Consignments**: Review customer vehicle submissions with owner contacts, specs, and asking prices in BDT.
5. **Customer Inquiries**: Manage incoming buyer leads and inquiries.
6. **Brand & Category Management**: Add and curate automotive marquees and vehicle classes.
7. **Website Settings**: Configure hotline numbers, WhatsApp numbers, showroom physical addresses, and social media URLs.

---

## 🌐 Hostinger Shared Hosting Deployment (No Command Line Needed)

Follow these simple steps using Hostinger's **hPanel**, **File Manager**, and **phpMyAdmin**:

### Step 1: Create the MySQL Database in Hostinger
1. Log in to your **Hostinger hPanel**.
2. Navigate to **Databases** → **MySQL Databases**.
3. Create a new database:
   - Database Name: e.g. `u123456_autora`
   - Username: e.g. `u123456_autora`
   - Password: Choose a strong password.
4. Click **Create**.

### Step 2: Import the Database Schema & Seeds via phpMyAdmin
1. In Hostinger hPanel, click **Enter phpMyAdmin** next to your new database.
2. Click the **Import** tab at the top.
3. Click **Choose File** and select `database.sql` from the `autora` folder.
4. Scroll to the bottom and click **Go** / **Import**.
   *(All 11 tables and 12 luxury vehicles will be created and populated automatically!)*

### Step 3: Configure Database Credentials
1. In Hostinger File Manager, open `/includes/database.php` (or set environment variables in Hostinger).
2. Update lines 11–15 with your Hostinger database details:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_PORT', '3306');
   define('DB_NAME', 'u123456_autora');
   define('DB_USER', 'u123456_autora');
   define('DB_PASS', 'YOUR_STRONG_PASSWORD');
   ```

### Step 4: Upload Website Files
1. In Hostinger File Manager, go to `public_html/`.
2. Upload the contents of the `autora/` folder.
3. Ensure the folder permissions for `uploads/` are set to `755` (or writable).
4. Visit your domain: `https://yourdomain.com` — your luxury showroom is live!

---

## 📁 Project Architecture

```
/autora
    ├── assets/
    │   ├── css/
    │   │   └── style.css            # Luxury automotive dark design tokens & UI
    │   ├── js/
    │   │   └── main.js              # GSAP animations, vehicle showcase switcher, counters
    │   └── images/
    │       └── cars/                # High-res luxury vehicle photos
    ├── config/
    │   └── config.php               # Environment base URL, brand info, BDT currency formatter
    ├── data/                        # SQLite fallback directory for zero-config local run
    ├── includes/
    │   ├── header.php               # Sticky navbar, announcement topbar & mobile drawer
    │   ├── footer.php               # Footer, social links, Webmaker portfolio credit
    │   ├── database.php             # Robust PDO MySQL connection with auto-seeding
    │   └── functions.php            # Security (CSRF, sanitization), vehicle filters query builder
    ├── admin/
    │   ├── admin-header.php         # Admin dark navigation sidebar & topbar
    │   ├── admin-footer.php         # Admin footer scripts
    │   ├── login.php                # Secure password_verify() admin login
    │   ├── logout.php               # Secure session termination
    │   ├── dashboard.php            # KPI metrics, Chart.js graphs & recent leads
    │   ├── vehicles.php             # Full inventory management
    │   ├── vehicle-add.php          # Add new vehicle with photo upload & specs
    │   ├── vehicle-edit.php         # Edit vehicle details & status
    │   ├── bookings.php             # Manage test-drive appointment requests
    │   ├── sell-requests.php        # Appraise customer vehicle consignment submissions
    │   ├── inquiries.php            # Customer leads table
    │   ├── brands.php               # Automotive brand management
    │   ├── categories.php           # Vehicle category management
    │   └── settings.php             # Showroom contact details & address editor
    ├── uploads/
    │   └── vehicles/                # Uploaded car photos
    ├── index.php                    # Homepage (Cinematic Hero, Search, Stats, Featured, Brand Marquee)
    ├── inventory.php                # Filterable inventory with dynamic search & pagination
    ├── vehicle-details.php          # Vehicle specs table, gallery, floating inquiry & similar cars
    ├── brands.php                   # All automotive marques
    ├── brand-details.php            # Brand heritage & filtered vehicles
    ├── categories.php               # Vehicle classes (SUVs, Sedans, Sports, EVs)
    ├── about.php                    # The AUTORA story, values & Dhaka showroom galleries
    ├── services.php                 # Auction bidding, BRTA registration, bank financing
    ├── compare.php                  # Interactive 3-vehicle comparison matrix
    ├── test-drive.php               # VIP test drive booking system with BD phone validation
    ├── sell-your-car.php            # Vehicle consignment submission with photo uploads
    ├── contact.php                  # Showroom addresses, map & direct concierge form
    ├── blog.php                     # Editorial journal with category filters
    ├── blog-details.php             # Full article page with related reading
    ├── privacy-policy.php           # Client confidentiality policy
    ├── database.sql                 # Complete MySQL schema & seed data
    ├── .htaccess                    # Security headers, compression & route protections
    └── start-server.bat             # 1-click Windows local server launcher
```

---

## 🎨 Technology Stack

- **Frontend**: HTML5, CSS3 Variables, JavaScript ES6+, Bootstrap 5 (customized dark theme), Lucide Icons.
- **Animation**: GSAP 3 (GreenSock), ScrollTrigger, CSS Keyframe Tickers.
- **Backend**: Core PHP 8+ (No heavy framework, clean modular architecture, 100% Hostinger compatible).
- **Database**: MySQL 8+ via PDO prepared statements (with zero-config SQLite auto-fallback for local preview).
- **Design & Attribution**: Portfolio demo built by **[Webmaker](https://trywebmaker.com/)**.
