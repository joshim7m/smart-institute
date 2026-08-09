# 15 — Public Website Redesign Spec

> Redesign of the public site (`/`, `courses`, `about`, `gallery`, `notice`, `events`,
> `contact`, `admission`, `trainer-form`, `bank-information`) for a **modern, elegant,
> professional** look with a **mobile-first** approach.
>
> Date: 2026-08-03 · Tokens & patterns: `11-design-system.md` · Structure: `09-frontend-vue-structure.md`

---

## 15.1 Goals

1. Premium, institutional feel that builds trust for admissions.
2. Type-led hierarchy: eyebrow → display heading → sub → body.
3. Mobile-first: single-column defaults, 44px touch targets, slide-in nav.
4. Light-only public site; admin panel untouched.
5. Zero new dependencies; pure Tailwind + Vue (lucide icons already available).

## 15.2 Decisions

| Decision | Choice |
|----------|--------|
| Palette | Refined indigo (`indigo-600`) on slate/white; `bg-slate-50` section bands |
| Display font | Plus Jakarta Sans (`font-display`) |
| Body font | Inter (`font-sans`) |
| Dark mode | Public site light-only (no `dark:` variants) |
| Radius | `rounded-2xl` cards, `rounded-lg` interactive |
| Elevation | `shadow-sm` → `hover:shadow-lg` + `-translate-y-0.5`; image `group-hover:scale-105` |

## 15.3 Page-by-Page Spec

### Header (all pages)
- Sticky `bg-white/95 backdrop-blur` + `border-b border-slate-200`.
- Brand: indigo `SI` mark (rounded-lg) + institute name in `font-display font-bold`.
- Desktop (`md+`): nav links (Home, Courses, About, Gallery, Notices, Events, Contact)
  with active = `text-indigo-600` + small underline; trailing **Admission** CTA button.
- Mobile: compact Admission link + hamburger. Hamburger opens a slide-in panel
  (`w-80`, backdrop, `transition-transform`), 44px items, closes on navigate.

### Home
1. **Hero** — full-width slider. `min-h-[560px] sm:min-h-[640px]`, gradient overlay
   `from-slate-950/90 via-slate-950/60 to-transparent`. Content bottom-left:
   kicker badge (e.g. "NSDA Training Provider"), `font-display` headline
   (`text-3xl sm:text-5xl lg:text-6xl`), subtitle, dual CTAs
   (**Apply for Admission** primary + **View Courses** outline/ghost). Slide arrows +
   dot indicators. Scroll cue (animated chevron).
2. **Stats strip** — 4 `StatCard`s (Trades, Trainers, Students, Est. year) on a
   `bg-indigo-600` band or elevated cards overlapping the hero (`-mt-12`). Values from
   new `HomeController` `stats` prop.
3. **Our Trades** — `bg-white`; centered `SectionHeading`; grid of `TradeCard`s
   (`rounded-2xl border` + soft icon tile + name/code/duration/start). Hover lift.
4. **About preview** — `bg-slate-50`; split image (rounded-2xl, shadow) + title/description
   + checklist chips + "Learn More" outline button.
5. **Featured Courses** — `bg-white`; `CourseCard` grid (image w/ zoom, duration badge,
   title, truncated description, arrow). "View All Courses" link.
6. **Upcoming Events** — `bg-slate-50`; `EventCard` grid with calendar-style date chip
   (day + month stacked).
7. **Latest Notices** — `bg-white`; date-rail list items (`rounded-xl border`) with
   published-date badge.
8. **CTA band** — `CTABand` (dark `bg-slate-950`) → footer.

### About
- `PageHero` ("About Us", eyebrow "Our Institute").
- Story split: image + paragraphs (`whitespace-pre-line`).
- Mission / Vision / Values: 3 icon cards on `bg-slate-50`.
- Institute facts: `StatCard`-style chips (Established, Registration No., Contact).
- Our Trades: `TradeCard` grid (4-col desktop).

### Courses
- `PageHero` ("Courses", eyebrow "Skill Development").
- Trade filter pills (uses existing `trades` prop, `?trade=` query) + `CourseCard` grid
  (2-col mobile → 3-col desktop) + pagination.
- Empty state: dashed panel.

### Courses / Show
- Breadcrumb/back link; hero-style header.
- Main: rounded image, `font-display` title, duration badge, description.
- Aside: related courses card list (thumb + title + duration).

### Gallery
- `PageHero`; category filter pills (All + categories w/ counts).
- Responsive photo grid `grid-cols-2 sm:grid-cols-3 lg:grid-cols-4`; hover overlay
  caption gradient; `loading="lazy"`. Pagination.

### Notice
- `PageHero`; single-column `max-w-4xl` date-rail list with title + description +
  date badge. Pagination.

### Events
- `PageHero`; **Upcoming** as `EventCard` grid (date chip, image optional, title,
  description, location). **Past** as compact 4-col `bg-slate-50` cards.

### Contact
- `PageHero`; 3 contact cards (Phone/Email/Address) with soft icon tiles.
- Follow Us social buttons; website link.

### Forms (Admission / Trainer / Bank)
- `PageHero` with form-specific eyebrow/title/sub.
- `max-w-4xl` card form: numbered **step sections** (01 Trade, 02 Personal
  Information, 03 Documents…) each in `rounded-2xl border` card with a step number
  chip + title.
- Fields: 2-col grid (`sm:grid-cols-2`), consistent `InputLabel`/`TextInput` styling.
- **File dropzones** (photo/NID/signature): dashed dropzone with upload icon + selected
  filename.
- Sticky mobile submit bar: bottom `fixed` primary button on small screens
  (`sm:hidden`), normal submit button in footer otherwise.

## 15.4 Backend Change

`HomeController::index()` gains a `stats` prop:

```php
'stats' => [
    'trades' => Trade::where('is_active', true)->count(),
    'trainers' => Trainer::where('is_active', true)->count(),
    'students' => Student::where('is_active', true)->count(),
    'established' => Institute::with('detail')->first()?->detail?->established_date?->format('Y'),
],
```

## 15.5 Out of Scope

- Admin panel (`Pages/App/**`), auth pages, `GuestLayout`.
- Gallery lightbox, Google Maps embed (may be added later).
- Content/model changes (no migrations).

## 15.6 Acceptance Checklist

- [ ] No `dark:` variants remain in `resources/js/Pages/{Home,About,Courses,*
  ...public files}.vue` and `FrontendLayout`.
- [ ] All public routes return 200 and render (`/`, `/courses`, `/about`,
      `/gallery`, `/notice`, `/events`, `/contact`, `/admission`, `/trainer-form`,
      `/bank-information`).
- [ ] Header collapses to hamburger < `md`; menu opens/closes; active link styled.
- [ ] Home hero slider autoplays, arrows/dots work; stats strip renders numbers.
- [ ] Cards lift on hover; images zoom; grid collapses to 1-col on mobile.
- [ ] Forms validate and submit; file dropzones show selected file.
- [ ] `npx vite build` green; `vendor/bin/pint` clean; `vendor/bin/pest` 274+ green.
