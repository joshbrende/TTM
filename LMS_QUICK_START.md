# WPLMS LMS Quick Start Guide

## What You Need to Do

Based on the `wplms-example` folder analysis, here's what you need to set up an LMS:

### Required Components

1. **WordPress Installation**
   - Install WordPress in a subdirectory (e.g., `C:\wamp64\www\TTM\lms\`)
   - Create MySQL database for WordPress

2. **WPLMS Theme** (Already have it!)
   - Copy `wplms-example` folder to `wp-content/themes/wplms/`
   - Activate the theme in WordPress admin

3. **Required Plugins** (Must install):
   - **BuddyPress** (v14.3.4+) - Social networking features
   - **BuddyPress Classic** (v1.4.0+) - Required for newer BP versions
   - **WooCommerce** (v6.9.2+) - For course sales/e-commerce
   - **WPLMS Plugin** - Core LMS functionality (requires purchase code)
   - **VibeBP** - BuddyPress integration (requires purchase code)

4. **Optional Plugins** (Recommended):
   - **Elementor** - Page builder
   - **Vibe Calendar** - Course scheduling
   - **Vibe Drive** - File management
   - **Vibe Earnings** - Instructor earnings
   - **Vibe Zoom/BBB** - Video conferencing

### Critical Requirements

⚠️ **Purchase Code Required**: 
- WPLMS is a premium theme from ThemeForest
- You need a valid purchase code to:
  - Download WPLMS plugin
  - Download VibeBP plugin
  - Access premium features
  - Get updates

### Installation Steps Summary

1. **Set up WordPress**
   ```
   - Download WordPress
   - Extract to C:\wamp64\www\TTM\lms\
   - Create database: ttm_lms
   - Run WordPress installer
   ```

2. **Install WPLMS Theme**
   ```
   - Copy wplms-example → wp-content/themes/wplms/
   - Activate theme in WordPress admin
   ```

3. **Install Plugins**
   - Theme will prompt you to install required plugins
   - Or install manually via Plugins → Add New

4. **Run Setup Wizard**
   - Access via Appearance → Themes → WPLMS Setup
   - Enter purchase code (if you have one)
   - Install plugins
   - Import sample data (optional)
   - Configure settings

5. **Import Your Courses**
   - Convert markdown files to WordPress courses
   - Create courses in WPLMS
   - Add units, quizzes, assignments

### Integration Options

**Option 1: Separate LMS** (Recommended)
- Keep existing HTML site at `/TTM/`
- Run LMS at `/TTM/lms/`
- Link between both

**Option 2: WordPress as Main**
- Migrate HTML content to WordPress
- Use WordPress for everything

**Option 3: Hybrid**
- Static HTML for marketing pages
- WordPress/LMS for courses only

### Important Notes

1. **Purchase Code**: Without a valid WPLMS purchase code, you cannot:
   - Download the WPLMS plugin
   - Download VibeBP plugin
   - Access premium features
   - Get theme updates

2. **Alternative**: If you don't have a purchase code, consider:
   - Using a free LMS plugin (LearnDash, LifterLMS, LearnPress)
   - Building custom LMS functionality
   - Contacting WPLMS support for license information

3. **Database**: You'll need a separate MySQL database for WordPress

4. **PHP Requirements**: 
   - PHP 7.4+ (8.0+ recommended)
   - Memory: 128MB+ (256MB+ recommended)
   - MySQL 5.6+ (8.0+ recommended)

### Next Steps

1. **Check if you have WPLMS purchase code**
   - If yes: Follow full setup guide
   - If no: Consider alternatives or purchase license

2. **Set up WordPress**
   - Create database
   - Install WordPress
   - Configure wp-config.php

3. **Install and configure WPLMS**
   - Copy theme files
   - Install required plugins
   - Run setup wizard

4. **Import course content**
   - Convert markdown to WordPress format
   - Create courses in WPLMS
   - Set up curriculum

### Files Created

- `LMS_SETUP_GUIDE.md` - Complete detailed setup guide
- `LMS_QUICK_START.md` - This quick reference

### Need Help?

- WPLMS Documentation: https://docs.wplms.io/
- WPLMS Support: https://wplms.ticksy.com
- Check `LMS_SETUP_GUIDE.md` for detailed instructions
