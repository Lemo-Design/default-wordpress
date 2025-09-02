# WordPress Development Guide: Docker + SpinupWP

A complete guide for professional WordPress development using Docker for local development and SpinupWP for production deployment.

## 🎯 Overview

This guide covers a modern WordPress development workflow that combines:

- **Docker** for fast, isolated local development
- **Modern tooling** with Vite, Tailwind CSS, and hot reloading
- **Professional performance** with critical CSS and optimizations
- **Clean development environment** optimized for WordPress themes

## 📋 Table of Contents

1. [Project Structure](#project-structure)
2. [Local Development Setup](#local-development-setup)
3. [Development Workflow](#development-workflow)
4. [Deployment Strategy](#deployment-strategy)
5. [Branch Management](#branch-management)
6. [Best Practices](#best-practices)
7. [Troubleshooting](#troubleshooting)
8. [Advanced Topics](#advanced-topics)

---

## 🏗️ Project Structure

### Repository Organization

```
default-wordpress/
├── docker-compose.yml              # Docker environment configuration
├── wp-content/                     # Your custom WordPress content
│   ├── themes/
│   │   └── starter-theme/          # Custom starter theme
│   ├── plugins/                    # Custom plugins
│   └── mu-plugins/                 # Must-use plugins
├── scripts/
│   ├── wordpress.sh                # Local environment management
│   └── dev-server.js               # Development server
├── src/                            # Source files
│   ├── css/                        # CSS source files
│   ├── js/                         # JavaScript source files
│   └── images/                     # Image source files
├── .vscode/                        # VS Code configuration
├── .gitignore                      # Git ignore rules
├── README.md                       # Project overview
└── DEVELOPMENT-SETUP.md            # Development setup guide
```

### Development Workflow

- **`main`** - Development branch with hot reloading and modern tooling
- **Local development** - Docker + Vite + Tailwind CSS + hot reloading
- **Production ready** - Optimized builds with critical CSS and performance enhancements

---

## 🚀 Local Development Setup

### Prerequisites

- Docker Desktop installed and running
- Git for version control
- Code editor (VS Code, Cursor, etc.)

### Initial Setup

1. **Clone/Create Project**

   ```bash
   git clone <your-repo>
   cd wordpress-project
   ```

2. **Start Local Environment**

   ```bash
   ./scripts/wordpress.sh start
   ```

3. **Access WordPress**
   - WordPress: http://localhost:8000
   - phpMyAdmin: http://localhost:8080

### Environment Management

```bash
# Start environment
./scripts/wordpress.sh start

# Stop environment
./scripts/wordpress.sh stop

# View logs
./scripts/wordpress.sh logs

# Create database backup
./scripts/wordpress.sh backup

# Restore database
./scripts/wordpress.sh restore backup-file.sql

# Clean everything (WARNING: deletes all data)
./scripts/wordpress.sh clean
```

---

## 💻 Development Workflow

### Daily Development Process

1. **Start Development Environment**

   ```bash
   ./scripts/wordpress.sh start
   ```

2. **Develop Your Code**
   - Edit themes in `wp-content/themes/your-theme/`
   - Edit plugins in `wp-content/plugins/your-plugin/`
   - Changes are immediately reflected at http://localhost:8000

3. **Test Your Changes**
   - Visit your local WordPress site
   - Test functionality
   - Check for errors in browser console

4. **Commit Your Work**
   ```bash
   git add .
   git commit -m "Add new feature to custom theme"
   git push origin main
   ```

### Theme Development

#### Basic Theme Structure

```
wp-content/themes/your-custom-theme/
├── style.css              # Theme stylesheet with header
├── index.php              # Main template file
├── header.php             # Header template
├── footer.php             # Footer template
├── functions.php          # Theme functions
├── single.php             # Single post template
├── page.php               # Page template
├── archive.php            # Archive template
├── search.php             # Search results template
├── 404.php                # 404 error template
├── screenshot.png          # Theme preview image
└── assets/
    ├── css/
    ├── js/
    └── images/
```

#### Theme Development Best Practices

- Use WordPress coding standards
- Implement proper template hierarchy
- Add theme support for features
- Use WordPress hooks and filters
- Test with different content types

### Plugin Development

#### Basic Plugin Structure

```
wp-content/plugins/your-custom-plugin/
├── your-custom-plugin.php  # Main plugin file
├── includes/               # PHP classes and functions
├── admin/                  # Admin interface files
├── public/                 # Frontend files
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
├── languages/              # Translation files
└── readme.txt              # Plugin readme
```

#### Plugin Development Best Practices

- Follow WordPress plugin development guidelines
- Use proper activation/deactivation hooks
- Implement security measures
- Add proper error handling
- Use WordPress coding standards

---

## 🚀 Deployment Strategy

### Deployment Workflow

1. **Build Deployment Package**

   ```bash
   ./scripts/build-for-spinupwp.sh
   ```

2. **Deploy to Production Branch**

   ```bash
   ./scripts/deploy-to-branch.sh production
   ```

3. **SpinupWP Auto-Deploys**
   - SpinupWP detects changes to production branch
   - Automatically deploys to your live site

### Deployment Options

#### Option 1: Branch Deployment (Recommended)

```bash
# Single command deployment
./scripts/deploy-to-branch.sh production
```

**Benefits:**

- Single repository management
- Automated build and deployment
- Clean separation of development and production code
- Easy rollback capabilities

#### Option 2: Separate Repository

1. Build deployment package
2. Copy to separate deployment repository
3. Connect deployment repo to SpinupWP

#### Option 3: Manual Upload

1. Build deployment package
2. Upload via FTP to SpinupWP
3. Configure manually

### SpinupWP Configuration

1. **Connect Repository**
   - Go to SpinupWP dashboard
   - Add your repository
   - Set deployment branch to `production`

2. **Environment Variables**
   - Database credentials (auto-configured)
   - WordPress security keys
   - Custom environment variables

3. **SSL Certificate**
   - Enable SSL/HTTPS
   - Configure redirects

---

## 🌿 Branch Management

### Branch Strategy

#### Main Branch (Development)

- Contains Docker configuration
- Your custom themes and plugins
- Development scripts and documentation
- **No WordPress core files**

#### Production Branch (Deployment)

- Complete WordPress installation
- WordPress core files
- Your custom themes and plugins
- Production configuration

### Branch Workflow

```bash
# Development workflow
git checkout main
./scripts/wordpress.sh start
# Develop and test locally
git add .
git commit -m "Add new feature"
git push origin main

# Deployment workflow
./scripts/deploy-to-branch.sh production
# SpinupWP auto-deploys from production branch
```

### Branch Maintenance

```bash
# Update production branch with latest WordPress
./scripts/deploy-to-branch.sh production

# Create staging branch for testing
./scripts/deploy-to-branch.sh staging

# Rollback to previous deployment
git checkout production
git reset --hard HEAD~1
git push origin production --force
```

---

## ✅ Best Practices

### Development Best Practices

1. **Version Control**
   - Commit frequently with descriptive messages
   - Use feature branches for major changes
   - Keep commits atomic and focused

2. **Code Quality**
   - Follow WordPress coding standards
   - Use proper indentation and formatting
   - Add comments for complex logic
   - Test thoroughly before deployment

3. **Security**
   - Never commit sensitive data
   - Use environment variables for credentials
   - Validate and sanitize user input
   - Keep WordPress and plugins updated

4. **Performance**
   - Optimize database queries
   - Minimize HTTP requests
   - Use caching where appropriate
   - Optimize images and assets

### Deployment Best Practices

1. **Pre-Deployment Checklist**
   - [ ] All tests pass locally
   - [ ] No debugging code in production
   - [ ] Database backup created
   - [ ] Security keys updated
   - [ ] SSL certificate configured

2. **Post-Deployment Verification**
   - [ ] Site loads correctly
   - [ ] All functionality works
   - [ ] No errors in logs
   - [ ] Performance is acceptable
   - [ ] Backup system working

3. **Monitoring**
   - Set up error monitoring
   - Monitor performance metrics
   - Regular security scans
   - Backup verification

### File Organization

#### What to Version Control

- ✅ Custom themes and plugins
- ✅ Docker configuration
- ✅ Build and deployment scripts
- ✅ Documentation
- ✅ Environment templates

#### What NOT to Version Control

- ❌ WordPress core files (managed by Docker)
- ❌ Database dumps (unless for specific purposes)
- ❌ User uploads
- ❌ Cache files
- ❌ Sensitive configuration files

---

## 🔧 Troubleshooting

### Common Issues

#### Docker Issues

```bash
# Container won't start
docker-compose down
docker-compose up -d

# Permission issues
sudo chown -R $USER:$USER wp-content/

# Port conflicts
# Edit docker-compose.yml to use different ports
```

#### WordPress Issues

```bash
# Database connection errors
# Check wp-config.php settings

# Plugin conflicts
# Disable plugins one by one to identify

# Theme issues
# Check for hardcoded URLs
# Verify file permissions
```

#### Deployment Issues

```bash
# Build fails
# Check for syntax errors in PHP files
# Verify all required files exist

# Deployment fails
# Check SpinupWP logs
# Verify repository connection
# Check branch configuration
```

### Debugging Tools

1. **WordPress Debug**

   ```php
   // Add to wp-config.php for development
   define('WP_DEBUG', true);
   define('WP_DEBUG_LOG', true);
   define('WP_DEBUG_DISPLAY', false);
   ```

2. **Docker Logs**

   ```bash
   ./scripts/wordpress.sh logs
   ```

3. **Database Debugging**
   - Use phpMyAdmin at http://localhost:8080
   - Check WordPress database tables
   - Verify data integrity

---

## 🚀 Advanced Topics

### Custom Docker Configuration

#### Custom PHP Extensions

```dockerfile
FROM wordpress:latest

# Install additional PHP extensions
RUN apt-get update && apt-get install -y \
    php-imagick \
    php-redis \
    && rm -rf /var/lib/apt/lists/*
```

#### Custom WordPress Configuration

```dockerfile
# Copy custom wp-config.php
COPY wp-config-docker.php /var/www/html/wp-config.php

# Set proper permissions
RUN chown -R www-data:www-data /var/www/html
```

### Automated Testing

#### PHPUnit Setup

```bash
# Install PHPUnit
composer require --dev phpunit/phpunit

# Create test configuration
# Add tests/ directory
# Configure CI/CD pipeline
```

#### Frontend Testing

```bash
# Install testing tools
npm install --save-dev jest puppeteer

# Create test scripts
# Add to package.json
```

### CI/CD Pipeline

#### GitHub Actions Example

```yaml
name: Deploy to SpinupWP

on:
  push:
    branches: [main]

jobs:
  deploy:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v2
      - name: Deploy to production
        run: |
          ./scripts/deploy-to-branch.sh production
```

### Performance Optimization

#### Caching Strategy

- Object caching (Redis/Memcached)
- Page caching
- CDN integration
- Database optimization

#### Asset Optimization

- Minify CSS/JS
- Optimize images
- Use WebP format
- Implement lazy loading

---

## 📚 Resources

### Documentation

- [WordPress Developer Handbook](https://developer.wordpress.org/)
- [Docker Documentation](https://docs.docker.com/)
- [SpinupWP Documentation](https://spinupwp.com/docs/)

### Tools

- [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/)
- [PHP_CodeSniffer](https://github.com/squizlabs/PHP_CodeSniffer)
- [WordPress Theme Check](https://wordpress.org/plugins/theme-check/)

### Communities

- [WordPress.org Forums](https://wordpress.org/support/)
- [Stack Overflow](https://stackoverflow.com/questions/tagged/wordpress)
- [WordPress Slack](https://make.wordpress.org/chat/)

---

## 📝 Quick Reference

### Essential Commands

```bash
# Local development
./scripts/wordpress.sh start
./scripts/wordpress.sh stop
./scripts/wordpress.sh logs

# Deployment
./scripts/build-for-spinupwp.sh
./scripts/deploy-to-branch.sh production

# Git workflow
git add .
git commit -m "Description"
git push origin main
```

### File Locations

- **Local WordPress**: http://localhost:8000
- **Local phpMyAdmin**: http://localhost:8080
- **Custom themes**: `wp-content/themes/`
- **Custom plugins**: `wp-content/plugins/`
- **Docker config**: `docker-compose.yml`
- **Build output**: `build/` (temporary)

### Environment Variables

- `WORDPRESS_DB_HOST`: Database host
- `WORDPRESS_DB_NAME`: Database name
- `WORDPRESS_DB_USER`: Database user
- `WORDPRESS_DB_PASSWORD`: Database password
- `WORDPRESS_DEBUG`: Debug mode

---

This guide provides a complete foundation for professional WordPress development using modern tools and practices. Use it as a reference for all your WordPress projects and adapt it to your specific needs.
