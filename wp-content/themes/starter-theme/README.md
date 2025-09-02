# Starter Theme

A clean, minimal WordPress starter theme with Tailwind CSS, Alpine.js, and hot reloading for development.

## 🚀 Features

- **Tailwind CSS** - Utility-first CSS framework for rapid UI development
- **Alpine.js** - Lightweight JavaScript framework for reactive components
- **JavaScript Bundling** - esbuild for modern JS bundling and minification
- **Image Optimization** - Sharp for image processing, resizing, and WebP conversion
- **Code Quality** - ESLint for JavaScript and PHP Code Sniffer for PHP
- **HTML Minification** - Automatic HTML output minification in production
- **PostCSS Processing** - Autoprefixer and CSS optimization
- **Hot Reloading** - Automatic page refresh when files are modified (development only)
- **Responsive Design** - Mobile-first responsive layout
- **Clean Code** - Minimal, well-structured PHP and JavaScript
- **Modern UI** - Clean, modern design with smooth animations
- **SEO Ready** - Proper HTML structure and meta tags
- **Accessibility** - WCAG compliant with proper focus states

## 📁 File Structure

```
starter-theme/
├── style.css              # Theme stylesheet with header
├── functions.php          # Theme functions and setup
├── index.php              # Main template file
├── header.php             # Header template
├── footer.php             # Footer template
├── single.php             # Single post template
├── page.php               # Page template
├── resources/
│   ├── css/
│   │   └── main.css       # Generated CSS (Tailwind + PostCSS)
│   ├── js/
│   │   └── main.js        # Generated JavaScript (esbuild)
│   └── images/
│       └── *.{jpg,png,webp,svg}  # Optimized images
└── README.md              # This file
```

## 🛠️ Development

### Prerequisites

- WordPress development environment running
- Modern web browser
- Code editor

### Getting Started

1. **Start development environment:**

   ```bash
   npm run dev
   ```

2. **Activate the theme** in WordPress admin (Appearance > Themes)
3. **Start developing** - edit files in the theme directory
4. **View changes** immediately in your browser at http://localhost:3000

### Hot Reloading with Vite

The theme uses Vite for modern, fast hot reloading:

- **Instant refresh** when CSS or JS files are modified
- **HMR (Hot Module Replacement)** for seamless development
- **Fast build times** with esbuild and modern tooling
- **Professional tool** used by developers worldwide
- **Easy setup** with npm scripts

### Customization

#### CSS Customization

Edit `resources/css/main.css` to add custom styles:

```css
/* Custom button styles */
.btn-custom {
  @apply bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700;
}
```

#### JavaScript Customization

Edit `resources/js/main.js` to add custom functionality:

```javascript
// Custom function
function myCustomFunction() {
  console.log('Hello from Starter Theme!');
}
```

#### Alpine.js Components

Add Alpine.js components in your templates:

```html
<div x-data="{ count: 0 }">
  <button @click="count++" class="btn-primary">
    Count: <span x-text="count"></span>
  </button>
</div>
```

## 🎨 Design System

### Colors

- **Primary**: Blue (#3B82F6)
- **Secondary**: Gray (#6B7280)
- **Success**: Green (#10B981)
- **Warning**: Yellow (#F59E0B)
- **Error**: Red (#EF4444)

### Typography

- **Headings**: Bold, large text
- **Body**: Clean, readable font
- **Links**: Blue with hover effects

### Components

- **Buttons**: Primary and secondary styles
- **Cards**: Clean, shadowed containers
- **Forms**: Styled inputs and labels
- **Navigation**: Responsive menu system

## 📱 Responsive Design

The theme is built with a mobile-first approach:

- **Mobile**: Single column layout
- **Tablet**: Two column grid
- **Desktop**: Three column grid

## 🔧 Configuration

### Theme Support

The theme supports:

- Custom logo
- Post thumbnails
- HTML5 markup
- Custom navigation menus
- Widget areas
- Customizer integration

### Menu Locations

- **Primary Menu**: Main navigation
- **Footer Menu**: Footer links

### Widget Areas

- **Sidebar**: Main sidebar widget area

## 🚀 Performance

### Optimizations

- **Minimal CSS**: Only essential styles
- **Efficient JavaScript**: Lightweight interactions
- **Lazy Loading**: Images load as needed
- **CDN Resources**: Tailwind and Alpine.js from CDN

### Best Practices

- Use Tailwind utility classes for styling
- Keep JavaScript minimal and focused
- Optimize images before uploading
- Use semantic HTML structure

## 🐛 Troubleshooting

### Common Issues

**Hot reload not working:**

- Ensure you're on localhost
- Check browser console for errors
- Verify file permissions

**Styles not loading:**

- Check if Tailwind CSS CDN is accessible
- Verify CSS file paths
- Clear browser cache

**JavaScript errors:**

- Check browser console
- Verify Alpine.js is loading
- Check for syntax errors

### Debug Mode

Enable WordPress debug mode in `wp-config.php`:

```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
```

## 📚 Resources

- [Tailwind CSS Documentation](https://tailwindcss.com/docs)
- [Alpine.js Documentation](https://alpinejs.dev/)
- [WordPress Theme Development](https://developer.wordpress.org/themes/)
- [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/)

## 🤝 Contributing

1. Fork the theme
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📄 License

This theme is open source and available under the GPL v2 or later.

---

**Happy coding! 🎉**
