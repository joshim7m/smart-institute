# Course Outline Feature

## Overview

Add a hierarchical **Course Outline** (modules → topics) to courses. It is managed inline on the admin course **Edit** page and displayed as an interactive accordion on the public course detail page (`/courses/{slug}`).

No new routes are required — the outline is persisted as part of the existing `app.web.courses.update` (PUT/PATCH) flow.

## Data Model

Two new tables (cascade delete with the parent):

### `course_modules`
| Column | Type | Notes |
|--------|------|-------|
| `id` | bigint PK | |
| `course_id` | bigint FK → `courses.id` | `onDelete('cascade')`, indexed |
| `title` | string | Module heading (e.g. "Module 1: Introduction") |
| `sort_order` | unsignedInteger | Default 0 |
| `created_at` / `updated_at` | timestamps | |

### `course_topics`
| Column | Type | Notes |
|--------|------|-------|
| `id` | bigint PK | |
| `course_module_id` | bigint FK → `course_modules.id` | `onDelete('cascade')`, indexed |
| `title` | string | Topic / lesson name |
| `sort_order` | unsignedInteger | Default 0 |
| `created_at` / `updated_at` | timestamps | |

## Models

- **`CourseModule`** (`App\Models\CourseModule`)
  - `fillable`: `course_id`, `title`, `sort_order`
  - `course(): BelongsTo` → `WebCourse`
  - `topics(): HasMany` → `CourseTopic`, ordered by `sort_order`
- **`CourseTopic`** (`App\Models\CourseTopic`)
  - `fillable`: `course_module_id`, `title`, `sort_order`
  - `module(): BelongsTo` → `CourseModule`
- **`WebCourse`** (modified)
  - Add `modules(): HasMany` → `CourseModule`, ordered by `sort_order`

## Backend Changes

### `app/Http/Controllers/Admin/WebCourseController.php`

- **`edit()`** — eager-load the outline:
  `$course->load('modules.topics')` then pass `'course' => $course`.
- **`update()`** — validate the existing fields plus an optional `modules` array, then replace the outline inside a `DB::transaction()` after updating the course:
  1. `$course->modules()->delete()` (cascades to topics).
  2. Loop over `$request->input('modules', [])` as `['title' => ..., 'topics' => [['title' => ...], ...]]`, skipping modules with a blank title. Create each module with its `sort_order`, then its topics with their `sort_order`.
  - Add validation rules for `modules` (nullable array) with per-item title strings.

## Admin UI — `resources/js/Pages/App/Web/Courses/Edit.vue`

Add a **"Course Outline"** section as a nested card below the existing course form fields, still inside the same `<form>` (submitted together via `form.patch`).

- Extend the Inertia `form` with `modules: []`, initialized from `props.course.modules` (each `{ title, topics: [{ title }] }`); fall back to `[]` when none exist.
- Interactive helpers in `<script setup>`:
  - `addModule()` / `removeModule(i)`
  - `addTopic(mi)` / `removeTopic(mi, ti)`
  - `moveModule(i, dir)` / `moveTopic(mi, ti, dir)` — reorder with up/down buttons
- Each module renders as a card: up/down reorder + delete controls, a title input, a list of topic rows (each with a title input + remove button), and an "Add Topic" button.
- A full-width "Add Module" button appears at the bottom of the outline section.
- Clean styling consistent with the existing form inputs (indigo focus, dark-mode friendly).

## Public UI — `resources/js/Pages/Courses/Show.vue`

Add a **"Course Outline"** section between "About This Course" and the "Ready to get started?" CTA card.

- Only render if `course.modules?.length`.
- Mobile-first single column, using a stateful **accordion**:
  - Each module is a clickable row showing its title, the number of topics, and a chevron (rotates when open).
  - Clicking toggles the module (independent open state).
  - Expanded module reveals its topics as a numbered checklist with a check icon.
- `ChevronDown`, `Check` icons from `lucide-vue-next`.
- Track open state with a local `ref` of module index.

## Files

**New:**
- `database/migrations/<timestamp>_create_course_outline_tables.php`
- `app/Models/CourseModule.php`
- `app/Models/CourseTopic.php`

**Modified:**
- `app/Models/WebCourse.php` (add `modules()` relationship)
- `app/Http/Controllers/Admin/WebCourseController.php` (`edit` + `update`)
- `resources/js/Pages/App/Web/Courses/Edit.vue` (inline outline section)
- `resources/js/Pages/Courses/Show.vue` (accordion outline section)

## Verification

- `php artisan migrate` runs cleanly (tables + FKs created).
- `php artisan route:list --name=courses` — unchanged routes (no new routes needed).
- `npm run build` succeeds without errors.
- Manual: on `/app/web/courses/{id}/edit`, add modules/topics, reorder, save; confirm the outline persists (reload) and renders as an accordion on `/courses/{slug}`.
