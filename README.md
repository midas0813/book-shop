# Library Management System

A modern library management system built with Laravel 10 and Filament 3, designed to manage books, authors, and their relationships through an intuitive admin panel.

## Project Overview

This application provides a complete solution for managing a library's book catalog and author database. It features a powerful admin interface built with Filament that allows librarians to efficiently manage books, track authors, and monitor library statistics.

## Key Features

### Book Management
- Complete CRUD operations for books
- Track book details including title, ISBN, publication year, and genre
- Mark books as "Out of Print" with visual indicators
- Bulk actions to update multiple books simultaneously
- Search and filter capabilities
- Unique validation for titles and ISBs
- Relationship management with authors

### Author Management
- Manage author profiles with name and email
- View all books by a specific author
- Search and sort author records
- Unique author name validation

### Dashboard & Statistics
- Real-time statistics widget showing:
  - Total number of authors
  - Total number of books
- Visual overview of library collection

### Genre Classification
The system supports the following book genres:
- Fiction
- Non-Fiction
- Mystery
- Science Fiction

## Technology Stack

- **Framework**: Laravel 10.x
- **PHP**: 8.1+
- **Admin Panel**: Filament 3.3
- **Database**: MySQL/PostgreSQL (configurable)
- **Authentication**: Laravel Sanctum

## Database Schema

### Authors Table
- `id`: Primary key
- `name`: Author name (unique)
- `email`: Author email (optional)
- `timestamps`: Created/updated timestamps

### Books Table
- `id`: Primary key
- `author_id`: Foreign key to authors
- `title`: Book title
- `isbn`: ISBN number
- `publication_year`: Year of publication (optional)
- `genre`: Book genre (enum)
- `is_out_of_print`: Boolean flag
- `timestamps`: Created/updated timestamps
- Unique constraint on `title` and `isbn` combination

## Installation

1. Clone the repository:
```bash
git clone <repository-url>
cd <project-directory>
```

2. Install dependencies:
```bash
composer install
npm install
```

3. Configure environment:
```bash
cp .env.example .env
php artisan key:generate
```

4. Configure your database in `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=library_db
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

5. Run migrations:
```bash
php artisan migrate
```

6. Seed the database with sample data:
```bash
php artisan db:seed
```

This will create:
- 1 admin user (email: admin@example.com, password: password)
- 10 sample authors
- 50 sample books

7. Build assets:
```bash
npm run build
```

8. Start the development server:
```bash
php artisan serve
```

9. Access the admin panel at `http://localhost:8000/admin`

## Usage

### Accessing the Admin Panel

Navigate to `/admin` and log in with:
- Email: `admin@example.com`
- Password: `password`

### Managing Books

1. Click on "Books" in the navigation menu
2. Use the "New Book" button to add books
3. Click on any book to edit its details
4. Use bulk actions to update multiple books at once
5. Filter and search books using the table controls

### Managing Authors

1. Click on "Authors" in the navigation menu
2. Add new authors with the "New Author" button
3. Edit author information as needed
4. View associated books for each author

### Bulk Operations

Select multiple books and use the bulk action menu to:
- Delete multiple books
- Set "Out of Print" status for multiple books simultaneously

## Development

### Running Tests
```bash
php artisan test
```

### Code Style
This project uses Laravel Pint for code formatting:
```bash
./vendor/bin/pint
```

## Project Structure

```
app/
├── Enums/
│   └── BookGenreEnum.php          # Book genre enumeration
├── Filament/
│   ├── Resources/
│   │   ├── AuthorResource.php     # Author admin resource
│   │   └── BookResource.php       # Book admin resource
│   └── Widgets/
│       └── Statistics.php         # Dashboard statistics widget
└── Models/
    ├── Author.php                 # Author model
    ├── Book.php                   # Book model
    └── User.php                   # User model

database/
├── factories/                     # Model factories for testing
├── migrations/                    # Database migrations
└── seeders/                       # Database seeders
```

## Features in Detail

### Book Resource Features
- Searchable author selection with preloading
- Automatic validation for unique titles and ISBNs
- Publication year validation (1 to current year)
- Genre selection with searchable dropdown
- Visual "Out of Print" status with icon indicators
- Custom bulk action for updating print status

### Author Resource Features
- Unique name validation
- Email validation
- Relationship display showing all books by author
- Sortable and searchable columns

## Requirements

- PHP 8.1 or higher
- Composer
- Node.js & NPM
- MySQL 5.7+ or PostgreSQL 9.6+

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

For issues, questions, or contributions, please refer to the project repository.
