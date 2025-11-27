# 📄 Document Sharing CMS

A secure and user-friendly document sharing platform built with modern web technologies. This CMS allows users to upload, manage, and share documents with controlled access and comprehensive tracking.

## 🛠️ Technologies Used

- **Backend**: PHP 8.0+
- **Database**: MySQL 8.0+
- **Frontend**: HTML5, CSS3, JavaScript
- **Framework**: Bootstrap 5.3.0
- **Icons**: Font Awesome 6.4.0
- **Server**: Apache/Nginx with mod_rewrite
- **Security**: CSRF protection, password hashing, input validation

## 📋 Project Overview

Document Sharing CMS is a comprehensive web application designed for secure document management and sharing. It provides a modern, responsive interface for users to upload, organize, and share documents with controlled access permissions. The system includes user authentication, document categorization, download tracking, and administrative features.

### Key Benefits
- **Secure**: Advanced security measures protect user data and documents
- **User-Friendly**: Intuitive interface designed for all skill levels
- **Scalable**: Built with modern technologies for easy expansion
- **Responsive**: Works seamlessly on desktop, tablet, and mobile devices
- **Customizable**: Easy to modify and extend for specific needs

## ✨ Key Features

### 🔐 Security Features
- **User Authentication**: Secure login system with password hashing
- **CSRF Protection**: Cross-site request forgery prevention
- **File Validation**: Strict file type and size validation
- **Access Control**: User-based document permissions
- **Session Management**: Secure session handling with expiration

### 📁 Document Management
- **File Upload**: Support for multiple document formats (PDF, DOC, DOCX, TXT, RTF, ODT)
- **Document Organization**: Categorize and tag documents
- **Version Control**: Track document changes and updates
- **Search Functionality**: Advanced search across document titles and descriptions
- **Bulk Operations**: Manage multiple documents efficiently

### 👥 User Management
- **User Registration**: Self-service account creation
- **Profile Management**: Update personal information and preferences
- **Role-Based Access**: Different permission levels for users
- **Activity Tracking**: Monitor user actions and document access

### 📊 Analytics & Reporting
- **Download Statistics**: Track document popularity and usage
- **User Activity Logs**: Monitor system usage and security events
- **Storage Analytics**: Monitor disk space usage
- **Performance Metrics**: Track system performance and bottlenecks

### 🌐 Public Sharing
- **Public Documents**: Share documents with public access
- **Controlled Access**: Set specific permissions for document access
- **Link Sharing**: Generate shareable links for documents
- **Access Logging**: Track who accessed shared documents

## 👤 User Roles

### **Regular Users**
- Upload and manage personal documents
- Share documents publicly or privately
- View download statistics for their documents
- Update profile information
- Search and browse public documents

### **Administrators**
- All regular user capabilities
- Manage all documents in the system
- View system-wide statistics and logs
- Monitor user activity and security events
- Access administrative dashboard

## 📁 Project Structure

```
document-cms/
├── config/                  # Configuration files
│   └── database.php         # Database connection settings
├── includes/                # Core PHP functions
│   ├── auth.php             # Authentication functions
│   ├── functions.php        # Utility functions
│   └── upload.php           # File upload handling
├── assets/                  # Static assets
│   └── css/                 # Stylesheets
│       └── style.css        # Main stylesheet
├── uploads/                 # File storage directory
│   ├── .htaccess           # Security rules
│   └── index.php           # Prevent directory listing
├── logs/                    # Application logs
│   └── activity.log        # User activity log
├── .htaccess               # Main security configuration
├── index.php               # Homepage
├── login.php               # Login page
├── register.php            # Registration page
├── dashboard.php           # User dashboard
├── upload.php              # File upload page
├── edit.php                # Edit document page
├── download.php            # File download handler
├── public.php              # Public documents page
├── profile.php             # User profile page
├── logout.php              # Logout handler
├── setup.sql               # Database schema
└── README.md               # This file
```

## 🚀 Setup Instructions

### Prerequisites
- PHP 8.0 or higher
- MySQL 8.0 or higher
- Apache/Nginx web server
- mod_rewrite enabled (Apache)
- File upload permissions

### Installation Steps

1. **Download the Project**
   ```bash
   git clone https://github.com/soikot-shahriaar/document-cms.git
   cd document-cms
   ```

2. **Configure Database**
   - Create a new MySQL database
   - Import the database schema:
     ```bash
     mysql -u username -p database_name < setup.sql
     ```

3. **Configure Database Connection**
   - Edit `config/database.php`
   - Update database credentials:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_NAME', 'your_database_name');
     define('DB_USER', 'your_username');
     define('DB_PASS', 'your_password');
     ```

4. **Set File Permissions**
   ```bash
   chmod 755 uploads/
   chmod 644 .htaccess
   chmod 644 config/database.php
   ```

5. **Configure Web Server**
   - Point your web server to the project directory
   - Ensure mod_rewrite is enabled (Apache)
   - Set proper file permissions

6. **Access the Application**
   - Navigate to your domain in a web browser
   - Register a new account or use default admin credentials:
     - Username: `admin`
     - Password: `admin123`

### Configuration Options

#### File Upload Settings
- Maximum file size: 10MB (configurable in `.htaccess`)
- Allowed file types: PDF, DOC, DOCX, TXT, RTF, ODT
- Storage location: `uploads/` directory

#### Security Settings
- Session timeout: 24 hours
- Password requirements: Minimum 6 characters
- CSRF protection: Enabled by default

## 📖 Usage

### For End Users

1. **Registration & Login**
   - Visit the homepage and click "Register"
   - Fill in your details and create an account
   - Log in with your credentials

2. **Uploading Documents**
   - Navigate to the Dashboard
   - Click "Upload New" button
   - Select your file and add description
   - Choose public or private visibility
   - Click "Upload Document"

3. **Managing Documents**
   - View all your documents in the Dashboard
   - Edit document details (title, description, visibility)
   - Download or delete documents as needed
   - View download statistics

4. **Sharing Documents**
   - Make documents public for anyone to access
   - Share direct download links
   - Monitor who downloads your documents

### For Administrators

1. **System Monitoring**
   - Access comprehensive system statistics
   - Monitor user activity and security events
   - Track storage usage and performance

2. **User Management**
   - View all registered users
   - Monitor user activity and document uploads
   - Manage user permissions if needed

3. **System Maintenance**
   - Review and clean up log files
   - Monitor database performance
   - Backup user data and documents

## 🎯 Intended Use

### Primary Use Cases
- **Educational Institutions**: Share course materials and resources
- **Small Businesses**: Internal document sharing and collaboration
- **Freelancers**: Portfolio and client document management
- **Non-Profit Organizations**: Resource sharing and documentation
- **Personal Use**: Personal document organization and backup

### Recommended Scenarios
- Document sharing within organizations
- Educational content distribution
- Portfolio and resume sharing
- Resource libraries and knowledge bases
- Personal document management

### Limitations
- Not suitable for large-scale enterprise deployments
- Limited to web-based access
- No real-time collaboration features
- Basic version control capabilities

## 🔒 Security Considerations

### File Security
- All uploaded files are stored outside the web root when possible
- Direct access to uploaded files is blocked via `.htaccess`
- Files are served through a controlled download script
- File type validation prevents malicious uploads
- File size limits prevent storage abuse

### User Security
- Passwords are hashed using PHP's `password_hash()` function
- CSRF tokens protect against cross-site request forgery
- Session management includes security headers
- Rate limiting prevents brute force attacks
- Input validation and sanitization prevent XSS attacks

### Database Security
- All database queries use prepared statements
- Database credentials are stored in a separate config file
- User permissions follow the principle of least privilege

### Server Security
- Security headers are set via `.htaccess`
- Directory browsing is disabled
- Sensitive files are protected from direct access
- Error reporting is disabled in production

## 🚨 Troubleshooting

### Common Issues

#### Upload Errors
**Problem**: "File upload failed"
**Solution**: 
- Check file permissions on uploads directory (should be 755)
- Verify file size doesn't exceed `MAX_FILE_SIZE`
- Ensure file type is in `ALLOWED_EXTENSIONS`

#### Database Connection Errors
**Problem**: "Database connection failed"
**Solution**:
- Verify database credentials in `config/database.php`
- Ensure MySQL service is running
- Check database user permissions

#### Login Issues
**Problem**: "Invalid credentials" for admin account
**Solution**:
- Default admin credentials are `admin` / `admin123`
- If changed, reset via database: `UPDATE users SET password_hash = '$2y$10$smShrpI.3/j428chj3mxd.oKC6De7cJh4tlnH.tYF4Yh5IzxEt5Hq' WHERE username = 'admin';`

#### File Download Issues
**Problem**: Files not downloading or 404 errors
**Solution**:
- Check `.htaccess` configuration in uploads directory
- Verify file exists in uploads folder
- Ensure proper file permissions

### Performance Optimization

#### Database Optimization
- Regular database maintenance and optimization
- Index optimization for large datasets
- Consider database connection pooling for high traffic

#### File Storage Optimization
- Implement file compression for text documents
- Consider CDN integration for large deployments
- Regular cleanup of orphaned files

#### Caching
- Enable browser caching for static assets
- Consider implementing Redis or Memcached for session storage
- Use database query caching where appropriate

## 🔄 Updates and Maintenance

### Regular Maintenance Tasks
1. **Database Backups**: Schedule regular automated backups
2. **Log Rotation**: Clean up old log files to prevent disk space issues
3. **Security Updates**: Keep PHP and dependencies updated
4. **Performance Monitoring**: Monitor system performance and optimize as needed
5. **User Management**: Regular review of user accounts and permissions

### Backup Procedures
- **Database**: Export MySQL database regularly
- **Files**: Backup uploads directory
- **Configuration**: Backup config files and .htaccess
- **Logs**: Archive important log files

## 📄 License

**License for RiverTheme**

RiverTheme makes this project available for demo, instructional, and personal use. You can ask for or buy a license from [RiverTheme.com](https://RiverTheme.com) if you want a pro website, sophisticated features, or expert setup and assistance. A Pro license is needed for production deployments, customizations, and commercial use.

**Disclaimer**

The free version is offered "as is" with no warranty and might not function on all devices or browsers. It might also have some coding or security flaws. For additional information or to get a Pro license, please get in touch with [RiverTheme.com](https://RiverTheme.com).
