# 🎯 VS Code Setup for WordPress Development

A clean, focused VS Code configuration optimized for WordPress theme development with TypeScript, PHP, and modern tooling.

## ✨ Essential Extensions

### **Core Development**

- **TypeScript**: `ms-vscode.vscode-typescript-next` - Full TypeScript support
- **PHP**: `bmewburn.vscode-intelephense-client` - PHP language server
- **Debugging**: `xdebug.php-debug` - PHP debugging support

### **WordPress Development**

- **WordPress Snippets**: `wordpresstools.wordpress-snippets` - WordPress code snippets
- **Coding Standards**: `wordpresstools.wordpress-coding-standards` - WordPress coding standards
- **Theme Development**: `wordpresstools.wordpress-theme-development` - Theme development tools

### **Code Quality**

- **ESLint**: `dbaeumer.vscode-eslint` - JavaScript/TypeScript linting
- **Prettier**: `esbenp.prettier-vscode` - Code formatting

### **Git & Version Control**

- **GitLens**: `eamodio.gitlens` - Enhanced Git functionality

### **File Management**

- **JSON**: `ms-vscode.vscode-json` - JSON language support
- **Tailwind CSS**: `bradlc.vscode-tailwindcss` - Tailwind CSS IntelliSense

### **Productivity**

- **Auto Rename Tag**: `formulahendry.auto-rename-tag` - Auto-rename paired HTML tags
- **Path Intellisense**: `christian-kohler.path-intellisense` - Path autocompletion
- **CSS Peek**: `ms-vscode.vscode-css-peek` - Peek CSS definitions

## 🚫 **What We Removed**

- **Theme extensions** - Dracula, Tomorrow Kit themes
- **Icon extensions** - Material Icon Theme, VSCode Icons
- **Duplicate extensions** - Removed redundant TypeScript extension
- **Unnecessary settings** - Cleaned up editor preferences

## ⚙️ **Key Settings**

### **TypeScript Configuration**

- Auto-imports enabled
- Relative import paths
- Auto-update imports on file move

### **PHP Configuration**

- Validation enabled
- Custom executable path
- WordPress file associations

### **Editor Configuration**

- Format on save
- ESLint auto-fix on save
- 2-space indentation
- Word wrap enabled
- Minimap disabled

### **File Watching**

- Excludes `node_modules`, `resources`, `dist`, `.git`
- Optimized for WordPress theme development

### **Search & Replace**

- Excludes build artifacts and dependencies
- Focuses on source code

## 🎯 **Why This Setup?**

### **Performance Focused**

- No unnecessary extensions
- Clean, minimal settings
- Optimized file watching

### **Development Focused**

- Essential tools only
- WordPress-specific extensions
- Modern development workflow

### **Team Friendly**

- Consistent settings
- No personal theme preferences
- Focus on functionality over aesthetics

## 🚀 **Getting Started**

1. **Install VS Code** (if not already installed)
2. **Install recommended extensions**:
   - Open Command Palette (`Cmd/Ctrl + Shift + P`)
   - Type "Extensions: Install Recommended Extensions"
   - Install all recommended extensions

3. **Verify settings**:
   - Settings are automatically applied
   - No additional configuration needed

## 🔧 **Customization**

### **Adding Personal Extensions**

- Install themes/icons if desired
- Add language-specific extensions
- Customize editor appearance

### **Modifying Settings**

- Edit `.vscode/settings.json`
- Add workspace-specific preferences
- Override global settings as needed

## 📁 **File Structure**

```
.vscode/
├── extensions.json    # Recommended extensions
└── settings.json      # Workspace settings
```

## 🎉 **Benefits**

- **Faster VS Code startup** - Fewer extensions
- **Cleaner interface** - No unnecessary themes/icons
- **Better performance** - Optimized file watching
- **Team consistency** - Same setup for all developers
- **Focus on development** - Essential tools only

---

**This setup provides everything you need for WordPress theme development without the bloat! 🚀**
