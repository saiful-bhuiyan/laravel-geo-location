# Laravel Real-Time Location Tracker

A Laravel-based application to track users’ locations in real time using **Reverb (self-hosted Pusher alternative)** and **Leaflet.js**.  

You can view online users in a table and see their live location on a map.

---

## Features

- Real-time tracking of multiple users  
- Live location updates on a map  
- Online users table with latest coordinates and timestamp  
- Simulate multiple users for testing purposes  

---

## Requirements

- Linux environment (recommended)  
- PHP 8.3+  
- Composer  
- MySQL 8+  
- Laravel 12  
- Reverb (WebSocket server)  
---

## Installation

1. **Clone the repository**

```bash
git clone https://github.com/saiful-bhuiyan/laravel-geo-location.git
cd laravel-geo-location
```

2. **Install PHP dependencies**

```bash
composer install
```

3. **Copy `.env` and configure**

```bash
cp .env.example .env
```

Update `.env` with your database and Reverb configuration:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_db_name
DB_USERNAME=root
DB_PASSWORD=your_password

BROADCAST_DRIVER=reverb
REVERB_APP_ID=your_reverb_app_id
REVERB_APP_KEY=your_reverb_app_key
REVERB_APP_SECRET=your_reverb_app_secret
REVERB_HOST=127.0.0.1
REVERB_PORT=8080
REVERB_SCHEME=http
```

4. **Generate application key**

```bash
php artisan key:generate
```

5. **Run migrations and seed the database**

```bash
php artisan migrate --seed
```

---

## Running the Application

> **Note:** This project requires **Linux** and you must run the following 4 commands simultaneously for real-time tracking to work correctly:

1. **Schedule worker** (for scheduled tasks):

```bash
php artisan schedule:work
```

2. **Queue worker** (Redis queue for broadcasting events):

```bash
php artisan queue:work redis
```

3. **Reverb WebSocket server**:

```bash
php artisan reverb:start --host="0.0.0.0" --port=8080 --hostname="laravel.test"
```

4. **Laravel server**:

```bash
php artisan serve
```

---

## Accessing the Dashboard

> **Note:** Accessing `/admin` requires login with the admin account.

- **Email:** `superadmin@example.com`  
- **Password:** `password`

Open your browser and navigate to:

```
http://127.0.0.1:8000/admin/
```

After logging in, you will see online users and their live location updates.

---

## Simulate Users for Testing

To simulate multiple users updating locations at the same time, run:

```bash
php artisan simulate:locations {total=10000}
```

- `{total}` is optional; defaults to 10,000.  
- This broadcasts fake location updates for users in real time.

---

## Notes

- For smooth map rendering of thousands of users, **Leaflet marker clustering** is recommended.  
- Ensure all 4 commands above are running to enable real-time updates.  
- This project is optimized for **Linux environments**.  

---

## License

MIT
