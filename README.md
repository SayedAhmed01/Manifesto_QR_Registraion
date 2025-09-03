
This is a Laravel-based real-time *QR code participant validation system* used for managing event guest check-ins and tracking presence.

✅ *Successfully deployed at:*  
*🗓 Manifesto Talk 2.0 — 26 July 2025*  
*📍 Department of Environment, Bangladesh*

---

## 🚀 Features

- ✅ Scan QR codes for instant participant validation
- ✅ Show real-time participant data on scan
- ✅ Auto-refreshing UI using Laravel Livewire (no page reloads)
- ✅ Export Excel file of present participants
- ✅ Multi-PC setup for multiple check-in points
- ✅ Fast and secure validation
- ✅ Ready for real event-day deployment

---

## 🛠 Built With

- [Laravel 10.x](https://laravel.com/)
- [Laravel Livewire](https://livewire.laravel.com/)
- [Maatwebsite Excel](https://laravel-excel.com/)
- [MySQL](https://www.mysql.com/)
- Blade, HTML, CSS

---

## 🖥 Event-Day Deployment

- App hosted in main PC using Laravel server
- 2 PCs connected via LAN network (same Wi-Fi/router)
- QR scanner used to scan codes
- Real-time update across all systems
- Excel export downloaded after check-in completion

---

## 🔍 Key Functionalities

### 1. Real-Time QR Validation

- Scanning a QR code displays the participant instantly
- Marks participant as “present” in database
- Prevents duplicate entries

### 2. Export Present Participants

- Download .xlsx file of all participants marked as “present”
- Columns include: ID, Full Name, Phone, Email, Check-in Time

### 3. Multi-PC Connectivity

- Laravel served on local IP (e.g., http://192.168.0.100:8000)
- Other PCs opened the app from browser using this address
- Shared database ensures all systems work in sync

---

## 📦 Setup Instructions

```bash
# 1. Clone this project
git clone https://your-repo-url.com/qr-validation-app.git
cd qr-validation-app

# 2. Install dependencies
composer install

# 3. Set up environment
cp .env.example .env
php artisan key:generate

# 4. Configure database
# In .env file
DB_HOST=127.0.0.1
DB_DATABASE=visior_scan
DB_USERNAME=root
DB_PASSWORD=

# 5. Migrate tables
php artisan migrate

# 6. Start Laravel server
php artisan serve --host=0.0.0.0 --port=8000