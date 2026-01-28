# LearnDash Customizations Package

This folder contains all LearnDash-related customizations extracted from the Virtual Routes site. These customizations can be implemented on a new LearnDash site by following the instructions below.

---

## Folder Structure

```
learndash-customizations/
├── README.md                 # This file
├── hooks/
│   └── learndash-hooks.php   # Core LearnDash filter hooks
├── translations/
│   └── learndash-translations.php  # Translation fixes for LearnDash Elementor
├── assets/
│   └── dequeue.php           # Removes unwanted LearnDash plugin styles
└── css/
    └── learndash-styles.css  # Custom CSS overrides for LearnDash
```

---

## Required Plugins

Before implementing these customizations, ensure the following plugins are installed:

- **LearnDash LMS** (core plugin)
- **LearnDash Elementor** (for Elementor integration)
- **Elementor Pro** (for form widgets and global styles)
- **LearnDash ProPanel** (optional - dequeue.php removes its styles)

---

## Installation Instructions

### Step 1: Copy Files to Your Child Theme

Copy the contents of each subfolder to your child theme's `includes/` directory:

```
your-theme-child/
└── includes/
    └── learndash/
        ├── learndash-hooks.php
        ├── learndash-translations.php
        └── dequeue.php
```

### Step 2: Add Required Code to functions.php

Add the following lines to your child theme's `functions.php` file:

```php
<?php
/**
 * LearnDash Customizations
 * 
 * These files contain custom hooks, translation fixes, and style overrides
 * for LearnDash LMS integration.
 */

// Core LearnDash hooks (expand courses, disable reviews, custom login URL)
require_once get_stylesheet_directory() . '/includes/learndash/learndash-hooks.php';

// Translation fixes for LearnDash Elementor (prevents fatal errors with WPML)
require_once get_stylesheet_directory() . '/includes/learndash/learndash-translations.php';

// Dequeue unwanted LearnDash plugin styles
require_once get_stylesheet_directory() . '/includes/learndash/dequeue.php';
```

### Step 3: Add CSS to Your Stylesheet

Option A: Copy the contents of `css/learndash-styles.css` into your child theme's `style.css`

Option B: Create a separate CSS file and enqueue it:

```php
// Add to functions.php
function enqueue_learndash_custom_styles() {
    wp_enqueue_style(
        'learndash-custom-styles',
        get_stylesheet_directory_uri() . '/includes/learndash/learndash-styles.css',
        array(),
        '1.0.0'
    );
}
add_action('wp_enqueue_scripts', 'enqueue_learndash_custom_styles');
```

---

## File Descriptions

### 1. hooks/learndash-hooks.php

**Purpose:** Core LearnDash behavior modifications

**Hooks included:**
| Hook | Effect |
|------|--------|
| `learndash_course_steps_expand_all` | Expands all course steps by default (no need to click to expand) |
| `learndash_show_course_review_popup` | Disables the course review popup that appears after completion |
| `learndash_course_review_enabled` | Disables the ratings and reviews feature globally |
| `learndash_login_url` | Redirects LearnDash login links to a custom `/login` page |

**Configuration:** If your login page has a different URL, update line 18:
```php
return home_url( '/login' );  // Change '/login' to your login page slug
```

---

### 2. translations/learndash-translations.php

**Purpose:** Prevents fatal errors when using WPML or other translation plugins with LearnDash Elementor

**Problem it solves:** When translations introduce extra or missing `%s` placeholders in LearnDash Elementor strings, PHP throws a fatal error. This fix validates placeholder counts and falls back to the original English string if there's a mismatch.

**When to use:** Required if you're using:
- WPML
- Polylang
- Any translation plugin
- LearnDash Elementor widgets

**Note:** This file ONLY contains the LearnDash-specific translation fixes, not the Portal PDF translations from the original site.

---

### 3. assets/dequeue.php

**Purpose:** Removes specific third-party stylesheets that may conflict with your design

**Stylesheets removed:**
- `learndash-propanel/includes/reports-base/assets/css/style.css` - ProPanel report styles
- `instructor-role/blocks/build/quiz-builder/style-index.css` - Instructor Role quiz builder styles

**Configuration:** Add or remove stylesheets from the `$stylesheets_to_remove` array:
```php
$stylesheets_to_remove = [
    'plugins/learndash-propanel/includes/reports-base/assets/css/style.css',
    // Add more stylesheet paths here
];
```

---

### 4. css/learndash-styles.css

**Purpose:** Custom CSS overrides for LearnDash styling

**Sections included:**
- Profile email field styling
- Course status label/segment styling
- Course card ribbon colors
- Progress bar styling
- Item list and table styling
- Button overrides (Join, Quiz, Mark Complete)
- Quiz element styling
- Course dashboard expansions

**Important - Elementor Color Variables:**

This CSS uses Elementor global color variables. You must either:

1. **Create a matching color variable** in Elementor:
   - Go to Elementor > Site Settings > Global Colors
   - The variable `--e-global-color-1526951` is used throughout
   - Create a new global color or use an existing one
   - Find/replace the variable name in the CSS file

2. **Replace with your brand color:**
   ```css
   /* Find all instances of: */
   var(--e-global-color-1526951)
   
   /* Replace with your color, e.g.: */
   #0E093A
   ```

**Typography Variables Used:**
- `--e-global-typography-accent-font-size`
- `--e-global-typography-accent-line-height`
- `--e-global-typography-accent-font-family`
- `--e-global-typography-accent-font-weight`

These are standard Elementor typography variables and should work automatically if you have an "Accent" typography style defined in Elementor's global settings.

---

## Quick Start Checklist

- [ ] Copy all PHP files to `includes/learndash/` in your child theme
- [ ] Add require statements to `functions.php`
- [ ] Add CSS to `style.css` or enqueue as separate file
- [ ] Update login URL in `learndash-hooks.php` if needed
- [ ] Replace Elementor color variable or create matching global color
- [ ] Test on a staging site before deploying to production

---

## Troubleshooting

### CSS not applying
- Check browser dev tools for specificity conflicts
- Ensure the CSS file is being loaded (check Network tab)
- LearnDash uses many `!important` rules; you may need them too

### Translation fixes not working
- Ensure the file is loaded AFTER LearnDash Elementor
- Check that the filter priority (9999) is high enough
- Verify WPML/translation plugin is active

### Login redirect not working
- Ensure you have a page with the slug `/login`
- Check for other plugins that may override the login URL
- Clear any caching plugins

---

## Support

These customizations were extracted from an existing production site. For questions about implementation, consult with your development team or LearnDash documentation.

**LearnDash Documentation:** https://www.learndash.com/support/docs/
**Elementor Integration:** https://www.learndash.com/add-on/elementor/
