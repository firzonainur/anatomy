# AnatomyX - Admin Access Documentation

## Default User Accounts

After running `php artisan migrate:fresh --seed`, the following users will be created:

### Admin Account
- **Email:** `admin@anatomyx.com`
- **Password:** `admin123`
- **Role:** Admin
- **Access:** Full access to Admin Panel, Quiz Management, Systems and Organs CRUD

### Student Account
- **Email:** `student@anatomyx.com`
- **Password:** `student123`
- **Role:** Student
- **Access:** Dashboard, 3D Atlas, Quizzes, Progress Tracking (No Admin Panel access)

## Access Control Features

- ✅ Role-based middleware (`admin`) protects all admin routes
- ✅ Admin navigation link only visible to admin users
- ✅ Unauthorized access returns 403 Forbidden error
- ✅ `User::isAdmin()` helper method for checking admin status
- ✅ Default role for new users is 'student'

## Testing Access Control

1. Login as **student** user → Admin link should NOT appear in navigation
2. Try accessing `/admin` directly → Should get 403 Forbidden error
3. Login as **admin** user → Admin link appears, full access granted

## Creating Additional Admin Users

To manually create an admin user via Tinker:

```php
php artisan tinker

User::create([
    'name' => 'Your Name',
    'email' => 'your@email.com',
    'password' => bcrypt('yourpassword'),
    'role' => 'admin',
    'email_verified_at' => now(),
]);
```
