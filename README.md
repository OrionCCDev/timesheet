# Laravel 12 Timesheet Management System

A high-performance timesheet management system built with Laravel 12, designed to handle 100+ concurrent users. This system manages daily timesheets for projects, vehicles, and machines with role-based access control and PDF reporting.

## Features

- **Role-Based Access Control**: Document Controller, Logistic Manager, and Manager Checker roles
- **Timesheet Management**: Create, edit, approve, and reject timesheets
- **Vehicle Management**: Track vehicles, suppliers, and assignments to projects
- **Project Management**: Manage projects with vehicle allocations
- **Reporting**: Generate PDF reports for vehicle utilization and project summaries
- **Performance Optimized**: Redis caching, eager loading, database indexes
- **Audit Trail**: Track all modifications and approvals

## Requirements

- PHP 8.2+
- Composer
- MySQL/PostgreSQL
- Redis (for caching and queues)
- Node.js & NPM (for frontend assets)

## Installation

1. Clone the repository:
```bash
git clone <repository-url>
cd TimeSheetOrion
```

2. Install PHP dependencies:
```bash
composer install
```

3. Install NPM dependencies:
```bash
npm install
```

4. Copy environment file:
```bash
cp .env.example .env
```

5. Generate application key:
```bash
php artisan key:generate
```

6. Configure your `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=timesheet_db
DB_USERNAME=root
DB_PASSWORD=

CACHE_STORE=redis
QUEUE_CONNECTION=redis

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

7. Run migrations:
```bash
php artisan migrate
```

8. Seed the database:
```bash
php artisan db:seed
```

9. Build frontend assets:
```bash
npm run build
```

10. Start the development server:
```bash
php artisan serve
```

## Default Login Credentials

After seeding, you can login with:

- **Document Controller**: dc@example.com / password
- **Logistic Manager**: lm@example.com / password
- **Manager Checker**: mc@example.com / password

## Database Structure

### Tables

- `users` - User accounts with roles
- `suppliers` - Vehicle suppliers
- `vehicles` - Vehicle information
- `projects` - Project details
- `project_vehicles` - Vehicle assignments to projects
- `timesheets` - Daily timesheet entries
- `activity_logs` - Audit trail

### Indexes

All foreign keys and frequently queried fields are indexed for optimal performance:
- Composite indexes on `timesheets(project_id, vehicle_id, timesheet_date)`
- Composite indexes on `project_vehicles(project_id, vehicle_id, assigned_date)`
- Indexes on email, vehicle_number, project_code, etc.

## Performance Optimizations

1. **Redis Caching**: Frequently accessed data is cached (projects, vehicles, statistics)
2. **Eager Loading**: All relationships use `with()` to prevent N+1 queries
3. **Database Indexes**: Composite and single indexes on all foreign keys and search fields
4. **Query Result Caching**: Static data cached for 5 minutes
5. **Chunk Processing**: Large datasets processed in chunks
6. **Redis Queue**: Background jobs for PDF generation and notifications

## Role Permissions

### Document Controller (DC)
- Create and edit own timesheets
- View assigned projects
- Submit timesheets for approval
- View own timesheet history

### Logistic Manager (LM)
- All DC permissions
- Assign vehicles to projects
- Manage vehicle availability
- View all timesheets
- Generate reports
- Manage vehicles and projects

### Manager Checker (MC)
- All LM permissions
- Approve/reject timesheets
- View all data
- Manage users
- System configuration
- Bulk approval operations

## API Endpoints

API routes are available for future mobile app integration. Use Laravel Sanctum for authentication.

## Testing

Run the test suite:
```bash
php artisan test
```

## Production Deployment

1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false`
3. Run `php artisan config:cache`
4. Run `php artisan route:cache`
5. Run `php artisan view:cache`
6. Ensure Redis is running
7. Set up queue worker: `php artisan queue:work --tries=3`

## Queue Workers

For production, run queue workers:
```bash
php artisan queue:work redis --tries=3 --timeout=90
```

## License

MIT License

## Support

For issues and questions, please open an issue in the repository.
