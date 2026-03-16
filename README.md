# Blar Stock

A Laravel-based stock photo and video platform.

## Features

- Stock photo and video marketplace
- User authentication and management
- Asset upload and management
- Payment integration (PayPal)
- Credit system
- Video conversion and processing
- Responsive design

## Tech Stack

- **Backend**: Laravel 10+
- **Frontend**: Blade templates, JavaScript
- **Database**: MySQL
- **File Storage**: Local/Cloud storage
- **Payment**: PayPal integration
- **Video Processing**: FFmpeg

## Installation

1. Clone the repository
```bash
git clone https://github.com/vthuan-dev/blar-stock.git
cd blar-stock
```

2. Install dependencies
```bash
composer install
npm install
```

3. Environment setup
```bash
cp .env.example .env
php artisan key:generate
```

4. Database setup
```bash
php artisan migrate
php artisan db:seed
```

5. Storage link
```bash
php artisan storage:link
```

6. Start development server
```bash
php artisan serve
```

## Configuration

Update your `.env` file with:
- Database credentials
- PayPal API keys
- File storage settings
- Mail configuration

## License

This project is proprietary software.