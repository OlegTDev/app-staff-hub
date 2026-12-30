# Project Rules & Tech Stack

## Stack
- **Backend:** PHP 8.5+, Laravel 13, Spatie Laravel Data
- **Bridge:** Inertia.js 3.x
- **Frontend:** React 19, TypeScript (strict), Ant Design 6.7+
- **Database:** PostgreSQL

## Backend (Laravel 13)
- Start every PHP file with `declare(strict_types=1);`. Strictly type all properties, parameters, and return types. Follow PER-2 / PSR-12.
- Keep controllers thin: move business logic to `app/Actions` or `app/Services`. Controllers return only `Inertia\Response` or `RedirectResponse`.
- Pass data to Inertia using `Spatie\LaravelData\Data` DTOs instead of raw arrays or API Resources.
- Use `Inertia::defer()` for secondary or heavy props.
- Use named routes and `Route::controller()` groups.

## Frontend (React 19 + Ant Design)
- Use functional components with hooks only. Never use Blade templates or `any` types.
- Use Ant Design 6.x components and `ConfigProvider` tokens instead of custom CSS where possible.
- Handle forms with Ant Design `<Form>` (`Form.useForm()`) and submit via Inertia `router.post/put/patch`. Bind `usePage().props.errors` to `<Form.Item>` (`validateStatus` and `help`).
- Handle optional deferred props safely (e.g. `loading={!prop}`).
- Use `fetch`/`axios` only for isolated background queries (like debounced `Select` search); use Inertia visits for main navigation and mutations.

## Conventions & Checks
- Match existing project patterns and directory structure before creating new files.
- Write Git commit messages following Conventional Commits (`feat:`, `fix:`, `refactor:`, `chore:`, etc.) with descriptions in Russian (e.g., `feat(users): добавлена форма создания пользователя`).
- Run `./vendor/bin/pint --dirty` and `npx tsc --noEmit` to verify changes.
