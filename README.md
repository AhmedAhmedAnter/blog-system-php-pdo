# Anter Blog - Modern PHP Blog System

A feature-rich, responsive blog system built with PHP, MySQL, and Bootstrap 5. Perfect for personal blogs, tech blogs, or content management.

![PHP](https://img.shields.io/badge/PHP-7.4%2B-blue)
![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-orange)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.x-purple)
![License](https://img.shields.io/badge/License-MIT-green)

---

## ✨ Features

### User Features
- 📝 **Beautiful Blog Interface** - Modern gradient design with smooth animations
- 🎨 **Premium UI/UX** - Professional design with Inter font family
- 🖼️ **Featured Images** - Eye-catching images for each post
- 🔍 **Search & Filter** - Search posts by title/content, filter by category or tag
- 💬 **Comments System** - Engage with readers through moderated comments
- 👍 **Like/Dislike System** - Interactive feedback on posts
- 📱 **Fully Responsive** - Perfect experience on desktop, tablet, and mobile (1920px to 375px)
- 📊 **View Counter** - Track post popularity
- ✨ **Smooth Animations** - Hover effects and transitions throughout

### Admin Features
- 🎛️ **Modern Dashboard** - Beautiful gradient stat cards with icons
- ⚙️ **Blog Settings** - Dynamic blog name configuration
- ✍️ **Post Management** - Full CRUD operations for posts
- 🔍 **Advanced Sorting** - Sort posts by title, views, or date
- � **Smart Filtering** - Filter posts by category, author, or status
- �🏷️ **Categories & Tags** - Organize content efficiently
- 👥 **User Management** - Control user accounts and roles
- 💬 **Comment Moderation** - Approve, reject, or mark as spam
- 🖼️ **Image Upload** - Easy-to-use image upload with validation (JPG, PNG, GIF, WebP)
- 👁️ **Quick Preview** - View posts directly from admin panel
- 🗑️ **Smart Deletion** - Automatically cleans up images when deleting posts
- 🎨 **Enhanced Sidebar** - Modern UI with smooth animations and hover effects
- 🚪 **Header Logout** - Convenient logout button in top navbar
- 💡 **Tooltips** - Hover over truncated text to see full content
- 📱 **Fully Responsive** - Optimized for desktop, tablet, and mobile devices
- 🔢 **Row Numbering** - Sequential numbering in all admin tables

---

## 🛠️ Requirements

- **Web Server**: Apache (XAMPP, WAMP, LAMP, or MAMP)
- **PHP**: Version 7.4 or higher
- **MySQL**: Version 5.7 or higher
- **Extensions**: PDO, PDO_MySQL
- **Browser**: Modern browser with JavaScript enabled

---

## 📦 Installation

### Step 1: Clone or Download the Project

```bash
# Clone to your web server directory (e.g., htdocs for XAMPP)
git clone https://github.com/ahmedahmedanter/anter-blog.git /opt/lampp/htdocs/anter-blog

# Or download and extract to your web server directory
```

### Step 2: Create Database

Open your MySQL client (phpMyAdmin or command line) and create a database:

#### Option A: Using phpMyAdmin
1. Open `http://localhost/phpmyadmin`
2. Click **New** in the left sidebar
3. Enter database name: `anter`
4. Select collation: `utf8mb4_general_ci`
5. Click **Create**

#### Option B: Using MySQL Command Line
```bash
mysql -u root -p
```

Then run:
```sql
CREATE DATABASE anter CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
exit;
```

### Step 3: Import Database Schema

#### Option A: Using phpMyAdmin
1. Open `http://localhost/phpmyadmin`
2. Select the `anter` database from the left sidebar
3. Click the **Import** tab
4. Click **Choose File** and select `schema.sql` from the project directory
5. Click **Go** at the bottom

#### Option B: Using MySQL Command Line
```bash
mysql -u root -p anter < /opt/lampp/htdocs/anter-blog/schema.sql
```

### Step 4: Configure Database Connection

Open `config/database.php` and update if needed:

```php
<?php
$host = 'localhost';
$db   = 'anter';
$user = 'root';
$pass = '';  // Your MySQL password
$charset = 'utf8mb4';
```

> **Note**: Default XAMPP/WAMP usually has no password for root. Adjust if your setup differs.

### Step 5: Set Permissions (Linux/Mac)

```bash
chmod -R 755 /opt/lampp/htdocs/anter-blog
chmod -R 777 /opt/lampp/htdocs/anter-blog/uploads
```

For Windows, ensure the `uploads` folder has write permissions.

### Step 6: Access Your Blog

Open your browser and navigate to:

- **Frontend**: `http://localhost/anter-blog/`
- **Admin Panel**: `http://localhost/anter-blog/admin/`

---

## 🔑 Default Login Credentials

The `schema.sql` file creates two default accounts:

| Role  | Email              | Password  |
|-------|-------------------|-----------|
| Admin | admin@example.com | password  |
| User  | user@example.com  | password  |

> **⚠️ IMPORTANT**: Change these passwords immediately after installation!

---

## 📊 Sample Data (Optional)

To populate your blog with sample posts including featured images, import the sample data:

```bash
mysql -u root -p anter < /opt/lampp/htdocs/anter-blog/sample_posts.sql
```

This will create:
- 3 sample blog posts
- Proper category assignments
- Featured images in the uploads directory

---

## 📂 Project Structure

```
anter-blog/
├── admin/               # Admin panel
│   ├── includes/       # Admin header/footer
│   ├── categories.php  # Category management
│   ├── comments.php    # Comment moderation
│   ├── index.php       # Dashboard
│   ├── posts.php       # Post listing
│   ├── post_create.php # Create new post
│   ├── post_edit.php   # Edit post
│   ├── settings.php    # Blog settings
│   ├── tags.php        # Tag management
│   └── users.php       # User management
├── assets/             # CSS, JS, fonts
│   ├── css/
│   │   ├── bootstrap.min.css
│   │   └── custom.css  # Custom modern styles
│   └── js/
├── config/             # Configuration files
│   └── database.php   # Database connection
├── includes/           # Shared components
│   ├── functions.php  # Helper functions (blog settings, etc.)
│   ├── header.php     # Site header
│   ├── footer.php     # Site footer
│   └── sidebar.php    # Sidebar widgets
├── uploads/            # Uploaded images
├── index.php           # Blog homepage
├── post.php            # Post detail page
├── login.php           # Login page
├── logout.php          # Logout handler
├── schema.sql          # Database structure
├── sample_posts.sql    # Sample data
└── README.md           # This file
```

---

## 🎯 Usage Guide

### For Readers (Frontend)

1. **Browse Posts**: Visit the homepage to see latest posts
2. **Read Posts**: Click "Read More" to view full post
3. **Search**: Use the sidebar search box to find posts
4. **Filter**: Click categories or tags to filter posts
5. **Engage**: Login to like/dislike and comment on posts

### For Admins (Backend)

1. **Login**: Navigate to `/admin/` and login with admin credentials
2. **Create Post**: 
   - Click "Add New Post" in Posts section
   - Fill in title, content, select category
   - Upload a featured image (max 5MB)
   - Select tags and publish
3. **Manage Content**: Use the sidebar to navigate between sections
4. **Moderate Comments**: Approve or reject comments from readers
5. **View Analytics**: Dashboard shows post count, views, and stats

---

## 🖼️ Image Upload Guidelines

- **Supported Formats**: JPG, PNG, GIF, WebP
- **Maximum Size**: 5MB per image
- **Recommended Dimensions**: 1200x630px (16:9 ratio)
- **Auto-cleanup**: Images are automatically deleted when posts are removed

---

## 🔧 Configuration

### Change Blog Name (via Settings Page)
The easiest way to change your blog name:
1. Login to admin panel
2. Navigate to **Settings** in the sidebar
3. Enter your desired blog name
4. Click **Save Changes**

The blog name will update automatically across:
- Frontend header and title
- Footer copyright
- Admin panel sidebar
- All page titles

### Change Blog Name (Manually)
Alternatively, edit the database directly:
```sql
UPDATE settings SET setting_value = 'Your Blog Name' WHERE setting_key = 'blog_name';
```

### Adjust Posts Per Page
Edit `index.php`:
```php
$limit = 5; // Change this number
```

### Upload Size Limit
Edit `admin/post_create.php` and `admin/post_edit.php`:
```php
$max_size = 5 * 1024 * 1024; // 5MB - adjust as needed
```

### PHP Upload Limits
Edit your `php.ini` file if you need larger uploads:
```ini
upload_max_filesize = 10M
post_max_size = 10M
```

---

## 🐛 Troubleshooting

### Issue: "Access Denied" Database Error
**Solution**: Check your database credentials in `config/database.php`

### Issue: Images Not Uploading
**Solution**: 
```bash
# Linux/Mac
chmod 777 uploads/

# Windows: Right-click uploads folder → Properties → Security → Edit → Allow "Full control"
```

### Issue: Blank Page After Form Submission
**Solution**: Enable PHP error reporting in `php.ini`:
```ini
display_errors = On
error_reporting = E_ALL
```

### Issue: 404 on Admin Panel
**Solution**: Ensure mod_rewrite is enabled and .htaccess is working

### Issue: Images Show Broken Icon
**Solution**: Verify images exist in `uploads/` directory and check file permissions

---

## 🎨 Customization

### Change Color Scheme
Edit `includes/header.php` and update the CSS:
```css
.btn-primary {
    background-color: #yourcolor;
}
```

### Add New Categories
Use the admin panel: `Admin Panel → Categories → Add New`

### Modify Database Schema
After making changes to `schema.sql`, reimport:
```bash
mysql -u root -p anter < schema.sql
```

---

## 📸 Screenshots

### Frontend - Homepage
Clean, modern interface with featured posts and sidebar widgets

### Admin Dashboard
Comprehensive statistics and quick access to all features

### Post Editor
Rich editing interface with image upload and category selection

---

## 🔒 Security Notes

1. **Change Default Passwords**: Immediately after installation
2. **Production Environment**: 
   - Disable PHP error display
   - Use strong database passwords
   - Enable HTTPS
3. **File Uploads**: System validates file types and sizes
4. **SQL Injection**: All queries use prepared statements
5. **XSS Protection**: All output is escaped with `htmlspecialchars()`

---

## 📝 Database Schema

### Tables
- `users` - User accounts (admin and regular users)
- `categories` - Post categories
- `tags` - Post tags
- `posts` - Blog posts with content and metadata
- `post_tags` - Many-to-many relationship for posts and tags
- `comments` - User comments on posts
- `likes` - Like/dislike records for posts
- `settings` - Blog configuration (blog name, etc.)

For detailed schema, see `schema.sql`

---

## 🚀 Production Deployment

1. Update `config/database.php` with production credentials
2. Set `display_errors = Off` in `php.ini`
3. Change default passwords
4. Enable HTTPS
5. Set proper file permissions (755 for directories, 644 for files)
6. Keep `uploads/` writable (777 or www-data ownership)
7. Regular database backups

---

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

1. Fork the project
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

---

## 📄 License

This project is licensed under the MIT License - see the LICENSE file for details.

---

## 👨‍💻 Author

**Ahmed Anter**

- LinkedIn: [https://www.linkedin.com/in/ahmedahmedanter/](https://www.linkedin.com/in/ahmedahmedanter/)
- Email: [ahmedahmedanter0@gmail.com]
- GitHub: [@ahmedahmedanter](https://github.com/ahmedahmedanter)

---

## 🙏 Acknowledgments

- Bootstrap 5 for the beautiful UI framework
- Font Awesome for icons
- PHP and MySQL communities

---

## 📞 Support

If you encounter any issues or have questions:

1. Check the [Troubleshooting](#-troubleshooting) section
2. Review existing [Issues](https://github.com/ahmedahmedanter/anter-blog/issues)
3. Create a new issue with detailed information
4. Contact support at [ahmedahmedanter0@gmail.com]

---

## 🔄 Version History

### v3.0.0 (Current)
- ✨ **Fully Responsive Design** - Comprehensive mobile-first responsive design
  - 4 breakpoints: 1200px, 992px, 768px, 576px
  - Optimized for all devices from large desktops to mobile phones
  - Mobile sidebar with toggle and overlay
  - Horizontal scrolling tables on mobile
  - Responsive typography and spacing
- 🔍 **Advanced Sorting & Filtering** - Sort and filter posts in admin panel
  - Sort by: Title, Views, Date (ascending/descending)
  - Filter by: Category, Author, Status
  - Combine multiple filters
- 💡 **Smart Tooltips** - Hover over truncated text to see full content
  - 10-character truncation with "..." for better mobile display
  - Full text visible on hover
  - Help cursor indicator
- 🎨 **Enhanced Sidebar UI** - Modern sidebar with improved visual design
  - Smooth hover effects with gradient overlays
  - Rounded corners and box shadows
  - Better active state indicators
  - Improved spacing and typography
- 🚪 **Header Logout Button** - Moved logout to top navbar for better UX
  - Easily accessible from any page
  - Modern danger button styling
  - Better mobile accessibility
- 🔢 **Sequential Row Numbering** - All admin tables now use sequential numbering
  - Consistent numbering across all pages
  - Better user experience
- 📊 **Improved Tables** - Better table responsiveness and usability
  - Compact styling for medium screens
  - Horizontal scroll on mobile
  - Action buttons optimized for touch
- 🎯 **Better Admin UX** - Multiple improvements to admin panel
  - Improved form layouts
  - Better button placement
  - Enhanced visual feedback

### v2.0.0
- ✨ **Modern UI Redesign** - Complete visual overhaul
- 🎨 **Gradient Design System** - Professional color scheme
- 🔧 **Settings System** - Dynamic blog name configuration
- 📊 **Enhanced Dashboard** - Modern stat cards with icons
- ⚡ **Smooth Animations** - Hover effects and transitions
- 🎯 **Google Fonts** - Inter font family integration
- 💎 **Premium Feel** - Professional, polished interface
- 🖼️ **Better Image Handling** - Smart cleanup on deletion
- 📱 **Improved Responsive** - Enhanced mobile experience
- ✅ **View Post Button** - Quick preview from admin panel

### v1.0.0
- ✅ Initial release
- ✅ Complete blog functionality
- ✅ Admin panel with full CRUD
- ✅ Image upload with validation
- ✅ Comment and like systems
- ✅ Responsive design
- ✅ Search and filtering

---

**Made with ❤️ by Ahmed Anter**
