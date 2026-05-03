# RandomChat - Instant Anonymous Messaging

RandomChat is a modern, real-time anonymous chatting platform built with Laravel. It allows users to instantly connect with random strangers worldwide, featuring a seamless, Single-Page Application (SPA) experience.

## ✨ Features

- **Real-Time Messaging**: Lightning-fast message delivery using WebSockets.
- **Random Partner Matching**: Instantly find and connect with an available random partner.
- **SPA Navigation (PJAX)**: Custom PJAX implementation for smooth, app-like page transitions without full page reloads.
- **Rich Chat Features**:
    - Send text messages and image attachments.
    - Edit sent messages in real-time.
    - Delete messages on the fly.
- **Live Status Indicators**: See real-time statuses (Searching, Connected, Partner Disconnected).
- **User Authentication**: Secure login and registration system.
- **Modern UI**: Clean, responsive, and beautiful interface designed with Tailwind CSS v4.
- **Mobile-Friendly**: Fully responsive sidebar and chat interface for optimal use on mobile devices.

## 🛠️ Technology Stack

**Backend:**

- [Laravel](https://laravel.com/) (PHP Framework)
- MySQL (Database)
- Laravel Reverb / Pusher (WebSocket server for real-time events)

**Frontend:**

- [Alpine.js](https://alpinejs.dev/) (Lightweight JavaScript framework for reactivity)
- [Tailwind CSS v4](https://tailwindcss.com/) (Utility-first CSS framework)
- Laravel Blade (Templating Engine)
- Laravel Echo & Pusher-js (Client-side WebSocket listeners)
- Custom PJAX Router (For SPA-like routing)
- Vite (Frontend asset bundler)

## 🚀 Installation & Setup

1. **Clone the repository** (if applicable) or navigate to the project folder.
2. **Install PHP dependencies**:
    ```bash
    composer install
    ```
3. **Install Node dependencies**:
    ```bash
    npm install
    ```
4. **Environment Setup**:
    - Copy `.env.example` to `.env`
    - Configure your Database credentials.
    - Configure your Broadcast Driver (Pusher or Laravel Reverb).
5. **Generate App Key**:
    ```bash
    php artisan key:generate
    ```
6. **Run Migrations**:
    ```bash
    php artisan migrate
    ```
7. **Start the Development Servers**:
   You need to run these commands in separate terminal windows:
    ```bash
    php artisan serve         # Start Laravel backend
    npm run dev               # Start Vite for frontend assets
    php artisan queue:work    # (If using queues for matching)
    ```

## 📂 Folder Structure Highlights

- `routes/web.php` - Contains the application routes (protected by auth middleware) and fallback routes.
- `resources/views/chat/index.blade.php` - The main real-time chat interface.
- `resources/views/layouts/app.blade.php` - The master layout containing the PJAX SPA router logic.
- `app/Http/Controllers/ChatController.php` - Manages chat logic, matching, and message broadcasting.

## 🔒 Privacy & Security

RandomChat focuses on user anonymity. Conversations are isolated to matched users, and the platform includes standard terms and privacy policies. User authentication protects the chat ecosystem from unauthorized access.

---

_Built with ❤️ using Laravel, Alpine.js, and Tailwind CSS._
