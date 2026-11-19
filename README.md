# Personal Portfolio Website

A personal portfolio website built with Laravel to present my professional profile, technical skills, projects, and software development experience.

## About the Project

This portfolio serves as my professional online presence as a Computer Engineering graduate-in-progress and software developer. It provides visitors with information about my background, technical interests, development projects, and contact information.

## Features

- Professional introduction and profile section
- Technical skills and competencies
- Projects and portfolio showcase
- Responsive user interface
- Animated interface elements
- Contact and professional information

## Technology Stack

- **Backend:** PHP, Laravel
- **Frontend:** HTML, CSS, JavaScript
- **Database:** MySQL
- **Development Environment:** XAMPP
- **Version Control:** Git and GitHub

## Local Installation

Follow these instructions to run the project locally.

### 1. Clone the repository

```bash
git clone https://github.com/beharadem51-afk/personalwebsiteportfolio.git
```

### 2. Navigate to the project directory

```bash
cd personalwebsiteportfolio
```

### 3. Install PHP dependencies

```bash
composer install
```

### 4. Create the environment file

```bash
copy .env.example .env
```

### 5. Generate the application key

```bash
php artisan key:generate
```

### 6. Configure the database

Create a MySQL database using phpMyAdmin and configure the database connection in your local `.env` file.

### 7. Run database migrations

```bash
php artisan migrate
```

### 8. Install frontend dependencies

```bash
npm install
npm run build
```

### 9. Start the Laravel development server

```bash
php artisan serve
```

Open the local address displayed in your terminal, usually:

`http://127.0.0.1:8000`

## Security

Security-related information and vulnerability reporting procedures are documented in [SECURITY.md](SECURITY.md).

Never commit `.env` files, passwords, API keys, or other sensitive credentials to the repository.

## License

This project is maintained as a personal portfolio project.

## Author

**Bahar Adem**

Computer Engineering | Software Development

GitHub: [@beharadem51-afk](https://github.com/beharadem51-afk)