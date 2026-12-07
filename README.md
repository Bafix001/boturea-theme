# Astra Child Theme - Boturea E-Commerce

Modern, responsive homepage for Boturea e-commerce store using Astra theme.

## 📁 Structure

```
astra-child/
├── functions.php              # Theme setup & script enqueuing
├── style.css                  # Theme info & imports
├── front-page.php             # Main homepage template
├── assets/
│   ├── css/
│   │   ├── variables.css      # Design tokens, colors, typography
│   │   ├── hero.css           # Hero section styles
│   │   ├── showcase.css       # Product showcase slider
│   │   ├── bestsellers.css    # Product grid & cards
│   │   ├── feature.css        # Feature/benefits section
│   │   └── reassurance.css    # Trust signals section
│   └── js/
│       └── interactions.js    # Reveal animations & slider interactions
└── README.md                  # This file
```

## 🎨 Design System

### Colors
- **Primary Green**: `#2D4A35` (--g)
- **Dark Green**: `#1e3326` (--g-dark)
- **Light Green**: `#edf3ef` (--g-light)
- **Gold**: `#E8A020` (--gold)
- **Gold Dark**: `#CC8C1A` (--gold-dark)
- **Gray**: `#f5f5f7` (--gray)
- **Black**: `#1d1d1f` (--black)
- **Muted**: `#6e6e73` (--muted)
- **White**: `#ffffff` (--white)

### Typography
- **Display Font**: Playfair Display (serif)
- **Body Font**: Inter (sans-serif)
- **Font Weights**: 400, 500, 600, 700, 900

### Spacing Scale
- xs: 4px
- sm: 8px
- md: 16px
- lg: 24px
- xl: 32px
- 2xl: 48px
- 3xl: 64px
- 4xl: 96px
- 5xl: 120px

## 📱 Breakpoints

- Desktop: 1100px+
- Tablet: 960px - 1100px
- Mobile: 640px - 960px
- Small Mobile: 480px - 640px
- Extra Small: < 480px

## 🚀 Features

### ✅ Sections
1. **Hero** - Full-bleed hero with product cards and CTAs
2. **Showcase** - Full-screen product category slider
3. **Bestsellers** - Responsive product grid (4-2-1 columns)
4. **Feature** - Two-column feature section with image & badge
5. **Reassurance** - Trust signals (delivery, payment, returns)

### ✅ Responsive
- Full mobile-first approach
- `clamp()` for fluid typography
- CSS Grid & Flexbox layouts
- Touch-friendly interactions
- Optimized for all screen sizes

### ✅ Performance
- Modular CSS organization
- Minimal JavaScript (vanilla)
- Lazy loading for images
- No external dependencies
- Smooth animations with `transform` & `opacity`

### ✅ Accessibility
- Semantic HTML
- ARIA labels
- Keyboard navigation
- Color contrast compliance
- Focus states on interactive elements

## 🎯 Key Components

### Animations
- **Reveal**: Elements fade in on scroll using IntersectionObserver
- **Scroll Hint**: Hero scroll indicator animation
- **Hover Effects**: Cards lift on hover with shadow depth

### Interactive Elements
- **Showcase Slider**: Full-screen carousel with thumbnail navigation
- **Product Cards**: Hover zoom effect with smooth transitions
- **Buttons**: Golden and ghost variants with hover states

## 🛠️ Customization

### Colors
Edit variables in `assets/css/variables.css`:
```css
:root {
  --g: #2D4A35;
  --gold: #E8A020;
  /* ... */
}
```

### Spacing & Typography
Adjust sizing scales in `assets/css/variables.css`:
```css
--space-lg: 24px;
--font-display: 'Playfair Display', serif;
```

### Breakpoints
Modify `@media` queries in individual CSS files:
```css
@media (max-width: 960px) {
  /* Tablet styles */
}
```

## 📋 Browser Support

- Modern browsers (Chrome, Firefox, Safari, Edge)
- CSS Grid & Flexbox support required
- CSS Custom Properties (Variables) required
- `clamp()` function support required

## 🔍 Maintenance Notes

- All styles are organized by section/component
- Variables centralized in `variables.css`
- Responsive breakpoints consistent across files
- No CSS framework dependencies (pure CSS)
- Comments for clarity on complex layouts

## ⚡ Performance Tips

1. **Images**: Ensure images are optimized and properly sized
2. **Lazy Loading**: Keep `loading="lazy"` on product images
3. **Cache**: Enable browser caching in hosting settings
4. **CDN**: Consider CDN for images and static assets

## 📞 Support

For updates or modifications, refer to the modular structure and update only the necessary CSS file.
