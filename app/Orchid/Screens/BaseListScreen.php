<?php

namespace App\Orchid\Screens;

use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Rows;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\Layouts\Card;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;

abstract class BaseListScreen extends Screen
{
    /**
     * Number of items per page
     */
    protected int $perPage = 20;

    /**
     * Default sort column
     */
    protected string $defaultSort = 'id';

    /**
     * Default sort direction
     */
    protected string $defaultSortDirection = 'desc';

    /**
     * Columns that can be filtered
     */
    protected array $filterableColumns = [];

    /**
     * Columns that can be searched
     */
    protected array $searchableColumns = [];

    /**
     * Get the query builder for the list
     */
    abstract protected function getQuery(): \Illuminate\Database\Eloquent\Builder;

    /**
     * Get table columns definition
     */
    abstract protected function getTableColumns(): iterable;

    /**
     * Get filter fields
     */
    protected function getFilters(): iterable
    {
        return [];
    }

    /**
     * Get the resource name for routes
     */
    abstract protected function getResourceName(): string;

    /**
     * Get the resource title
     */
    abstract protected function getResourceTitle(): string;

    /**
     * Get the resource icon
     */
    protected function getResourceIcon(): string
    {
        return 'fas fa-list';
    }

    public function query(): iterable
    {
        $query = $this->getQuery();

        // Apply search
        $search = request('search');
        if ($search && !empty($this->searchableColumns)) {
            $query->where(function ($q) use ($search) {
                foreach ($this->searchableColumns as $column) {
                    $q->orWhere($column, 'LIKE', "%{$search}%");
                }
            });
        }

        // Apply filters
        foreach ($this->filterableColumns as $column => $config) {
            $value = request($column);
            if ($value !== null && $value !== '') {
                if (isset($config['type']) && $config['type'] === 'date_range') {
                    if (isset($value['from'])) {
                        $query->whereDate($column, '>=', $value['from']);
                    }
                    if (isset($value['to'])) {
                        $query->whereDate($column, '<=', $value['to']);
                    }
                } elseif (isset($config['type']) && $config['type'] === 'boolean') {
                    $query->where($column, $value === '1' ? true : false);
                } elseif (isset($config['type']) && $config['type'] === 'select') {
                    $query->where($column, $value);
                } else {
                    $query->where($column, $value);
                }
            }
        }

        // Apply sorting
        $sort = request('sort', $this->defaultSort);
        $direction = request('direction', $this->defaultSortDirection);
        if (in_array($direction, ['asc', 'desc'])) {
            $query->orderBy($sort, $direction);
        }

        return [
            $this->getResourceName() => $query->paginate($this->perPage),
            'filters' => $this->getFilters(),
        ];
    }

    public function commandBar(): iterable
    {
        return [
            Link::make('Create ' . $this->getResourceTitle())
                ->route('platform.' . $this->getResourceName() . '.create')
                ->icon('plus')
                ->class('btn btn-primary'),
        ];
    }

    public function layout(): iterable
    {
        // Filters Row
        $filters = $this->getFilters();
        $filterLayout = null;
        if (!empty($filters)) {
            $filterLayout = new class($filters) extends Rows
            {
                protected $filters;

                public function __construct($filters)
                {
                    $this->filters = $filters;
                }

                public function fields(): iterable
                {
                    return $this->filters;
                }
            };
        }

        // Table
        $table = new class($this->getResourceName()) extends Table
        {
            protected $target;

            public function __construct($target)
            {
                $this->target = $target;
            }

            public function columns(): iterable
            {
                return $this->getTableColumns();
            }
        };
        $table->title($this->getResourceTitle());

        $layouts = [];
        if ($filterLayout) {
            $layouts[] = new Card($filterLayout, 'Filters', 'fas fa-filter');
        }
        $layouts[] = new Card($table, $this->getResourceTitle(), $this->getResourceIcon());

        return $layouts;
    }
}
