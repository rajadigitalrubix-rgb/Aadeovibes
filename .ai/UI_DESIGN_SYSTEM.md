# UI Design System — Aadeo Vibes

## Brand Direction

**Aadeo Vibes** is a premium fashion brand.
The visual language must communicate: **sophistication, trust, modernity, and warmth**.

Not clinical. Not sterile. Not generic.

---

## Color Palette

### Primary Colors
| Name             | Value     | Usage                                          |
|------------------|-----------|------------------------------------------------|
| Charcoal Black   | `#1a1a2e` | Primary text, hero backgrounds, footer         |
| Deep Plum        | `#16213e` | Section backgrounds, dark surfaces             |
| Midnight Navy    | `#0f3460` | Accent headers, feature sections               |

### Accent / Brand Colors
| Name             | Value     | Usage                                          |
|------------------|-----------|------------------------------------------------|
| Warm Gold        | `#e94560` | CTA buttons, price highlights, active states   |
| Blush Rose       | `#f5a7a7` | Secondary accents, hover states                |
| Champagne        | `#f0d080` | Sale badges, premium highlights                |

### Neutral Colors
| Name             | Value     | Usage                                          |
|------------------|-----------|------------------------------------------------|
| Off White        | `#fafaf8` | Main background                                |
| Light Gray       | `#f4f4f4` | Cards, product cards background                |
| Medium Gray      | `#e0e0e0` | Borders, dividers                              |
| Muted Gray       | `#9e9e9e` | Secondary text, placeholders                   |
| Dark Gray        | `#424242` | Body text                                      |

### Semantic Colors
| Name             | Value     | Usage                                          |
|------------------|-----------|------------------------------------------------|
| Success Green    | `#2e7d32` | Success messages, in-stock indicators          |
| Warning Amber    | `#f57f17` | Low stock warnings                             |
| Error Red        | `#c62828` | Error messages, out of stock                   |
| Info Blue        | `#1565c0` | Informational notices                          |

---

## Typography

### Font Families
```css
--font-heading: 'Playfair Display', Georgia, serif;
--font-body: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
--font-mono: 'JetBrains Mono', 'Courier New', monospace;
```

**Playfair Display** — Used for product names, hero titles, brand headings.
**Inter** — Used for all body copy, UI text, buttons, navigation.

### Type Scale (Base: 16px)
```
--text-xs:   0.75rem    (12px) — Labels, badges, small meta
--text-sm:   0.875rem   (14px) — Secondary text, captions
--text-base: 1rem        (16px) — Body text
--text-md:   1.125rem   (18px) — Lead text, product descriptions
--text-lg:   1.25rem    (20px) — Sub-headings
--text-xl:   1.5rem     (24px) — Section headings
--text-2xl:  1.875rem   (30px) — Page titles, product names
--text-3xl:  2.25rem    (36px) — Hero sub-headings
--text-4xl:  3rem       (48px) — Hero headings
--text-5xl:  3.75rem    (60px) — Giant display text
```

---

## Spacing System

```css
--space-1:  0.25rem   (4px)
--space-2:  0.5rem    (8px)
--space-3:  0.75rem   (12px)
--space-4:  1rem      (16px)
--space-5:  1.25rem   (20px)
--space-6:  1.5rem    (24px)
--space-8:  2rem      (32px)
--space-10: 2.5rem    (40px)
--space-12: 3rem      (48px)
--space-16: 4rem      (64px)
--space-20: 5rem      (80px)
--space-24: 6rem      (96px)
--space-32: 8rem      (128px)
```

---

## Border Radius

```css
--radius-sm:   4px
--radius-md:   8px
--radius-lg:   12px
--radius-xl:   16px
--radius-2xl:  24px
--radius-full: 9999px   (pills, avatar circles)
```

---

## Shadows

```css
--shadow-sm:  0 1px 3px rgba(0,0,0,0.08);
--shadow-md:  0 4px 12px rgba(0,0,0,0.10);
--shadow-lg:  0 8px 24px rgba(0,0,0,0.12);
--shadow-xl:  0 20px 40px rgba(0,0,0,0.15);
--shadow-card: 0 2px 8px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04);
```

---

## Transitions

```css
--transition-fast:   150ms ease;
--transition-base:   250ms ease;
--transition-slow:   400ms ease;
--transition-smooth: 600ms cubic-bezier(0.23, 1, 0.32, 1);
```

---

## Breakpoints

```css
--bp-xs:  320px   (very small mobile)
--bp-sm:  480px   (mobile)
--bp-md:  768px   (tablet)
--bp-lg:  1024px  (laptop)
--bp-xl:  1280px  (desktop)
--bp-2xl: 1440px  (large desktop)
--bp-3xl: 1920px  (wide)
```

---

## Container Widths

```css
--container-sm:   640px
--container-md:   768px
--container-lg:  1024px
--container-xl:  1280px
--container-2xl: 1440px
```

Default container: max-width `1280px`, centered, 24px padding on each side.

---

## Grid System

- 12-column grid
- Gap: `--space-6` (24px) on desktop, `--space-4` (16px) on mobile
- Product grid: 4 cols (desktop) → 3 cols (laptop) → 2 cols (tablet) → 1 col (mobile)

---

## Z-Index Scale

```css
--z-below:    -1
--z-base:      0
--z-raised:   10
--z-dropdown: 100
--z-sticky:   200
--z-modal:    300
--z-overlay:  400
--z-toast:    500
```

---

## Component Specifications

### Buttons

| Variant   | Background    | Text       | Border         | Hover                  |
|-----------|---------------|------------|----------------|------------------------|
| Primary   | `--color-cta` | White      | None           | Darken 10%             |
| Secondary | Transparent   | `--color-cta` | 1.5px solid | `--color-cta` bg       |
| Ghost     | Transparent   | Dark       | 1px gray       | Light gray bg          |
| Danger    | `#c62828`     | White      | None           | Darken                 |
| Disabled  | Gray          | Light gray | None           | No change              |

Button heights:
- sm: 32px, padding: 8px 16px, font-size: 14px
- md: 44px, padding: 12px 24px, font-size: 16px
- lg: 52px, padding: 16px 32px, font-size: 18px

### Product Cards

```
┌──────────────────┐
│   [IMAGE AREA]   │
│  [Hover Image]   │
│  [Wishlist ♡]    │
│  [Quick View]    │
├──────────────────┤
│ [Color Swatches] │
│ Product Name     │
│ Brand            │
│ ★★★★☆  (47)     │
│ ₹1,299  ₹2,499  │
│   [ADD TO CART]  │
└──────────────────┘
```

### Navigation (Desktop)

```
[ANNOUNCEMENT BAR — scrolling text — promotional message]
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
[AADEO VIBES]    [MEN] [WOMEN] [KIDS] [COLLECTIONS]    [🔍] [♡] [👤] [🛒 3]
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
```

### Star Rating

- Full star: filled gold `#f0d080`
- Half star: half-filled
- Empty star: outline gray
- Display: x.x (count)

---

## Admin Design System

Admin uses a different, denser visual system optimized for productivity.

| Element      | Spec                                          |
|--------------|-----------------------------------------------|
| Sidebar      | 260px wide, dark navy `#1a1a2e`               |
| Topbar       | 60px, white, shadow-sm                        |
| Background   | `#f4f6fa` — light blue-gray                   |
| Cards        | White, radius-md, shadow-card                 |
| Tables       | Zebra striped, sticky headers                 |
| Typography   | Inter, smaller scale, higher density          |

---

## Micro-Interactions

| Interaction          | Effect                                          |
|----------------------|-------------------------------------------------|
| Button hover         | Scale 1.02, shadow increase                    |
| Product card hover   | Image zoom 1.05, shadow-lg                     |
| Wishlist toggle      | Heart fill animation (SVG morph)               |
| Add to cart          | Button pulse, cart icon bounce                 |
| Toast notification   | Slide in from top-right, auto-dismiss          |
| Modal open           | Fade + scale from 0.95                         |
| Dropdown             | Fade + translate Y from -8px                  |
| Loading skeleton     | Shimmer animation, left-to-right               |

All animations must respect `prefers-reduced-motion`.
