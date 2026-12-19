# Tasks App

A simple, offline-first task manager for **Android** and **iOS**, built entirely with **PHP and Laravel** using [NativePHP Mobile](https://nativephp.com/). No Swift or Kotlin is needed for the app logic.

## Features

- Create, edit, complete and delete tasks
- Set a date and time for each task
- Local reminder notifications, delivered even when the app is closed
- Works fully offline, with data stored on the device in SQLite
- One Laravel codebase that runs as a native app on both Android and iOS
- Timezone-aware scheduling (configurable via `APP_TIMEZONE`)

## Tech Stack

- **Backend / logic:** PHP 8.3+, Laravel
- **Mobile runtime:** NativePHP Mobile
- **Database:** SQLite (on-device)
- **Notifications:** `smronju/nativephp-local-notifications` plugin
- **Frontend:** Blade views

## Requirements

- PHP 8.3 or higher and Composer
- Xcode (for iOS) and Android Studio (for Android)
- A device, simulator or emulator

## Installation

```bash
git clone https://github.com/<your-username>/tasks-app.git
cd tasks-app
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
```

Set these in your `.env`:

```env
NATIVEPHP_APP_ID=com.yourname.tasks
DB_CONNECTION=sqlite
APP_TIMEZONE=Asia/Baghdad
```

## Running the App

```bash
# Quick test on a real device with the Jump app
php artisan native:jump

# Run on an emulator or simulator
php artisan native:run android
php artisan native:run ios
```

## Building for Release

```bash
# Signed Android build
php artisan native:package android --build-type=release

# Android App Bundle for Google Play
php artisan native:package android --build-type=bundle

# iOS build for the App Store
php artisan native:package ios --export-method=app-store
```

Release signing needs a keystore (Android) and App Store Connect API credentials (iOS). See the [NativePHP publishing docs](https://nativephp.com/docs/mobile/4/publishing/introduction). **Never commit keystores, `.env` or API keys.**

## Project Structure

- `app/Services/TaskReminder.php`: schedules local notifications
- `app/Models/`: Eloquent models
- `resources/views/`: Blade UI
- `database/migrations/`: SQLite schema

## License

MIT