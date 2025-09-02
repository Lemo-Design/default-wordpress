/**
 * Utility functions for the theme
 */

// Type definitions
export interface NotificationOptions {
  message: string;
  type?: 'success' | 'error' | 'warning' | 'info';
  duration?: number;
}

export interface ViewportRect {
  top: number;
  left: number;
  bottom: number;
  right: number;
  width: number;
  height: number;
}

// Format date utility
export function formatDate(date: Date | string): string {
  const dateObj = typeof date === 'string' ? new Date(date) : date;

  if (isNaN(dateObj.getTime())) {
    throw new Error('Invalid date provided to formatDate');
  }

  return new Intl.DateTimeFormat('en-US', {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  }).format(dateObj);
}

// Check if element is in viewport
export function isInViewport(element: Element): boolean {
  if (!element) {
    return false;
  }

  const rect: ViewportRect = element.getBoundingClientRect();
  const windowHeight =
    window.innerHeight || document.documentElement.clientHeight;
  const windowWidth = window.innerWidth || document.documentElement.clientWidth;

  return (
    rect.top >= 0 &&
    rect.left >= 0 &&
    rect.bottom <= windowHeight &&
    rect.right <= windowWidth
  );
}

// Debounce function with proper typing
export function debounce<T extends (..._args: unknown[]) => unknown>(
  func: T,
  wait: number
): (..._args: Parameters<T>) => void {
  let timeout: ReturnType<typeof setTimeout> | null = null;

  return function executedFunction(..._args: Parameters<T>): void {
    const later = (): void => {
      timeout = null;
      func(..._args);
    };

    if (timeout) {
      clearTimeout(timeout);
    }
    timeout = setTimeout(later, wait);
  };
}

// Show notification utility with proper typing
export function showNotification(
  message: string,
  type: NotificationOptions['type'] = 'info',
  duration: number = 3000
): void {
  if (!message || typeof message !== 'string') {
    console.error('showNotification: Invalid message provided');
    return;
  }

  const notification = document.createElement('div');
  const baseClasses =
    'fixed text-xs bottom-4 left-4 z-50 p-4 rounded-md shadow-lg transition-all duration-300 transform -translate-x-full';

  notification.className = baseClasses;

  // Set notification styles based on type
  switch (type) {
    case 'success':
      notification.classList.add('bg-green-500', 'text-white');
      break;
    case 'error':
      notification.classList.add('bg-red-500', 'text-white');
      break;
    case 'warning':
      notification.classList.add('bg-yellow-500', 'text-black');
      break;
    case 'info':
    default:
      notification.classList.add('bg-blue-500', 'text-white');
      break;
  }

  notification.textContent = message;
  document.body.appendChild(notification);

  // Animate in
  setTimeout(() => {
    notification.classList.remove('-translate-x-full');
  }, 100);

  // Remove after specified duration
  setTimeout(() => {
    notification.classList.add('-translate-x-full');
    setTimeout(() => {
      if (document.body.contains(notification)) {
        document.body.removeChild(notification);
      }
    }, 300);
  }, duration);
}

// Loading indicator component
export function createLoadingIndicator(): HTMLElement {
  const loadingIndicator = document.createElement('div');
  loadingIndicator.className = 'fixed bottom-4 left-4 z-50';
  loadingIndicator.innerHTML = `
    <div class="text-xs absolute top-[-10px] right-[-10px] aspect-square bg-green-600 text-white rounded-full p-1 flex items-center gap-1">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-3 animate-spin">
        <path fill-rule="evenodd" d="M13.836 2.477a.75.75 0 0 1 .75.75v3.182a.75.75 0 0 1-.75.75h-3.182a.75.75 0 0 1 0-1.5h1.37l-.84-.841a4.5 4.5 0 0 0-7.08.932.75.75 0 0 1-1.3-.75 6 6 0 0 1 9.44-1.242l.842.84V3.227a.75.75 0 0 1 .75-.75Zm-.911 7.5A.75.75 0 0 1 13.199 11a6 6 0 0 1-9.44 1.241l-.84-.84v1.371a.75.75 0 0 1-1.5 0V9.591a.75.75 0 0 1 .75-.75H5.35a.75.75 0 0 1 0 1.5H3.98l.841.841a4.5 4.5 0 0 0 7.08-.932.75.75 0 0 1 1.025-.273Z" clip-rule="evenodd" />
      </svg>
    </div>
  `;

  return loadingIndicator;
}

// Show loading indicator
export function showLoadingIndicator(): void {
  console.log('🎯 Creating loading indicator...');

  // Remove any existing loading indicator
  const existing = document.querySelector('.loading-indicator');
  if (existing) {
    console.log('🗑️ Removing existing loading indicator');
    existing.remove();
  }

  const loadingIndicator = createLoadingIndicator();
  loadingIndicator.classList.add('loading-indicator');
  document.body.appendChild(loadingIndicator);

  console.log('✅ Loading indicator added to DOM');
  console.log('📍 Loading indicator element:', loadingIndicator);
}

// Hide loading indicator
export function hideLoadingIndicator(): void {
  const loadingIndicator = document.querySelector('.loading-indicator');
  if (loadingIndicator) {
    loadingIndicator.remove();
  }
}

// Check if Vite dev server is running
export function isViteDevServer(): boolean {
  // Check for Vite dev server indicators
  return window.location.hostname === 'localhost' && window.location.port === '3000';
}

// Detect if page is currently reloading
export function detectPageReload(): void {
  let isReloading = false;

  // Show loading indicator when page starts reloading
  const showLoadingOnReload = () => {
    if (!isReloading) {
      isReloading = true;
      console.log('🔄 Page reload detected - showing loading indicator');
      showLoadingIndicator();
    }
  };

  // Hide loading indicator when page finishes reloading
  const hideLoadingOnReloadComplete = () => {
    if (isReloading) {
      isReloading = false;
      console.log('✅ Page reload complete - hiding loading indicator');
      hideLoadingIndicator();
    }
  };

  // Listen for various reload indicators
  window.addEventListener('beforeunload', showLoadingOnReload);
  document.addEventListener('visibilitychange', () => {
    if (document.visibilityState === 'hidden') {
      showLoadingOnReload();
    }
  });

  // Listen for page load completion
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', hideLoadingOnReloadComplete);
  } else {
    hideLoadingOnReloadComplete();
  }

  window.addEventListener('load', hideLoadingOnReloadComplete);
}

// Show loading indicator for Vite HMR updates
export function handleViteHMR(): void {
  console.log('🔄 Setting up Vite HMR detection...');

  // Listen for page visibility changes
  document.addEventListener('visibilitychange', () => {
    if (document.visibilityState === 'hidden') {
      console.log('👁️ Page becoming hidden - showing loading indicator');
      showLoadingIndicator();
    }
  });

  // Listen for beforeunload events
  window.addEventListener('beforeunload', () => {
    console.log('🚪 Page unloading - showing loading indicator');
    showLoadingIndicator();
  });

  // Listen for window focus events (when page comes back from reload)
  window.addEventListener('focus', () => {
    console.log(
      '🎯 Window focused - checking if we should hide loading indicator'
    );
    // Small delay to ensure page is fully loaded
    setTimeout(() => {
      if (document.readyState === 'complete') {
        console.log('✅ Page fully loaded - hiding loading indicator');
        hideLoadingIndicator();
      }
    }, 500);
  });

  console.log('✅ Vite HMR detection setup complete');
}

// WordPress-specific utilities
export function getThemeUrl(path: string = ''): string {
  // This would be available in WordPress context
  // For now, we'll use a placeholder
  return `/wp-content/themes/starter-theme${path}`;
}

export function getPostMeta(_postId: number, _key: string): unknown {
  // This would use WordPress get_post_meta function
  // For now, we'll return a placeholder
  return null;
}

// DOM utilities with proper typing
export function createElement<K extends keyof HTMLElementTagNameMap>(
  tagName: K,
  attributes: Record<string, string> = {},
  children: (string | Node)[] = []
): HTMLElementTagNameMap[K] {
  const element = document.createElement(tagName);

  // Set attributes
  Object.entries(attributes).forEach(([key, value]) => {
    element.setAttribute(key, value);
  });

  // Add children
  children.forEach(child => {
    if (typeof child === 'string') {
      element.appendChild(document.createTextNode(child));
    } else {
      element.appendChild(child);
    }
  });

  return element;
}

// Event utilities
export function addEventListeners(
  element: Element,
  events: Record<string, EventListener>
): void {
  Object.entries(events).forEach(([event, listener]) => {
    element.addEventListener(event, listener);
  });
}

// Validation utilities
export function isValidEmail(email: string): boolean {
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return emailRegex.test(email);
}

export function isValidUrl(url: string): boolean {
  try {
    new URL(url);
    return true;
  } catch {
    return false;
  }
}

// Array utilities
export function chunk<T>(array: T[], size: number): T[][] {
  const chunks: T[][] = [];
  for (let i = 0; i < array.length; i += size) {
    chunks.push(array.slice(i, i + size));
  }
  return chunks;
}

export function unique<T>(array: T[]): T[] {
  return [...new Set(array)];
}

// String utilities
export function truncate(
  str: string,
  length: number,
  suffix: string = '...'
): string {
  if (str.length <= length) {
    return str;
  }
  return str.substring(0, length - suffix.length) + suffix;
}

export function slugify(str: string): string {
  return str
    .toLowerCase()
    .trim()
    .replace(/[^\w\s-]/g, '')
    .replace(/[\s_-]+/g, '-')
    .replace(/^-+|-+$/g, '');
}
