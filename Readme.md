# E-commerce Shopper

This is a simple e-commerce shopping website built using Laravel. It is designed to showcase the features of Laravel and its ecosystem (Livewire in this case).

## Features

- User authentication with Laravel Fortify
- Product listing with pagination
- Product details with images, description, and price
- Cart management with checkout
- Low stock notifications
- Responsive design with Tailwind CSS
- Livewire components for dynamic updates
- Daily sales report

## Installation

1. Clone the repository:

```bash
git clone https://github.com/SirMekus/simple-e-commerce.git
```

2. Install the dependencies (PHP):

```bash
composer install
```

3. Run npm to install the dependencies (front-end):

```bash
npm install
```

4. Build the assets:

```bash
npm run build
```

5. Copy the `.env.example` file to `.env` and update the database configuration:

```bash
cp .env.example .env
```

6. Migrate the database:

```bash
php artisan migrate
```

7. Seed the database with sample data:

```bash
php artisan db:seed
```

8. Start the development server:

```bash
php artisan serve
```

9. Open your browser and visit `http://localhost:8000`.

10. Optional: If you run into any issues while seeding the database, run the symlink artisan command:
```bash
php artisan storage:link
```

## License

The code in this repository is licensed under the [MIT license](https://github.com/laravel/shopper/blob/main/LICENSE).