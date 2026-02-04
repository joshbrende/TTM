# WPLMS LMS Setup Guide for TTM Group

## Overview
This guide will help you set up a Learning Management System (LMS) using the WPLMS WordPress theme based on the `wplms-example` folder in your TTM project.

## Prerequisites

### System Requirements
- **WordPress**: Version 5.0 or higher (recommended: latest version)
- **PHP**: Version 7.4 or higher (PHP 8.0+ recommended)
- **MySQL**: Version 5.6 or higher (MySQL 8.0+ recommended)
- **Memory**: At least 128MB PHP memory limit (256MB+ recommended)
- **WAMP64**: Already installed and running

### Required WordPress Plugins
WPLMS requires the following plugins to function properly:

1. **BuddyPress** (Required)
   - Version: Latest stable version
   - Purpose: Social networking features, user profiles, activity streams
   - Download: https://wordpress.org/plugins/buddypress/

2. **Vibe Custom Types** (Required - WPLMS Core Plugin)
   - This is the core WPLMS plugin that handles courses, units, quizzes
   - Usually comes with the WPLMS theme package
   - Must be installed and activated

3. **WooCommerce** (Required)
   - Version: Latest stable version
   - Purpose: Course sales, e-commerce functionality
   - Download: https://wordpress.org/plugins/woocommerce/

4. **BuddyPress Classic** (Recommended)
   - Required for newer BuddyPress versions
   - Download: https://wordpress.org/plugins/bp-classic/

### Optional but Recommended Plugins
- **Elementor** (Page builder - if using Elementor templates)
- **LayerSlider** (For sliders - if using slider features)
- **Paid Memberships Pro** (For membership features - optional)

## Installation Steps

### Step 1: Set Up WordPress Database

1. **Create MySQL Database**:
   ```sql
   CREATE DATABASE ttm_lms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. **Create Database User** (if needed):
   ```sql
   CREATE USER 'ttm_lms_user'@'localhost' IDENTIFIED BY 'your_secure_password';
   GRANT ALL PRIVILEGES ON ttm_lms.* TO 'ttm_lms_user'@'localhost';
   FLUSH PRIVILEGES;
   ```

### Step 2: Install WordPress

1. **Download WordPress**:
   - Download latest WordPress from https://wordpress.org/download/
   - Extract to `C:\wamp64\www\TTM\lms\` (or your preferred location)

2. **Configure wp-config.php**:
   ```php
   define('DB_NAME', 'ttm_lms');
   define('DB_USER', 'ttm_lms_user');
   define('DB_PASSWORD', 'your_secure_password');
   define('DB_HOST', 'localhost');
   define('DB_CHARSET', 'utf8mb4');
   define('DB_COLLATE', '');
   ```

3. **Run WordPress Installation**:
   - Navigate to `http://localhost/TTM/lms/`
   - Follow WordPress installation wizard
   - Create admin account

### Step 3: Install WPLMS Theme

1. **Copy WPLMS Theme**:
   - Copy `wplms-example` folder to WordPress themes directory
   - Location: `C:\wamp64\www\TTM\lms\wp-content\themes\wplms\`
   - Rename folder from `wplms-example` to `wplms`

2. **Activate Theme**:
   - Go to WordPress Admin → Appearance → Themes
   - Activate "WPLMS" theme
   - You'll be redirected to the setup wizard

### Step 4: Install Required Plugins

1. **Install via WordPress Admin**:
   - Go to Plugins → Add New
   - Install and activate:
     - BuddyPress
     - BuddyPress Classic
     - WooCommerce
     - Vibe Custom Types (if provided separately)

2. **Or Use Setup Wizard**:
   - The WPLMS setup wizard will guide you through plugin installation
   - Follow the on-screen instructions

### Step 5: Run WPLMS Setup Wizard

1. **Access Setup Wizard**:
   - After theme activation, you'll be redirected to setup wizard
   - Or go to: `Appearance → Themes → WPLMS Setup`

2. **Complete Setup Steps**:
   - **Step 1**: Purchase code verification (if required)
   - **Step 2**: Install required plugins
   - **Step 3**: Import sample data (optional)
   - **Step 4**: Configure settings
   - **Step 5**: Set up pages and menus

### Step 6: Configure WPLMS Settings

1. **WPLMS Options Panel**:
   - Go to `WPLMS → Options` in WordPress admin
   - Configure:
     - General settings
     - Course settings
     - Payment settings (WooCommerce integration)
     - Email settings
     - Social settings (BuddyPress)

2. **BuddyPress Configuration**:
   - Go to `Settings → BuddyPress`
   - Enable required components:
     - Extended Profiles (xProfile)
     - Activity Streams
     - Notifications
     - Members
     - Groups (optional)
     - Messages (optional)

3. **WooCommerce Configuration**:
   - Go to `WooCommerce → Settings`
   - Configure:
     - General settings
     - Products (courses will be products)
     - Payments (if selling courses)
     - Shipping (if needed)

### Step 7: Create Essential Pages

WPLMS will automatically create these pages, but verify they exist:

- **All Courses** (`/all-courses/`)
- **Course Status** (`/course-status/`)
- **Create Course** (`/edit-course/`)
- **Certificate Page** (`/default-certificate-template/`)
- **Activity** (`/activity/`)
- **Members** (`/members/`)
- **Register** (`/register/`)

### Step 8: Import Your TTM Course Content

1. **Convert Markdown to WordPress**:
   - Your course content is in Markdown format:
     - `Performance_Management_AI_Course_2026.md`
     - `Project_Management_AI_Course_Content.md`
     - `Excel_AI_Course_Content.md`
     - `PFMA_AI_Course_Content.md`

2. **Create Courses in WPLMS**:
   - Go to `Courses → Add New`
   - For each course:
     - Add title and description
     - Set course category
     - Add curriculum (units, quizzes, assignments)
     - Set pricing (if paid)
     - Upload course image
     - Publish

3. **Create Course Units**:
   - For each course, add units:
     - Go to `Units → Add New`
     - Add content from your markdown files
     - Link units to courses via curriculum

### Step 9: Integrate with Existing TTM Site

**Option A: Subdirectory Setup (Recommended)**
- Keep existing HTML site at `http://localhost/TTM/`
- Run LMS at `http://localhost/TTM/lms/`
- Link between sites via navigation menus

**Option B: WordPress as Main Site**
- Move existing HTML content to WordPress pages
- Use WordPress as primary CMS
- Import existing content

**Option C: Hybrid Approach**
- Keep static HTML pages for marketing
- Use WordPress/LMS for courses only
- Link between both systems

### Step 10: Customization

1. **Theme Customization**:
   - Go to `Appearance → Customize`
   - Customize colors, fonts, layouts
   - Match TTM Group branding

2. **Create Child Theme** (Recommended):
   ```php
   /*
   Theme Name: WPLMS Child - TTM Group
   Template: wplms
   */
   ```
   - Create in `wp-content/themes/wplms-ttm/`
   - Add custom CSS and functions

3. **Custom Functions**:
   - Add to `functions.php` in child theme
   - Customize course display
   - Add TTM-specific features

## Configuration Checklist

- [ ] WordPress installed and configured
- [ ] WPLMS theme installed and activated
- [ ] BuddyPress installed and activated
- [ ] WooCommerce installed and configured
- [ ] Vibe Custom Types plugin installed
- [ ] Required pages created
- [ ] BuddyPress components enabled
- [ ] Course structure configured
- [ ] Payment gateway configured (if selling courses)
- [ ] Email notifications configured
- [ ] Sample data imported (optional)
- [ ] Custom branding applied
- [ ] Navigation menus configured
- [ ] Permalinks configured (use `/course/%course-name%/`)

## Permalink Structure

Recommended permalink structure:
```
/%postname%/
```

WPLMS will create:
- `/course/course-name/` - Course pages
- `/unit/unit-name/` - Unit pages
- `/quiz/quiz-name/` - Quiz pages

## Troubleshooting

### Common Issues

1. **Plugin Conflicts**:
   - Deactivate all plugins except required ones
   - Reactivate one by one to find conflicts

2. **Memory Issues**:
   - Increase PHP memory limit in `php.ini`:
     ```ini
     memory_limit = 256M
     ```

3. **Permalink Issues**:
   - Go to `Settings → Permalinks`
   - Click "Save Changes" to flush rewrite rules

4. **Database Errors**:
   - Check database user permissions
   - Verify database charset is `utf8mb4`

5. **Theme Not Appearing**:
   - Verify theme folder name is exactly `wplms`
   - Check file permissions
   - Verify all required files are present

## Next Steps

1. **Import Course Content**:
   - Convert markdown files to WordPress posts/pages
   - Create course structure in WPLMS
   - Add units, quizzes, assignments

2. **Configure User Roles**:
   - Set up instructor roles
   - Configure student permissions
   - Set up admin access

3. **Set Up Payments** (if selling courses):
   - Configure WooCommerce payment gateways
   - Set up course pricing
   - Test purchase flow

4. **Customize Design**:
   - Match TTM Group branding
   - Customize course templates
   - Add custom CSS

5. **Test Functionality**:
   - Create test courses
   - Test student enrollment
   - Test quiz functionality
   - Test certificate generation

## Resources

- **WPLMS Documentation**: https://docs.wplms.io/
- **WPLMS Support**: https://wplms.ticksy.com
- **BuddyPress Docs**: https://codex.buddypress.org/
- **WooCommerce Docs**: https://woocommerce.com/documentation/

## Support

For WPLMS-specific issues:
- Check WPLMS documentation
- Contact WPLMS support (if you have a license)
- Check WordPress and plugin compatibility

For TTM-specific customization:
- Review existing HTML site structure
- Maintain consistency with existing branding
- Integrate with existing contact forms and systems
