# Custom Themes Directory

Place your custom WordPress themes in this directory.

## Example Theme Structure

```
wp-content/themes/
├── my-custom-theme/
│   ├── style.css              # Theme stylesheet with header
│   ├── index.php              # Main template file
│   ├── header.php             # Header template
│   ├── footer.php             # Footer template
│   ├── functions.php          # Theme functions
│   ├── single.php             # Single post template
│   ├── page.php               # Page template
│   ├── archive.php            # Archive template
│   ├── search.php             # Search results template
│   ├── 404.php                # 404 error template
│   ├── screenshot.png          # Theme preview image
│   └── assets/
│       ├── css/
│       ├── js/
│       └── images/
└── another-theme/
    └── ...
```

## Development Workflow

1. Create your theme directory in this folder
2. Develop your theme following WordPress standards
3. Test your theme at http://localhost:8000
4. Changes are immediately reflected during development

## WordPress Theme Development Resources

- [WordPress Theme Development Handbook](https://developer.wordpress.org/themes/)
- [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/)
- [Theme Unit Test](https://codex.wordpress.org/Theme_Unit_Test)
