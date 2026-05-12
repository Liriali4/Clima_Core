# Weather Forecast System - Design System Guide

## 🎨 Corporate Color Palette

### Primary Colors
```css
--primary-500: #2563EB  /* Main brand color */
--primary-600: #1D4ED8  /* Hover states */
--primary-700: #1E40AF  /* Active states */
```

### Background Colors
```css
--bg-primary: #0F1419    /* Main background */
--bg-secondary: #16181D  /* Secondary background */
--bg-tertiary: #1C1F26   /* Tertiary background */
--bg-hover: #2A2D35      /* Hover background */
```

### Surface Colors
```css
--surface-primary: #16181D    /* Card backgrounds */
--surface-secondary: #1C1F26  /* Input backgrounds */
--surface-tertiary: #22252D   /* Elevated surfaces */
```

### Text Colors
```css
--text-primary: #F5F5F5    /* Main text */
--text-secondary: #A3A3A3  /* Secondary text */
--text-tertiary: #737373   /* Tertiary text */
```

### Border Colors
```css
--border-primary: rgba(255, 255, 255, 0.05)   /* Subtle borders */
--border-secondary: rgba(255, 255, 255, 0.08) /* Medium borders */
--border-tertiary: rgba(255, 255, 255, 0.12)  /* Strong borders */
```

### Status Colors
```css
--success: #10B981  /* Success green */
--warning: #F59E0B  /* Warning orange */
--error: #EF4444    /* Error red */
--info: #3B82F6     /* Info blue */
```

---

## 📏 Spacing System (8px Grid)

```css
--space-1: 4px    /* 0.25rem */
--space-2: 8px    /* 0.5rem */
--space-3: 12px   /* 0.75rem */
--space-4: 16px   /* 1rem */
--space-5: 20px   /* 1.25rem */
--space-6: 24px   /* 1.5rem */
--space-8: 32px   /* 2rem */
--space-10: 40px  /* 2.5rem */
--space-12: 48px  /* 3rem */
--space-16: 64px  /* 4rem */
--space-20: 80px  /* 5rem */
--space-24: 96px  /* 6rem */
```

**Usage Example:**
```css
.card {
  padding: var(--space-6);        /* 24px */
  margin-bottom: var(--space-8);  /* 32px */
  gap: var(--space-4);            /* 16px */
}
```

---

## 🔤 Typography Scale

### Font Sizes
```css
--text-xs: 0.75rem    /* 12px */
--text-sm: 0.875rem   /* 14px */
--text-base: 1rem     /* 16px */
--text-lg: 1.125rem   /* 18px */
--text-xl: 1.25rem    /* 20px */
--text-2xl: 1.5rem    /* 24px */
--text-3xl: 1.875rem  /* 30px */
--text-4xl: 2.25rem   /* 36px */
--text-5xl: 3rem      /* 48px */
```

### Font Weights
```css
--font-light: 300
--font-normal: 400
--font-medium: 500
--font-semibold: 600
--font-bold: 700
--font-extrabold: 800
```

### Usage Example
```css
.page-title {
  font-size: var(--text-4xl);
  font-weight: var(--font-bold);
  color: var(--text-primary);
}

.page-subtitle {
  font-size: var(--text-base);
  font-weight: var(--font-normal);
  color: var(--text-secondary);
}
```

---

## 🎭 Shadows

```css
--shadow-xs: 0 1px 2px 0 rgba(0, 0, 0, 0.3)
--shadow-sm: 0 1px 3px 0 rgba(0, 0, 0, 0.4)
--shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.4)
--shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.4)
--shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.5)
--shadow-2xl: 0 25px 50px -12px rgba(0, 0, 0, 0.6)
```

**Usage:**
- `--shadow-sm`: Default cards
- `--shadow-md`: Hover states
- `--shadow-lg`: Elevated elements
- `--shadow-xl`: Modals, dropdowns

---

## 🔘 Border Radius

```css
--radius-sm: 0.25rem   /* 4px */
--radius-md: 0.375rem  /* 6px */
--radius-lg: 0.5rem    /* 8px */
--radius-xl: 0.75rem   /* 12px */
--radius-2xl: 1rem     /* 16px */
--radius-full: 9999px  /* Circular */
```

**Usage:**
- `--radius-md`: Buttons, inputs
- `--radius-lg`: Small cards
- `--radius-xl`: Large cards
- `--radius-2xl`: Hero sections
- `--radius-full`: Avatars, badges

---

## 🎬 Transitions

```css
--transition-fast: 150ms cubic-bezier(0.4, 0, 0.2, 1)
--transition-base: 200ms cubic-bezier(0.4, 0, 0.2, 1)
--transition-slow: 300ms cubic-bezier(0.4, 0, 0.2, 1)
```

**Usage:**
```css
.button {
  transition: all var(--transition-fast);
}

.card {
  transition: all var(--transition-base);
}

.sidebar {
  transition: width var(--transition-slow);
}
```

---

## 🧩 Component Examples

### Button
```css
.btn-primary {
  padding: var(--space-3) var(--space-6);
  background: var(--primary-600);
  color: white;
  border: none;
  border-radius: var(--radius-md);
  font-size: var(--text-base);
  font-weight: var(--font-semibold);
  cursor: pointer;
  transition: all var(--transition-fast);
  box-shadow: var(--shadow-sm);
}

.btn-primary:hover {
  background: var(--primary-700);
  transform: translateY(-1px);
  box-shadow: var(--shadow-md);
}
```

### Card
```css
.card {
  background: var(--surface-primary);
  border: 1px solid var(--border-primary);
  border-radius: var(--radius-xl);
  padding: var(--space-6);
  box-shadow: var(--shadow-sm);
  transition: all var(--transition-fast);
}

.card:hover {
  border-color: var(--border-secondary);
  box-shadow: var(--shadow-md);
}
```

### Input
```css
.input {
  width: 100%;
  padding: var(--space-3) var(--space-4);
  background: var(--surface-secondary);
  border: 1px solid var(--border-primary);
  border-radius: var(--radius-md);
  font-size: var(--text-base);
  color: var(--text-primary);
  transition: all var(--transition-fast);
}

.input:focus {
  outline: none;
  border-color: var(--primary-500);
  background: var(--surface-primary);
  box-shadow: 0 0 0 3px var(--border-focus);
}
```

---

## 📐 Layout Patterns

### Page Header
```css
.page-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: var(--space-8);
  padding-bottom: var(--space-6);
  border-bottom: 1px solid var(--border-primary);
}

.page-title {
  font-size: var(--text-4xl);
  font-weight: var(--font-bold);
  color: var(--text-primary);
  margin-bottom: var(--space-2);
}

.page-subtitle {
  font-size: var(--text-base);
  color: var(--text-secondary);
}
```

### Grid Layout
```css
.dashboard-grid {
  display: grid;
  grid-template-columns: repeat(12, 1fr);
  gap: var(--space-6);
}

.main-card {
  grid-column: span 8;
}

.sidebar-card {
  grid-column: span 4;
}
```

### Responsive Grid
```css
.features-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: var(--space-6);
}
```

---

## 🎯 Best Practices

### 1. Always Use CSS Variables
❌ **Don't:**
```css
.button {
  background: #2563EB;
  padding: 12px 24px;
}
```

✅ **Do:**
```css
.button {
  background: var(--primary-600);
  padding: var(--space-3) var(--space-6);
}
```

### 2. Consistent Spacing
❌ **Don't:**
```css
.card {
  padding: 15px;
  margin-bottom: 25px;
}
```

✅ **Do:**
```css
.card {
  padding: var(--space-4);
  margin-bottom: var(--space-6);
}
```

### 3. Proper Transitions
❌ **Don't:**
```css
.button {
  transition: background 0.3s;
}
```

✅ **Do:**
```css
.button {
  transition: all var(--transition-fast);
}
```

### 4. Semantic Color Usage
❌ **Don't:**
```css
.error {
  color: #EF4444;
}
```

✅ **Do:**
```css
.error {
  color: var(--error);
}
```

---

## 📱 Responsive Breakpoints

```css
/* Mobile First Approach */

/* Mobile: Default styles */
.container {
  padding: var(--space-4);
}

/* Tablet: 768px and up */
@media (max-width: 768px) {
  .sidebar {
    transform: translateX(-100%);
  }
}

/* Desktop: 1024px and up */
@media (max-width: 1024px) {
  .grid {
    grid-template-columns: 1fr;
  }
}
```

---

## 🎨 Color Usage Guidelines

### Primary Color
- Main CTAs (Call to Action buttons)
- Active navigation items
- Links
- Focus states

### Success Color
- Success messages
- Confirmation buttons
- Positive indicators

### Warning Color
- Warning messages
- Caution indicators
- Pending states

### Error Color
- Error messages
- Delete buttons
- Validation errors

### Neutral Colors
- Text hierarchy
- Borders
- Backgrounds
- Disabled states

---

## ✨ Animation Guidelines

### Hover Effects
```css
.interactive-element {
  transition: all var(--transition-fast);
}

.interactive-element:hover {
  transform: translateY(-2px);
  box-shadow: var(--shadow-md);
}
```

### Fade In
```css
@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(8px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.fade-in {
  animation: fadeIn var(--transition-base) ease-out;
}
```

### Slide In
```css
@keyframes slideIn {
  from {
    opacity: 0;
    transform: translateX(-16px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

.slide-in {
  animation: slideIn var(--transition-base) ease-out;
}
```

---

## 🚀 Quick Start

1. **Import the design system:**
```css
@import './styles/corporate-design-system.css';
```

2. **Use CSS variables:**
```css
.my-component {
  background: var(--surface-primary);
  padding: var(--space-6);
  border-radius: var(--radius-xl);
  color: var(--text-primary);
}
```

3. **Follow the spacing system:**
```css
.container {
  padding: var(--space-8);
  gap: var(--space-6);
  margin-bottom: var(--space-12);
}
```

4. **Use semantic colors:**
```css
.success-message {
  background: var(--success-bg);
  color: var(--success);
  border: 1px solid var(--success);
}
```

---

## 📚 Resources

- **Font:** Inter from Google Fonts
- **Icons:** SVG inline icons (no icon library needed)
- **Inspiration:** Linear, Vercel, Notion, Stripe, GitHub

---

## ✅ Checklist for New Components

- [ ] Use CSS variables for all colors
- [ ] Follow 8px spacing grid
- [ ] Use typography scale
- [ ] Add hover states
- [ ] Add focus states
- [ ] Include transitions
- [ ] Make it responsive
- [ ] Test on mobile
- [ ] Check accessibility
- [ ] Verify contrast ratios

---

**Last Updated:** May 10, 2026
**Version:** 1.0.0
**Status:** Production Ready ✅
