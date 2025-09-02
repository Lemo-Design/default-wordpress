module.exports = {
  env: {
    browser: true,
    es2021: true,
    node: true,
  },
  extends: [
    'eslint:recommended',
    'prettier',
  ],
  parser: '@typescript-eslint/parser',
  parserOptions: {
    ecmaVersion: 'latest',
    sourceType: 'module',
    project: './tsconfig.json',
  },
  plugins: ['prettier', '@wordpress', '@typescript-eslint'],
  rules: {
    'prettier/prettier': 'error',
    'no-console': 'off',
    'no-debugger': 'warn',
    'no-unused-vars': ['warn', { 
      argsIgnorePattern: '^_',
      varsIgnorePattern: '^_' 
    }],
    'prefer-const': 'error',
    'no-var': 'error',
    'object-shorthand': 'error',
    'prefer-template': 'error',
    'template-curly-spacing': 'error',
    'arrow-spacing': 'error',
    'no-duplicate-imports': 'error',
    'sort-imports': [
      'error',
      {
        ignoreCase: false,
        ignoreDeclarationSort: true,
        ignoreMemberSort: false,
        memberSyntaxSortOrder: ['none', 'all', 'multiple', 'single'],
        allowSeparatedGroups: true,
      },
    ],
    // TypeScript rules
    '@typescript-eslint/no-unused-vars': ['warn', { 
      argsIgnorePattern: '^_',
      varsIgnorePattern: '^_' 
    }],
    '@typescript-eslint/no-explicit-any': 'warn',
    '@typescript-eslint/explicit-function-return-type': 'off',
    '@typescript-eslint/explicit-module-boundary-types': 'off',
    '@typescript-eslint/no-non-null-assertion': 'warn',
    '@typescript-eslint/prefer-const': 'off',
    '@typescript-eslint/no-var-requires': 'error',
    
    // WordPress specific rules
    '@wordpress/no-unused-vars-before-return': 'error',
    '@wordpress/no-unsafe-wp-apis': 'warn',
    '@wordpress/no-global-active-element': 'error',
    '@wordpress/no-global-get-selection': 'error',
  },
  overrides: [
    {
      files: ['src/js/**/*.ts'],
      env: {
        browser: true,
        es2021: true,
      },
      parser: '@typescript-eslint/parser',
      parserOptions: {
        project: './tsconfig.json',
      },
    },
    {
      files: ['src/js/**/*.js'],
      env: {
        browser: true,
        es2021: true,
      },
      parser: '@typescript-eslint/parser',
      parserOptions: {
        project: null, // Disable project for .js files
      },
    },
    {
      files: ['*.config.js', 'esbuild.config.js', 'image-optimizer.config.js'],
      env: {
        node: true,
        es2021: true,
      },
      rules: {
        'no-console': 'off',
        '@wordpress/no-unsafe-wp-apis': 'off',
        '@typescript-eslint/no-var-requires': 'off',
      },
    },
  ],
  ignorePatterns: [
    'node_modules/',
    'wp-content/themes/starter-theme/resources/',
    'dist/',
    'build/',
  ],
};
