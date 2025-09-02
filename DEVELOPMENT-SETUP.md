# 🚀 **WordPress Starter Theme - Development Setup**

A professional WordPress starter theme with modern development tools including Vite, Tailwind CSS, and Browser-Sync. This theme is designed to be cloned and customized for individual client projects, then deployed via GitHub Actions.

## 📁 **Project Structure**

```
starter-theme/                      # Theme root
├── style.css                      # Theme information
├── index.php                      # Main template
├── header.php                     # Header template
├── footer.php                     # Footer template
├── page.php                       # Page template
├── single.php                     # Single post template
├── archive.php                    # Archive template
├── search.php                     # Search results template
├── 404.php                        # Error page template
├── functions.php                  # Main theme functions
├── package.json                   # Dependencies and scripts
├── vite.config.js                 # Vite configuration
├── tailwind.config.js             # Tailwind CSS configuration
├── postcss.config.js              # PostCSS configuration
├── tsconfig.json                  # TypeScript configuration
├── assets/                        # Source assets
│   ├── css/                       # CSS files
│   │   └── main.css              # Main CSS with Tailwind
│   ├── js/                        # JavaScript files
│   │   ├── main.ts               # Main JavaScript
│   │   └── utils.ts              # Utility functions
│   └── images/                    # Theme images
├── functions/                     # Organized function files
│   ├── enqueue.php               # Asset loading
│   ├── utilities.php             # Utility functions
│   ├── security.php              # Security features
│   ├── content.php               # Content functions
│   └── theme-setup.php           # Theme setup
├── inc/                          # Theme includes
│   └── performance.php           # Performance optimizations
├── template-parts/                # Reusable components
│   ├── content.php               # Post content template
│   └── content-none.php          # No content template
└── .github/                       # GitHub Actions
    └── workflows/
        └── deploy.yml             # Deployment workflow
```

## 🛠️ **Development Tools**

### **Vite** - Asset Bundling & HMR

- **Port**: `localhost:3000`
- **Features**: CSS/JS Hot Module Replacement (HMR)
- **Build Output**: `dist/` folder in theme directory

### **Tailwind CSS** - Utility-First CSS

- **Configuration**: `tailwind.config.js`
- **Entry Point**: `assets/css/main.css`
- **Build Process**: PostCSS + Vite

### **TypeScript** - JavaScript with Types

- **Configuration**: `tsconfig.json`
- **Entry Point**: `assets/js/main.ts`
- **Build Process**: Vite compilation

## 🚀 **Quick Start for New Client Project**

### **1. Clone Starter Theme**

```bash
# Clone the starter theme for a new client
git clone starter-theme-repo client-x-website-repo
cd client-x-website-repo

# Install dependencies
npm install
```

### **2. Customize Theme**

```bash
# Update theme information
# Edit style.css header with client details
# Customize assets/css/main.css for client design
# Modify PHP templates as needed
# Add client-specific functionality
```

### **3. Configure Deployment**

```bash
# Update .github/workflows/deploy.yml with client server details
# Add server secrets to GitHub repository
# Test deployment workflow
```

### **4. Start Development**

```bash
# Start development server
npm run dev

# This starts Vite for CSS/JS HMR
# WordPress runs on your development server
```

## 📝 **Available Scripts**

| Script               | Description                   |
| -------------------- | ----------------------------- |
| `npm run dev`        | Start Vite development server |
| `npm run build`      | Build production assets       |
| `npm run preview`    | Preview production build      |
| `npm run lint:js`    | Lint JavaScript/TypeScript    |
| `npm run lint:css`   | Lint CSS files                |
| `npm run lint:php`   | Lint PHP files                |
| `npm run format:js`  | Format JavaScript/TypeScript  |
| `npm run format:css` | Format CSS files              |
| `npm run format:php` | Format PHP files              |

## 🔧 **Development Workflow**

### **CSS Changes**

- Edit `assets/css/main.css`
- Changes automatically inject via Vite HMR
- No browser refresh needed

### **JavaScript Changes**

- Edit `assets/js/main.ts` or `assets/js/utils.ts`
- Changes automatically inject via Vite HMR
- No browser refresh needed

### **PHP Changes**

- Edit any `.php` file in the theme
- Refresh browser to see changes
- PHP changes require full page reload

### **Image Changes**

- Place images in `assets/images/`
- Use `image_url('filename.jpg')` function in PHP
- Refresh browser to see image changes

## 🚀 **Deployment Workflow**

### **1. Development Complete**

```bash
# Ensure all changes are committed
git add .
git commit -m "Client theme customization complete"
git push origin main
```

### **2. GitHub Actions Deployment**

```yaml
# .github/workflows/deploy.yml
name: Deploy Client Theme
on:
  push:
    branches: [main]
jobs:
  build-and-deploy:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v3
      - uses: actions/setup-node@v3
      - run: npm install
      - run: npm run build
      - name: Deploy to Server
        uses: appleboy/ssh-action@v0.1.5
        with:
          host: ${{ secrets.HOST }}
          username: ${{ secrets.USERNAME }}
          key: ${{ secrets.SSH_KEY }}
          script: |
            cd /var/www/html/wp-content/themes/
            git pull origin main
            npm install
            npm run build
```

### **3. Deployment Process**

```
Push to main branch → GitHub Actions → Build theme → Deploy to server
├── 1. Developer pushes changes to client theme repo
├── 2. GitHub Actions triggers build process
├── 3. Theme assets compiled (Vite + Tailwind)
├── 4. Deployed to specific theme folder on server
├── 5. Client site automatically uses updated theme
└── 6. No disruption to WordPress core or plugins
```

## 🎯 **Theme Customization Guide**

### **Client-Specific Changes**

#### **Design Customization**

```css
/* assets/css/main.css */
@tailwind base;
@tailwind components;
@tailwind utilities;

/* Client-specific custom styles */
.client-brand {
  @apply text-blue-600 font-bold;
}

.client-hero {
  @apply bg-gradient-to-r from-purple-500 to-pink-500;
}
```

#### **Functionality Customization**

```php
// functions/client-specific.php
function client_specific_features() {
    // Add client-specific functionality
    add_theme_support('woocommerce');
    add_theme_support('custom-logo');
}
add_action('after_setup_theme', 'client_specific_features');
```

#### **Template Customization**

```php
// Customize templates for client needs
// header.php - Client branding and navigation
// index.php - Client-specific layout
// page.php - Client page templates
// single.php - Client post templates
```

### **Asset Management**

#### **Adding New Assets**

```bash
# Add new CSS files
assets/css/client-specific.css

# Add new JavaScript files
assets/js/client-features.ts

# Add new images
assets/images/client-logo.png
```

#### **Asset Loading**

```php
// functions/enqueue.php
function enqueue_client_assets() {
    // Vite will handle the build and versioning
    // Assets are automatically loaded from dist/ folder
}
```

## 🌟 **Theme Features**

### **WordPress Integration**

- Full WordPress hooks support (`wp_head`, `wp_footer`, etc.)
- Custom post types support
- Widget areas and navigation menus
- WooCommerce compatibility
- Gutenberg block editor support

### **Modern Development**

- TypeScript support
- ESLint + Prettier configuration
- PostCSS processing
- Tailwind CSS utility classes
- Alpine.js for interactivity

### **Production Ready**

- Optimized builds via Vite
- Asset manifest for caching
- CSS/JS minification
- Tree shaking for unused code removal

## 🔒 **Security & Best Practices**

### **Theme Security**

- Sanitize all user inputs
- Use WordPress nonces for forms
- Escape output with proper functions
- Keep dependencies updated

### **Deployment Security**

- Use SSH keys for server access
- Store secrets in GitHub repository
- Limit server access permissions
- Regular security audits

## 🚨 **Troubleshooting**

### **Build Issues**

```bash
# Clean and rebuild
rm -rf dist
npm run build
```

### **Deployment Failures**

1. Check GitHub Actions logs
2. Verify server SSH access
3. Check server file permissions
4. Verify theme folder exists

### **Theme Not Updating**

1. Check theme assignment in WordPress
2. Verify deployment completed successfully
3. Clear WordPress cache
4. Check file permissions on server

## 📚 **Next Steps**

1. **Customize for Client**: Edit theme information and styles
2. **Add Client Features**: Implement client-specific functionality
3. **Test Deployment**: Verify GitHub Actions workflow
4. **Deploy to Production**: Push to main branch
5. **Monitor Updates**: Track deployment success

## 🎯 **Client Project Workflow**

### **Starting New Client Project**

```bash
# 1. Clone starter theme
git clone starter-theme-repo client-x-website-repo

# 2. Customize for specific client
cd client-x-website-repo
# Make client-specific changes

# 3. Set up deployment
# Configure .github/workflows/deploy.yml
# Add server secrets to GitHub

# 4. Deploy
git add .
git commit -m "Initial client theme setup"
git push origin main
```

### **Ongoing Development**

```bash
# 1. Make changes locally
# 2. Test with npm run dev
# 3. Commit changes
git add .
git commit -m "Add client feature X"
git push origin main

# 4. GitHub Actions automatically deploys
```

---

**🎉 Your starter theme is ready for professional client development and deployment!**

This theme provides a solid foundation that can be customized for each client while maintaining a professional deployment workflow through GitHub Actions.
