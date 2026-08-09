# 11 — Design System & Color Schema

> Dark theme (Admin) + light-only theme (Frontend). Both layouts share one visual
> language but the public site is intentionally **light-only** for a professional,
> modern, mobile-first admissions experience. Full redesign spec: `15-public-site-redesign.md`.

---

## 11.1 Layout Variants

| Token | Admin (`/app/*`) | Frontend (`/`) |
|-------|-----------------|----------------|
| Page bg | `bg-gray-100` / `dark:bg-gray-900` | `bg-white` / `bg-slate-50` (section bands alternate) |
| Card bg | `bg-white dark:bg-gray-800` | `bg-white` |
| Input bg | `bg-white dark:bg-gray-900` | `bg-white` |
| Header bg | `bg-white/95 dark:bg-gray-800/95` (blur) | `bg-white/95 backdrop-blur` |
| Sidebar/Footer bg | `bg-gray-900` (always dark) | Footer: `bg-slate-950` (always dark) |
| Border | `border-gray-200 dark:border-gray-700` | `border-slate-200` |
| Primary text | `text-gray-900 dark:text-gray-100` | `text-slate-900` |
| Secondary text | `text-gray-600 dark:text-gray-300` | `text-slate-600` |
| Muted text | `text-gray-500 dark:text-gray-400` | `text-slate-500` |

The public site ships **no `dark:` variants**. The global `dark` class (managed by
`useTheme.js`) still drives the admin panel; public pages simply ignore it.

## 11.2 Brand — Indigo (both layouts)

| Token | Classes |
|-------|---------|
| Primary action | `bg-indigo-600 hover:bg-indigo-500 active:bg-indigo-700` |
| Primary soft | `bg-indigo-50 text-indigo-700` (chips, file buttons) |
| Active nav / links | `text-indigo-600` + underline indicator |
| Focus ring | `focus:border-indigo-500/60 focus:ring-2 focus:ring-indigo-500/20` |
| Logo mark | `bg-indigo-600` white text |
| Gradient text (hero accent) | `bg-gradient-to-r from-indigo-600 to-violet-600 bg-clip-text text-transparent` |

## 11.3 Typography (Frontend)

| Role | Font / Weight |
|------|---------------|
| Display / headings | `Plus Jakarta Sans` — `font-display`, weights 600–800 |
| Body / UI | `Inter` — `font-sans`, weights 400–600 |

| Size | Tailwind | Usage |
|------|----------|-------|
| 11px | `text-[11px]` | Eyebrow labels (uppercase, `tracking-[0.2em]`) |
| 14px | `text-sm` | Body, buttons, form labels |
| 16px | `text-base` | Default body |
| 18px | `text-lg` | Card titles, form section titles |
| 24px | `text-2xl` | Section headings (mobile) |
| 30px | `text-3xl` | Section headings (desktop), hero mobile |
| 36px | `text-4xl` | Page heroes, hero display (tablet) |
| 48px | `text-5xl` | Hero display (desktop) |
| 60px | `text-6xl` | Hero display (large desktop) |

Headings: `font-display font-bold tracking-tight`. Body: `text-slate-600 leading-relaxed`.

## 11.4 Spacing & Layout (Frontend)

| Element | Spacing |
|---------|---------|
| Page hero (inner pages) | `pt-20 pb-16 sm:pt-28 sm:pb-20` |
| Home hero | `min-h-[560px] sm:min-h-[640px]` content-aware |
| Section vertical padding | `py-16 sm:py-20` |
| Section grid gap | `gap-6 sm:gap-8` |
| Content container | `mx-auto max-w-7xl px-4 sm:px-6 lg:px-8` |
| Section heading → grid | `mt-10 sm:mt-12` |
| Card padding | `p-6` |
| Form section card | `rounded-2xl border border-slate-200 bg-white p-6 sm:p-8` |
| Form field spacing | `gap-4 sm:gap-5` (grid), section cards `space-y-8` |

Alternating section backgrounds: `bg-white` / `bg-slate-50` for depth without shadows.

## 11.5 Radius & Shadow

| Element | Radius | Shadow |
|---------|--------|--------|
| Cards (trade/course/event) | `rounded-2xl` | `shadow-sm hover:shadow-lg` |
| Inner page hero | `rounded-2xl` panels | `shadow-xl` |
| Buttons, inputs | `rounded-lg` | `shadow-sm` |
| Badges, chips, avatars | `rounded-full` | none |
| Cards | `border border-slate-200` | `shadow-sm` |
| Hover elevation | — | `transition hover:-translate-y-0.5 hover:shadow-lg` |

## 11.6 Status Badges (Frontend)

`inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold`

| State | Classes |
|-------|---------|
| positive | `bg-emerald-50 text-emerald-700 border border-emerald-200` |
| neutral | `bg-slate-100 text-slate-700 border border-slate-200` |
| accent | `bg-indigo-50 text-indigo-700 border border-indigo-200` |

## 11.7 Component Patterns (Frontend)

### Section Heading
```
<div class="mx-auto max-w-2xl text-center">           ← or text-left variant
  <p class="eyebrow">EYEBROW TEXT</p>                  ← text-[11px] uppercase tracking-[0.2em] text-indigo-600 font-semibold
  <h2 class="mt-3 font-display text-2xl sm:text-3xl font-bold tracking-tight text-slate-900">Title</h2>
  <p class="mt-4 text-slate-600">Subtitle</p>
</div>
```

### Page Hero (inner pages)
```
<section class="border-b border-slate-200 bg-slate-50">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-16 pb-12 sm:pt-24 sm:pb-16">
    <p class="eyebrow">…</p>
    <h1 class="mt-3 font-display text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight text-slate-900">Title</h1>
    <p class="mt-4 max-w-2xl text-base sm:text-lg text-slate-600">Subtitle</p>
  </div>
</section>
```

### Buttons
```
Primary:   inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-5 py-2.5
           text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 active:bg-indigo-700
Outline:   inline-flex items-center justify-center gap-2 rounded-lg border border-slate-300 bg-white
           px-5 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-indigo-300 hover:text-indigo-600
Ghost:     text-sm font-semibold text-indigo-600 hover:text-indigo-700
```

### Card (generic)
```
rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition
hover:-translate-y-0.5 hover:shadow-lg
```

### Form Input
```
w-full rounded-lg border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400
shadow-sm focus:border-indigo-500/60 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none transition
```

### Form Label
```
block text-sm font-semibold text-slate-700 mb-1.5
```

### Form Error
```
mt-1.5 text-xs text-red-600
```

### File Dropzone
```
relative rounded-xl border-2 border-dashed border-slate-300 p-6 text-center transition
hover:border-indigo-400 hover:bg-indigo-50/40
  icon (UploadCloud) text-slate-400 → text-indigo-500
  label: text-sm font-medium text-slate-700  |  hint: text-xs text-slate-500
```

### CTA Band (before footer)
```
<section class="bg-slate-950">
  <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16 sm:py-20 text-center">
    <p class="eyebrow text-indigo-400">ADMISSIONS OPEN</p>
    <h2 class="mt-3 font-display text-2xl sm:text-4xl font-bold tracking-tight text-white">Shape your career today</h2>
    <p class="mt-4 max-w-2xl mx-auto text-slate-400">…</p>
    <div class="mt-8 flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center">
      [primary + outline buttons]
    </div>
  </div>
</section>
```

### Header
```
sticky top-0 z-30 bg-white/95 backdrop-blur border-b border-slate-200
  inner: mx-auto max-w-7xl flex h-16 items-center justify-between px-4 sm:px-6 lg:px-8
  left: brand mark + institute name (font-display font-bold)
  center/right (desktop md:flex): nav links (text-sm font-medium, active = text-indigo-600 + underline)
    + Admission CTA button
  mobile: Admission link + hamburger (44px touch target) → slide-in panel w/ backdrop
```

### Footer
```
bg-slate-950 text-slate-300
  grid gap-10 md:grid-cols-2 lg:grid-cols-4 px-4 py-14 max-w-7xl
    col1: brand + description + socials
    col2: Quick Links (2-col)
    col3: Programs (trades)
    col4: Contact (phone/email/address)
  bottom bar: border-t border-slate-800 py-5 text-center text-sm text-slate-500
```

## 11.8 Breakpoints (mobile-first)

| Breakpoint | Behavior |
|------------|----------|
| Mobile < 640px | Single column, header hamburger, slide-in menu, hero `min-h-[560px]`, cards 1-col, forms single-col |
| Tablet >= 640px | 2-col grids, `sm:py-20` sections, desktop nav visible at `md:` |
| Desktop >= 1024px | 3-4 col grids, hero `min-h-[640px]` display `text-5xl/6xl` |

## 11.9 Frontend Principles

1. Light-only; alternating `bg-white` / `bg-slate-50` for rhythm (no color-band noise).
2. Type hierarchy first: eyebrow → display heading → sub → body.
3. Cards elevate on hover (`-translate-y-0.5` + `shadow-lg`), images zoom (`group-hover:scale-105`).
4. Mobile-first: 44px touch targets, `px-4` gutters, single-column defaults.
5. Refined indigo stays the single accent; neutrals are slate.
6. Admin panel unchanged (dark theme, `dark:` variants, `DarkModeToggle`).
