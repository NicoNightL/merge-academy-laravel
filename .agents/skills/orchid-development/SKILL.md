---
name: orchid-development
description: "Manages Laravel Orchid admin panel development. Activate when installing or configuring Orchid; creating screens, layouts, fields, and filters; managing permissions and roles; building CRUD interfaces; or when the user mentions Orchid, admin panel, screens, TDK, layouts, or form elements in a Laravel project."
license: MIT
metadata:
  author: laravel
---

# Orchid Development

## Documentation First

**Always use `search-docs` before writing Orchid code.** The documentation covers every component, configuration option, and edge case in detail.

```
search-docs(queries: ["Orchid installation", "Orchid screens", "Orchid layouts", "Orchid fields", "Orchid filters", "Orchid permissions"], packages: ["orchid/platform"])
```

The Orchid docs live at https://orchid.software/en/docs/ and the package is `orchid/platform`.

Effective search patterns:

- Installation & setup: `"Orchid installation"`, `"Orchid configuration"`, `"Orchid directory structure"`
- Screens: `"Orchid screens"`, `"Orchid screen layouts"`, `"Orchid TDK"`
- Layouts: `"Orchid rows"`, `"Orchid tables"`, `"Orchid legend"`, `"Orchid grouping"`, `"Orchid charts"`
- Fields (form elements): `"Orchid fields"`, `"Orchid form elements"`, `"Orchid input"`, `"Orchid select"`, `"Orchid date"`
- Display elements: `"Orchid display elements"`, `"Orchid cards"`, `"Orchid persona"`
- Filters: `"Orchid filters"`, `"Orchid eloquent filters"`
- Permissions: `"Orchid permissions"`, `"Orchid roles"`
- Advanced: `"Orchid custom fields"`, `"Orchid presenters"`, `"Orchid attachments"`, `"Orchid notifications"`

## When to Apply

Activate this skill when:

- Installing or configuring Orchid (`composer require orchid/platform`)
- Creating admin panel screens and layouts
- Building form elements (fields) for data input
- Building display elements (TDK) for data output
- Implementing Eloquent filters for search/filter functionality
- Managing permissions and roles for admin access
- Building CRUD interfaces with Orchid
- Working with attachments, notifications, or custom fields

## Installation

### 1. Install Orchid

```bash
composer require orchid/platform
php artisan orchid:install
php artisan migrate
php artisan orchid:admin admin@admin.com --password=password
```

### 2. Publish Assets (Optional)

```bash
php artisan vendor:publish --provider="Orchid\Platform\PlatformServiceProvider" --tag=assets
php artisan vendor:publish --provider="Orchid\Platform\PlatformServiceProvider" --tag=config
```

### 3. Configure

Check `config/platform.php` for:
- Dashboard prefix (default: `dashboard`)
- Middleware
- Menu composition
- Breadcrumbs
- Branding

## Core Concepts

### Screens

Screens are the core building blocks — similar to controllers but with predefined structure for data and events.

```php
namespace App\Orchid\Screens;

use Orchid\Screen\Screen;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\TDK;

class UserScreen extends Screen
{
    public function query(): iterable
    {
        return [
            'users' => User::filters()->defaultSort('id')->paginate(20),
        ];
    }

    public function name(): ?string
    {
        return 'Users';
    }

    public function commandBar(): iterable
    {
        return [
            Button::make('Create User')
                ->icon('plus')
                ->method('createOrUpdate')
                ->canSee(!request()->routeIs('platform.systems.users.edit')),
        ];
    }

    public function layout(): iterable
    {
        return [
            Rows::make([
                Input::make('name')->title('Name')->placeholder('Enter name'),
                Input::make('email')->title('Email')->type('email'),
            ]),
        ];
    }
}
```

### TDK (Display Elements)

TDK = Title, Description, Key elements for displaying data:

```php
use Orchid\Screen\TDK;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Sight;

TDK::make('User Details')
    ->description('Manage user information')
    ->url(route('platform.systems.users'));

// Or individual sights
Sight::make('name', 'Name')
    ->render(fn ($user) => $user->name);
```

### Layouts

- **Rows** — Basic form layouts
- **Tables** — Data tables with sorting/filtering
- **Legend** — Display single model/array data
- **Grouping** — Split, Tabs, Accordion for complex layouts
- **Charts** — Visualization
- **Modals** — Overlay dialogs
- **Listeners** — Reactive updates

### Fields (Form Elements)

40+ built-in fields: Input, TextArea, Select, Checkbox, DateTimer, File, Picture, Code, Markdown, Color, Map, UTM, Group, Button, etc.

```php
Input::make('title')->title('Title')->placeholder('Enter title')
Select::make('status')->title('Status')->options(['active' => 'Active', 'inactive' => 'Inactive'])
DateTimer::make('published_at')->title('Published At')->format('Y-m-d H:i')
Picture::make('avatar')->title('Avatar')->targetId()->targetClass(User::class)
```

### Filters

Eloquent filters for complex queries:

```php
use Orchid\Screen\Filters\Selection;
use Orchid\Screen\Filters\Where;

Selection::make('status')
    ->title('Status')
    ->options(['active' => 'Active', 'inactive' => 'Inactive'])
    ->default('active');

Where::make('name')
    ->title('Search by name')
    ->placeholder('Enter name');
```

In screen query:
```php
public function query(): iterable
{
    return [
        'users' => User::filters()->defaultSort('id')->paginate(20),
    ];
}
```

### Permissions & Roles

- Check permissions via `can()` methods, not roles
- Roles group permissions for convenience
- Use `Gate` or policy classes

```php
// In screen
public function permission(): ?iterable
{
    return [
        'platform.systems.users',
    ];
}
```

## Common Patterns

### CRUD Screen Structure

1. **List Screen** — Table layout with filters, command bar with create button
2. **Edit Screen** — Rows layout with fields, save/delete buttons
3. **Create Screen** — Often same as edit, or separate

### Route Registration

```php
// routes/platform.php
Route::screen('users', UserListScreen::class)->name('platform.systems.users');
Route::screen('users/{user}/edit', UserEditScreen::class)->name('platform.systems.users.edit');
Route::screen('users/create', UserCreateScreen::class)->name('platform.systems.users.create');
```

### Menu Registration

```php
// In App\Orchid\PlatformProvider
use Orchid\Platform\Dashboard;

Dashboard::menu()
    ->item('Users', route('platform.systems.users'))
        ->icon('user')
        ->permission('platform.systems.users');
```

## Troubleshooting

- **Assets not loading**: Run `php artisan orchid:assets` or publish assets
- **Filters not working**: Ensure model uses `Orchid\Screen\AsSource` trait
- **Permissions denied**: Check `Gate::define` or policy registration
- **Screen not found**: Verify route registration in `routes/platform.php`

## Verification

1. Visit `/dashboard` — should see Orchid dashboard
2. Check menu items appear correctly
3. Test CRUD operations (create, read, update, delete)
4. Verify filters and sorting work on tables
5. Confirm permission checks restrict access properly