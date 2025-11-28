# 🖼️ Gallery CMS - Modern Image Gallery Management System

A beautiful, responsive Gallery Content Management System with an intuitive admin panel and stunning public gallery interface. Built with modern web technologies and designed for easy image management and display.

## 🛠️ Technologies Used

### **Backend Technologies**
- **PHP 7.4+** - Server-side scripting and application logic
- **MySQL/PDO** - Database management with secure connections
- **Apache** - Web server with .htaccess configuration

### **Frontend Technologies**
- **HTML5** - Semantic markup and structure
- **CSS3** - Modern styling with custom properties and animations
- **JavaScript (ES6+)** - Interactive functionality and AJAX
- **Bootstrap 5** - Responsive framework and components
- **Font Awesome 5** - Icon library for UI elements

### **Libraries & Dependencies**
- **Lightbox2** - Image lightbox and gallery functionality
- **Inter Font** - Modern typography for better readability
- **CDN Resources** - Bootstrap, Font Awesome, and Lightbox2

## 📋 Project Overview

Gallery CMS is a complete image management solution that allows users to:
- Upload and organize images into categories
- Display images in a beautiful, responsive gallery
- Manage content through an intuitive admin panel
- Filter and search images by categories
- Enjoy a modern, professional user interface

The system is designed to be lightweight, fast, and easy to use while providing powerful image management capabilities.

## ✨ Key Features

### **Public Gallery**
- 🎨 **Modern Design** - Beautiful, responsive interface with glass morphism effects
- 📱 **Mobile Responsive** - Optimized for all devices and screen sizes
- 🔍 **Category Filtering** - Filter images by categories (Nature, Portrait, Architecture, etc.)
- 📄 **Pagination** - Efficient image loading with pagination support
- 🔍 **Lightbox Integration** - Full-screen image viewing with Lightbox2
- ⚡ **Fast Loading** - Optimized image loading and caching
- 🎭 **Smooth Animations** - CSS animations and transitions for enhanced UX

### **Admin Panel**
- 🔐 **Secure Authentication** - Session-based login system
- 📊 **Dashboard Overview** - Statistics and recent uploads display
- 📤 **Drag & Drop Upload** - Easy image upload with preview functionality
- ✏️ **Image Management** - Edit captions, delete images, bulk operations
- 📁 **Category Management** - Organize images into categories
- 🔄 **Real-time Updates** - Instant feedback on operations
- 📱 **Responsive Admin** - Mobile-friendly admin interface

### **Technical Features**
- 🛡️ **Security** - CSRF protection, input sanitization, secure file handling
- 🗄️ **Database** - Efficient MySQL schema with proper relationships
- 📁 **File Management** - Automatic file organization and cleanup
- 🔧 **Easy Setup** - One-click installation process
- 📚 **Documentation** - Comprehensive guides and documentation

## 👥 User Roles

### **Public Users (Gallery Visitors)**
- **Access Level**: Public gallery only
- **Permissions**:
  - View all published images
  - Filter images by categories
  - Use lightbox for full-screen viewing
  - Navigate through paginated results
- **Access Point**: Main gallery page (`index.php`)

### **Administrators**
- **Access Level**: Full system access
- **Permissions**:
  - Upload and manage images
  - Edit image captions and metadata
  - Delete images and files
  - View system statistics
  - Manage categories
  - Access admin dashboard
- **Access Point**: Admin panel (`/admin/login.php`)
- **Default Credentials**: `admin` / `admin123`

## 📁 Project Structure

```
gallery-cms/
├── 📁 admin/                    # Admin panel files
│   ├── dashboard.php           # Main admin dashboard
│   ├── login.php              # Admin login page
│   ├── logout.php             # Logout functionality
│   ├── manage.php             # Image management
│   └── upload.php             # Image upload interface
│
├── 📁 includes/                # Core application files
│   └── config.php             # Database configuration
│
├── 📁 sql/                     # Database files
│   └── database.sql           # Database schema
│
├── 📁 uploads/                 # Image storage
│   ├── nature_*.jpg           # Nature category images (4 files)
│   ├── portrait_*.jpg         # Portrait category images (4 files)
│   ├── arch_*.jpg             # Architecture category images (4 files)
│   ├── abstract_*.jpg         # Abstract category images (4 files)
│   ├── food_*.jpg             # Food category images (4 files)
│   └── travel_*.jpg           # Travel category images (4 files)
│
├── 📄 index.php               # Main gallery page (public)
├── 📄 install.php             # Installation script
├── 📄 .htaccess               # Apache configuration
├── 📄 README.md               # Project documentation
└── 📄 PROJECT_STRUCTURE.md    # Detailed structure guide
```

## 🚀 Setup Instructions

### **Prerequisites**
- Web server with PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache web server with mod_rewrite enabled
- GD extension for PHP (for image processing)

### **Installation Steps**

1. **Download and Extract**
   ```bash
   # Download the project files
   # Extract to your web server directory
   ```

2. **Upload Files**
   - Upload all project files to your web server
   - Ensure the `uploads/` directory is writable (chmod 755)

3. **Database Setup**
   - Create a new MySQL database
   - Note the database name, username, and password

4. **Run Installation**
   - Navigate to `http://localhost/project_name/install.php` (or `http://your-domain.com/install.php` for production)
   - Follow the installation wizard
   - Enter your database credentials
   - Complete the setup process

5. **Access the System**
   - **Public Gallery**: `http://localhost/project_name/` (or `http://your-domain.com/` for production)
   - **Admin Panel**: `http://localhost/project_name/admin/login.php` (or `http://your-domain.com/admin/login.php` for production)
   - **Default Admin Credentials**: `admin` / `admin123`
   
   **Note**: Replace `project_name` with your actual project folder name. The application uses relative paths and will automatically work with any base URL configuration.

### **Configuration**
- Edit `includes/config.php` for database settings
- The base URL is automatically detected - no manual configuration needed
- Modify `.htaccess` for custom URL rewriting (if needed)
- Update admin credentials after first login

## 📖 Usage

### **For Gallery Visitors**
1. **Browse Images**: Visit the main gallery page to view all images
2. **Filter by Category**: Use the category filter to find specific types of images
3. **View Full Size**: Click on any image to open it in the lightbox viewer
4. **Navigate**: Use pagination to browse through multiple pages of images

### **For Administrators**
1. **Login**: Access the admin panel with your credentials
2. **Dashboard**: View system statistics and recent uploads
3. **Upload Images**: Use the drag & drop interface to upload new images
4. **Manage Content**: Edit captions, delete images, or organize categories
5. **Monitor**: Check upload statistics and system health

### **Image Management**
- **Supported Formats**: JPEG, PNG, GIF, WebP
- **File Size Limit**: Configurable (default: 10MB)
- **Automatic Processing**: Images are automatically optimized and categorized
- **Metadata**: Captions and descriptions can be added to each image

## 🎯 Intended Use

### **Perfect For**
- **Photography Portfolios** - Showcase professional photography work
- **Art Galleries** - Display artwork and creative projects
- **Business Websites** - Corporate image galleries and portfolios
- **Personal Blogs** - Share personal photos and memories
- **Educational Institutions** - Student work and project galleries
- **Real Estate** - Property photo galleries
- **E-commerce** - Product image galleries

### **Use Cases**
- **Professional Photography** - Portfolio websites for photographers
- **Art Exhibitions** - Online art galleries and exhibitions
- **Corporate Websites** - Company image libraries and media galleries
- **Personal Projects** - Family photo sharing and personal collections
- **Educational Content** - Academic project galleries and student portfolios
- **Event Photography** - Wedding, event, and celebration photo galleries

### **Scalability**
- **Small to Medium Scale** - Ideal for portfolios and small galleries
- **Easy Customization** - Simple to modify and extend
- **Performance Optimized** - Fast loading and efficient resource usage
- **Mobile Friendly** - Responsive design for all devices

## 📄 License

**License for RiverTheme**

RiverTheme makes this project available for demo, instructional, and personal use. You can ask for or buy a license from [RiverTheme.com](https://RiverTheme.com) if you want a pro website, sophisticated features, or expert setup and assistance. A Pro license is needed for production deployments, customizations, and commercial use.

**Disclaimer**

The free version is offered "as is" with no warranty and might not function on all devices or browsers. It might also have some coding or security flaws. For additional information or to get a Pro license, please get in touch with [RiverTheme.com](https://RiverTheme.com).
