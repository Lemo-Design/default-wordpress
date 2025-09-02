const { execSync } = require('child_process');
const fs = require('fs').promises;
const path = require('path');
const glob = require('glob');

// Configuration
const config = {
  phpFiles: [
    'wp-content/themes/**/*.php',
    'wp-content/plugins/**/*.php',
    'wp-content/mu-plugins/**/*.php',
  ],
  ignorePatterns: [
    'node_modules/**',
    'vendor/**',
    'wp-content/themes/starter-theme/resources/**',
  ],
  standards: ['WordPress', 'PSR12'],
  severity: 1, // 0 = errors only, 1 = warnings and errors
};

/**
 * Check if PHP is available
 */
function checkPHP() {
  try {
    execSync('php --version', { stdio: 'pipe' });
    return true;
  } catch (error) {
    return false;
  }
}

/**
 * Check if PHPCS is available
 */
function checkPHPCS() {
  try {
    // Try vendor path first
    execSync('./vendor/bin/phpcs --version', { stdio: 'pipe' });
    return true;
  } catch (error) {
    try {
      // Try global installation
      execSync('phpcs --version', { stdio: 'pipe' });
      return true;
    } catch (error) {
      return false;
    }
  }
}

/**
 * Install PHPCS via Composer (if not available)
 */
async function installPHPCS() {
  console.log('📦 Installing PHP Code Sniffer...');
  
  try {
    // Check if composer.json exists, create if not
    if (!fs.existsSync('composer.json')) {
      const composerJson = {
        name: 'default-wordpress/php-tools',
        description: 'PHP development tools for WordPress',
        require: {},
        requireDev: {
          'squizlabs/php_codesniffer': '^3.7',
          'wp-coding-standards/wpcs': '^3.0',
        },
        scripts: {
          'lint:php': 'phpcs --standard=WordPress wp-content/',
          'lint:php:fix': 'phpcbf --standard=WordPress wp-content/',
        },
      };
      
      await fs.writeFile('composer.json', JSON.stringify(composerJson, null, 2));
    }
    
    // Install dependencies
    execSync('composer install', { stdio: 'inherit' });
    
    // Set WordPress as default standard
    try {
      execSync('phpcs --config-set default_standard WordPress', { stdio: 'pipe' });
    } catch (error) {
      // Ignore if already set
    }
    
    console.log('✅ PHP Code Sniffer installed successfully');
    return true;
  } catch (error) {
    console.error('❌ Failed to install PHP Code Sniffer:', error.message);
    return false;
  }
}

/**
 * Run PHP linting
 */
async function lintPHP() {
  console.log('🔍 Running PHP linting...');
  
  // Check if PHP is available
  if (!checkPHP()) {
    console.error('❌ PHP is not available. Please install PHP or use Docker.');
    return false;
  }
  
  // Check if PHPCS is available (try vendor path first)
  if (!checkPHPCS()) {
    console.log('⚠️  PHP Code Sniffer not found. Attempting to install...');
    const installed = await installPHPCS();
    if (!installed) {
      console.error('❌ Could not install PHP Code Sniffer. Please install manually:');
      console.error('   composer require --dev squizlabs/php_codesniffer wp-coding-standards/wpcs');
      return false;
    }
  }
  
  try {
    // Get all PHP files
    const phpFiles = [];
    for (const pattern of config.phpFiles) {
      const files = glob.sync(pattern, { ignore: config.ignorePatterns });
      phpFiles.push(...files);
    }
    
    if (phpFiles.length === 0) {
      console.log('ℹ️  No PHP files found to lint');
      return true;
    }
    
    console.log(`📁 Found ${phpFiles.length} PHP files to lint`);
    
    // Run PHPCS
    const command = `./vendor/bin/phpcs --standard=WordPress --severity=${config.severity} --colors --report=summary ${phpFiles.join(' ')}`;
    
    try {
      execSync(command, { stdio: 'inherit' });
      console.log('✅ PHP linting completed successfully');
      return true;
    } catch (error) {
      console.log('⚠️  PHP linting found issues (see above)');
      return false;
    }
    
  } catch (error) {
    console.error('❌ Error during PHP linting:', error.message);
    return false;
  }
}

/**
 * Fix PHP code automatically
 */
async function fixPHP() {
  console.log('🔧 Running PHP code fixer...');
  
  if (!checkPHP()) {
    console.error('❌ PHP is not available');
    return false;
  }
  
  if (!checkPHPCS()) {
    console.error('❌ PHP Code Sniffer not available');
    return false;
  }
  
  try {
    const phpFiles = [];
    for (const pattern of config.phpFiles) {
      const files = glob.sync(pattern, { ignore: config.ignorePatterns });
      phpFiles.push(...files);
    }
    
    if (phpFiles.length === 0) {
      console.log('ℹ️  No PHP files found to fix');
      return true;
    }
    
    const command = `./vendor/bin/phpcbf --standard=WordPress --colors ${phpFiles.join(' ')}`;
    
    try {
      execSync(command, { stdio: 'inherit' });
      console.log('✅ PHP code fixing completed');
      return true;
    } catch (error) {
      console.log('⚠️  Some issues could not be automatically fixed');
      return false;
    }
    
  } catch (error) {
    console.error('❌ Error during PHP code fixing:', error.message);
    return false;
  }
}

// CLI interface
const command = process.argv[2];
switch (command) {
  case 'lint':
    lintPHP();
    break;
  case 'fix':
    fixPHP();
    break;
  default:
    console.log('Usage: node php-lint.config.js [lint|fix]');
    process.exit(1);
}
