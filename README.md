# Movie Management System

A full-stack web application for managing movies, built with **Laravel** (frontend) and **Express.js** (backend API). This project demonstrates a modern web architecture with a PHP-based frontend consuming a Node.js REST API.

## 📋 Table of Contents

- [Features](#features)
- [Tech Stack](#tech-stack)
- [Project Structure](#project-structure)
- [Prerequisites](#prerequisites)
- [Installation](#installation)
- [Configuration](#configuration)
- [Running the Application](#running-the-application)
- [API Endpoints](#api-endpoints)
- [License](#license)

## ✨ Features

- **CRUD Operations**: Create, Read, Update, and Delete movies
- **RESTful API**: Backend API built with Express.js
- **Modern Frontend**: Laravel with Blade templates and Vite
- **Responsive Design**: Built with Tailwind CSS
- **MySQL Database**: Persistent data storage
- **Layered Architecture**: Separation of concerns with Controllers, Services, and Repositories

## 🛠️ Tech Stack

### Frontend
- **Laravel 12** - PHP web framework
- **Blade** - Template engine
- **Vite** - Frontend build tool
- **Tailwind CSS 4.0** - Utility-first CSS framework
- **Axios** - HTTP client

### Backend
- **Express.js 5** - Node.js web framework
- **MySQL** - Relational database
- **dotenv** - Environment variable management
- **Nodemon** - Development auto-reload

## 📁 Project Structure

```
TP_Modul14/
├── backend/                 # Node.js API Backend
│   ├── src/
│   │   ├── config/         # Database configuration
│   │   ├── controllers/    # Request handlers
│   │   ├── services/       # Business logic
│   │   ├── repositories/   # Data access layer
│   │   └── routes/         # API routes
│   ├── index.js            # Entry point
│   └── package.json
│
└── frontend/               # Laravel Frontend
    ├── app/
    │   ├── Http/Controllers/
    │   └── Models/
    ├── resources/
    │   ├── views/          # Blade templates
    │   ├── css/
    │   └── js/
    ├── routes/
    │   └── web.php         # Web routes
    ├── config/
    ├── database/
    │   ├── migrations/
    │   └── seeders/
    ├── composer.json
    └── package.json
```

## 📋 Prerequisites

Before you begin, ensure you have the following installed:

- **PHP** >= 8.2
- **Composer** - PHP dependency manager
- **Node.js** >= 16.x
- **npm** or **yarn** - Node package manager
- **MySQL** >= 5.7 or **MariaDB** >= 10.3
- **Git** - Version control

## 🚀 Installation

### 1. Clone the Repository

```bash
git clone <repository-url>
cd TP_Modul14
```

### 2. Backend Setup

```bash
cd backend

# Install dependencies
npm install

# Create .env file
cp .env.example .env
# OR create a new .env file with the following content:
# PORT=3000
# DB_HOST=localhost
# DB_USER=root
# DB_PASSWORD=your_password
# DB_NAME=movie_db
```

### 3. Frontend Setup

```bash
cd ../frontend

# Install PHP dependencies
composer install

# Install Node dependencies
npm install

# Create .env file
cp .env.example .env

# Generate application key
php artisan key:generate
```

## ⚙️ Configuration

### Backend Configuration

Edit `backend/.env` file:

```env
PORT=3000
DB_HOST=localhost
DB_USER=root
DB_PASSWORD=your_password
DB_NAME=movie_db
```

### Frontend Configuration

Edit `frontend/.env` file and configure:

```env
APP_NAME="Movie Management"
APP_ENV=local
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=movie_db
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Database Setup

1. Create a MySQL database:

```sql
CREATE DATABASE movie_db;
```

2. Run Laravel migrations:

```bash
cd frontend
php artisan migrate
```

## 🏃 Running the Application

### Development Mode

You'll need **two terminal windows**:

**Terminal 1 - Backend API:**
```bash
cd backend
npm run dev
```
The API will run on `http://localhost:3000`

**Terminal 2 - Frontend:**
```bash
cd frontend

# Start Laravel development server
php artisan serve

# In another terminal, start Vite
npm run dev
```
The frontend will run on `http://localhost:8000`

### Production Mode

**Backend:**
```bash
cd backend
npm start
```

**Frontend:**
```bash
cd frontend
npm run build
php artisan serve
```

## 🔌 API Endpoints

Base URL: `http://localhost:3000/api`

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/movies` | Get all movies |
| GET | `/movies/:id` | Get a specific movie |
| POST | `/movies` | Create a new movie |
| PUT | `/movies/:id` | Update a movie |
| DELETE | `/movies/:id` | Delete a movie |

### Example Request

**Create a Movie:**
```bash
curl -X POST http://localhost:3000/api/movies \
  -H "Content-Type: application/json" \
  -d '{
    "title": "The Matrix",
    "director": "Wachowskis",
    "year": 1999,
    "genre": "Sci-Fi"
  }'
```

## 📝 License

This project is created as part of the Web Programming course (Modul 14).

---

**Note:** This is an educational project for Semester 5 - Web Programming course.
