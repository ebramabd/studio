<?php

namespace App\Services;

use App\Http\Requests\DataTableRequest;
use App\Models\Car;

class CarService extends BaseService
{
    protected function getModel(): string
    {
        return Car::class;
    }

    // You can add extra public method for specific use
    public function getCars(DataTableRequest $request)
    {
        $validated = $request->validatedWithDefaults();
        $columns = $request->selectedColumns();
        $searchableColumns = $request->searchableColumns();
        return $this->paginate($validated, $columns, $searchableColumns);
    }
}
