# Custom Plugins Directory

Place your custom WordPress plugins in this directory.

## Example Plugin Structure

```
wp-content/plugins/
├── my-custom-plugin/
│   ├── my-custom-plugin.php    # Main plugin file
│   ├── includes/               # PHP classes and functions
│   ├── admin/                  # Admin interface files
│   ├── public/                 # Frontend files
│   ├── assets/
│   │   ├── css/
│   │   ├── js/
│   │   └── images/
│   ├── languages/              # Translation files
│   └── readme.txt              # Plugin readme
└── another-plugin/
    └── ...
```

## Development Workflow

1. Create your plugin directory in this folder
2. Develop your plugin following WordPress standards
3. Test your plugin at http://localhost:8000
4. Changes are immediately reflected during development

## WordPress Plugin Development Resources

- [WordPress Plugin Development Handbook](https://developer.wordpress.org/plugins/)
- [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/)
- [Plugin API Reference](https://developer.wordpress.org/plugins/hooks/)
