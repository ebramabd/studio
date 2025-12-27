<?php

namespace App\Services;

use App\Enums\SortDirectionEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Relations\Relation;

abstract class BaseService
{
    protected $model;

    public function __construct()
    {
        $this->model = $this->getModel();
    }

    // Child service must return the model class
    abstract protected function getModel(): string;

    // Public method to fetch paginated data
    public function paginate(array $validated, array $columns = ['*'], array $searchAbleColumns = []): LengthAwarePaginator
    {
        $query = $this->query($validated);

        $this->applySearch($query, $validated, $searchAbleColumns);
        $this->applySorting($query, $validated);
        $this->applyFilters($query, $validated);

        return $query->paginate(
            $validated['per_page'] ?? 10,
            $columns,
            'page',
            $validated['page'] ?? 1
        );
    }

    public function paginateFromRelation(
        Relation $relation,
        array $validated,
        array $columns = ['*'],
        array $searchAbleColumns = []
    ): LengthAwarePaginator {
        $query = $relation->getQuery();

        $this->applySearch($query, $validated, $searchAbleColumns);
        $this->applySorting($query, $validated);
        $this->applyFilters($query, $validated);

        return $query->paginate(
            $validated['per_page'] ?? 10,
            $columns,
            'page',
            $validated['page'] ?? 1
        );
    }

    // Base query
    protected function query(array $validated): Builder
    {
        return $this->model::query();
    }

    // Search logic
    protected function applySearch(Builder $query, array $validated, array $columns)
    {
        if (!empty($validated['search'])) {
            $search = $validated['search'];

            $query->where(function ($q) use ($columns, $search) {
                foreach ($columns as $column) {
                    $q->orWhere($column, 'like', "%{$search}%");
                }
            });
        }
    }

    // Sorting logic
    protected function applySorting(Builder $query, array $validated)
    {
        $sortBy = $validated['sort_by'] ?? 'id';
        $sortDir = $validated['sort_direction'] ?? SortDirectionEnum::ASC->value;
        $query->orderBy($sortBy, $sortDir);
    }

    // Filters placeholder — override in child service
    protected function applyFilters(Builder $query, array $validated)
    {
        return $query;
    }
}
