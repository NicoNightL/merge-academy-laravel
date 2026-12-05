# Orchid Quick Reference

## Common Field Types

```php
use Orchid\Screen\Fields\*;

Input::make('field')->title('Title')->placeholder('Placeholder')
TextArea::make('field')->title('Title')->rows(5)
Select::make('field')->title('Title')->options(['key' => 'Value'])
Checkbox::make('field')->title('Title')->sendTrueOrFalse()
DateTimer::make('field')->title('Title')->format('Y-m-d H:i')->allowInput()
Picture::make('field')->title('Title')->targetId()->targetClass(Model::class)
File::make('field')->title('Title')->accept('image/*')
Code::make('field')->title('Title')->language('php')
Markdown::make('field')->title('Title')
Color::make('field')->title('Title')
Map::make('field')->title('Title')->height(400)
UTM::make('field')->title('Title')
Group::make('field')->title('Title')->fields([...])
Button::make('Label')->method('handler')->icon('icon')->confirm('Are you sure?')
```

## Common Layout Types

```php
use Orchid\Screen\Layouts\*;

Rows::make([...fields...])
Table::make('model')->columns([...])
Legend::make('model')->fields([...])
Split::make([leftLayout, rightLayout])->ratio('50/50')
Tabs::make([...layouts...])
Accordion::make([...layouts...])
Chart::make('model')->type('bar')->labels([...])->data([...])
Modal::make('Title')->async('method')->size('lg')->content(Rows::make([...]))
Listener::make('event')->selector('#id')->event('click')->method('handler')
```

## Common Filter Types

```php
use Orchid\Screen\Filters\*;

Selection::make('field')->title('Title')->options([...])->default('value')
Where::make('field')->title('Title')->placeholder('Search...')
WhereDate::make('field')->title('Title')->placeholder('Date...')
Filter::make('field')->title('Title')->component(CustomComponent::class)
```

## Screen Methods

```php
class MyScreen extends Screen
{
    public function query(): iterable        // Data for layout
    public function name(): ?string           // Page title
    public function description(): ?string    // Page description
    public function breadcrumbs(): iterable   // Breadcrumb items
    public function commandBar(): iterable    // Top bar buttons
    public function layout(): iterable        // Layouts to render
    public function permission(): ?iterable   // Required permissions
    public function asyncGetData(): array     // Async data for modals/listeners
}
```

## TDK / Display Elements

```php
use Orchid\Screen\TDK;
use Orchid\Screen\Sight;

TDK::make('Title')->description('Desc')->url(route('...'))
Sight::make('field', 'Label')->render(fn ($model) => $model->field)
Sight::make('field', 'Label')->placeholder('No data')
```

## Commands

```bash
composer require orchid/platform
php artisan orchid:install
php artisan orchid:admin email@domain.com --password=secret
php artisan orchid:assets
php artisan vendor:publish --provider="Orchid\Platform\PlatformServiceProvider" --tag=config
php artisan vendor:publish --provider="Orchid\Platform\PlatformServiceProvider" --tag=assets
php artisan vendor:publish --provider="Orchid\Platform\PlatformServiceProvider" --tag=migrations
```

## Key Traits

```php
use Orchid\Screen\AsSource;   // For models used in screens
use Orchid\Filters\Filterable; // For filterable models
```

## Route Patterns

```php
Route::screen('path', ScreenClass::class)->name('name');
Route::screen('path/{model}/edit', ScreenClass::class)->name('name.edit');
Route::screen('path/create', ScreenClass::class)->name('name.create');
```

## Menu Registration

```php
use Orchid\Platform\Dashboard;

Dashboard::menu()
    ->item('Label', route('name'))
        ->icon('icon-name')
        ->permission('permission.name')
        ->divider()
        ->subItem('Sub Label', route('sub.name'));
```

## Icons

Use Heroicons outline names: user, users, cog, home, plus, trash, pencil, eye, search, filter, etc.