# Contact Management System

A comprehensive Laravel-based Contact Management System with advanced features including custom fields, contact merging, AJAX CRUD operations, and a modern admin panel interface.

## Features

- **Contact Management**: Full CRUD operations for contacts
- **Custom Fields**: Dynamic custom field creation and management
- **Contact Merging**: Merge duplicate contacts while preserving all data
- **AJAX Operations**: Seamless user experience with AJAX-based operations
- **Advanced Filtering**: Filter contacts by name, email, and gender
- **File Uploads**: Profile images and additional file attachments
- **Authentication**: Secure admin panel with login functionality
- **Modern UI**: Bootstrap 5 based admin panel with sidebar navigation
- **Responsive Design**: Mobile-friendly interface

## Requirements

- PHP >= 8.2
- Composer
- MySQL >= 5.7 or MariaDB >= 10.3
- Web Server (Apache/Nginx) or PHP Built-in Server
- Node.js and NPM (for frontend assets, optional)

## Installation Steps

### 1. Install Composer

If you don't have Composer installed, download and install it:

**Windows:**
- Download [Composer-Setup.exe](https://getcomposer.org/Composer-Setup.exe)
- Run the installer and follow the instructions
- Verify installation: Open Command Prompt and run `composer --version`

**Linux/Mac:**
```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
composer --version
```

### 2. Clone or Download the Project

```bash
# If using Git
git clone <repository-url>
cd interia

# Or extract the project files to your web server directory
```

### 3. Install PHP Dependencies

Navigate to the project directory and install dependencies:

```bash
composer install
```

This will install all required PHP packages including Laravel framework and other dependencies.

### 4. Environment Configuration

Create a `.env` file from the example:

```bash
# Windows
copy .env.example .env

# Linux/Mac
cp .env.example .env
```

Edit the `.env` file and configure your database settings:

```env
APP_NAME="Contact Management System"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=interia
DB_USERNAME=root
DB_PASSWORD=

# For WAMP/XAMPP, typically:
# DB_USERNAME=root
# DB_PASSWORD= (empty)
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Create Database

Create a MySQL database:

```sql
CREATE DATABASE interia CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Or use phpMyAdmin/MySQL Workbench to create the database.

### 7. Run Database Migrations

Create all necessary database tables:

```bash
php artisan migrate
```

This will create the following tables:
- `users` - Admin users
- `contacts` - Main contacts table
- `custom_field_definitions` - Custom field definitions
- `contact_custom_fields` - Contact custom field values
- `contact_emails` - Additional email addresses
- `contact_phones` - Additional phone numbers
- `contact_merges` - Merge history tracking

### 8. Run Database Seeders

Seed the database with initial admin user:

```bash
php artisan db:seed
```

Or run specific seeder:

```bash
php artisan db:seed --class=AdminUserSeeder
```

**Default Admin Credentials:**
- **Email:** admin@admin.com
- **Password:** password

**Important:** Change the default password after first login!

### 9. Create Storage Link

Create a symbolic link for file storage:

```bash
php artisan storage:link
```

This allows the application to serve uploaded files (profile images, additional files) from the `public/storage` directory.

### 10. Set Permissions (Linux/Mac)

Set proper permissions for storage and cache directories:

```bash
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

### 11. Start Development Server

**Option 1: Laravel Built-in Server**
```bash
php artisan serve
```
Access the application at: `http://localhost:8000`

**Option 2: WAMP/XAMPP**
- Place project in `C:\wamp64\www\interia` (WAMP) or `C:\xampp\htdocs\interia` (XAMPP)
- Access via: `http://localhost/interia/public`

**Option 3: Apache/Nginx**
- Configure virtual host pointing to `public` directory
- Access via your configured domain

## Project Structure

```
interia/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   ├── LoginController.php
│   │   │   │   └── LogoutController.php
│   │   │   ├── ContactController.php
│   │   │   └── CustomFieldController.php
│   │   └── Middleware/
│   └── Models/
│       ├── Contact.php
│       ├── CustomFieldDefinition.php
│       ├── ContactCustomField.php
│       ├── ContactEmail.php
│       ├── ContactPhone.php
│       ├── ContactMerge.php
│       └── User.php
├── database/
│   ├── migrations/
│   └── seeders/
│       ├── AdminUserSeeder.php
│       └── DatabaseSeeder.php
├── public/
│   ├── js/
│   │   ├── contacts.js
│   │   └── validation.js
│   └── storage/ (symlink)
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── contacts/
│       │   ├── index.blade.php
│       │   └── partials/
│       │       ├── contact-list.blade.php
│       │       ├── contact-modal.blade.php
│       │       ├── merge-modal.blade.php
│       │       └── custom-field-modal.blade.php
│       └── auth/
│           └── login.blade.php
├── routes/
│   └── web.php
├── storage/
│   ├── app/
│   │   └── public/
│   │       ├── profile_images/
│   │       └── additional_files/
│   └── framework/
└── .env
```

## Usage

### Login

1. Navigate to `/login` or the root URL
2. Use the default credentials:
   - Email: `admin@admin.com`
   - Password: `password`
3. After login, you'll be redirected to the dashboard

### Managing Contacts

- **Add Contact**: Click "Add New Contact" button
- **Edit Contact**: Click the Edit icon (pencil) on any contact row
- **Delete Contact**: Click the Delete icon (trash) and confirm
- **Merge Contacts**: Click the Merge icon (branch) and select master contact
- **Filter Contacts**: Use the filter section to search by name, email, or gender

### Custom Fields

1. Click "Manage Custom Fields" button
2. Add custom field definitions (e.g., Birthday, Company Name, Address)
3. Select field type (Text, Textarea, Number, Date, Select)
4. Custom fields will appear in contact forms automatically

## Technologies Used

- **Backend:** Laravel 11
- **Frontend:** Bootstrap 5, jQuery, Select2
- **Database:** MySQL
- **Validation:** jQuery Validation Plugin
- **Notifications:** SweetAlert2
- **Icons:** Font Awesome 6

## Troubleshooting

### Composer Issues

**Error: "composer: command not found"**
- Ensure Composer is installed and added to PATH
- Restart terminal/command prompt after installation

**Error: "Your requirements could not be resolved"**
- Check PHP version: `php -v` (should be >= 8.2)
- Update Composer: `composer self-update`

### Database Issues

**Error: "SQLSTATE[HY000] [1045] Access denied"**
- Check database credentials in `.env` file
- Verify MySQL service is running
- Ensure database user has proper permissions

**Error: "SQLSTATE[42000]: Syntax error"**
- Ensure MySQL version is >= 5.7
- Check migration files for compatibility

### Storage Issues

**Error: "The stream or file could not be opened"**
- Run: `php artisan storage:link`
- Check folder permissions: `chmod -R 775 storage`
- Ensure `storage/app/public` directory exists

### Migration Issues

**Error: "Migration table not found"**
- Run: `php artisan migrate:install`
- Then run: `php artisan migrate`

**Error: "Key was too long"**
- Already handled in migrations with prefix indexing
- If persists, check MySQL version and configuration

## Additional Commands

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Reset Database (Development Only)
```bash
php artisan migrate:fresh --seed
```

### Create New Seeder
```bash
php artisan make:seeder YourSeederName
```

### Run Specific Migration
```bash
php artisan migrate --path=/database/migrations/2024_01_01_000001_create_contacts_table.php
```

## Security Notes

- Change default admin password immediately
- Set `APP_DEBUG=false` in production
- Use strong database passwords
- Keep Laravel and dependencies updated
- Configure proper file permissions
- Use HTTPS in production

## Support

For issues or questions, please check:
- Laravel Documentation: https://laravel.com/docs
- Composer Documentation: https://getcomposer.org/doc/

## License

This project is open-sourced software licensed under the MIT license.

