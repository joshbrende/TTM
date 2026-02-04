# Laravel LMS - User Credentials

## 🔐 Login Credentials

All users have been created with the default password: **password123**

**⚠️ IMPORTANT: Change these passwords after first login!**

### Admin User
- **Email:** admin@ttm-group.co.za
- **Password:** password123
- **Role:** Admin (full access to all features)
- **Permissions:** All permissions granted

### Student User
- **Email:** student@ttm-group.co.za
- **Password:** password123
- **Role:** Student
- **Permissions:** Can enroll in courses, take quizzes, submit assignments

### Facilitator User
- **Email:** facilitator@ttm-group.co.za
- **Password:** password123
- **Role:** Instructor
- **Permissions:** Can create/edit courses, grade assignments and quizzes

## 🚀 Quick Access

1. Start the server:
   ```powershell
   php artisan serve
   ```

2. Visit: **http://localhost:8000**

3. Click "Log in" and use any of the credentials above

## 📝 Notes

- All users are ready to use immediately
- The script uses `firstOrCreate()` so it's safe to run multiple times
- Users won't be duplicated if they already exist
- Roles are automatically assigned

## 🔄 Recreate Users

If you need to recreate users, run:
```powershell
php create_users.php
```

This script will:
- Create users if they don't exist
- Assign roles if not already assigned
- Skip if users already exist (won't duplicate)
