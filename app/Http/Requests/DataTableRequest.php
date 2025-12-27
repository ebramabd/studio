<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rules\Enum;
use App\Enums\SortDirectionEnum;

abstract class DataTableRequest extends FormRequest
{
    /**
     * Columns must be defined in child request
     */
    protected array $columns = [];


    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array|string>
     */

    public function rules(): array
    {
        return [
            'sort_by' => ['nullable', 'string', 'max:50'],
            'sort_direction' => ['nullable', new Enum(SortDirectionEnum::class)],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
            'search' => ['nullable', 'string', 'max:255'],
        ];
    }
    /**
     * Get validated data with default values.
     *
     * @return array<string, mixed>
     */
    public function validatedWithDefaults(): array
    {
        $validated = $this->validated();

        return [
            'sort_by' => Arr::get($validated, 'sort_by', 'id'),
            'sort_direction' => Arr::get($validated, 'sort_direction', SortDirectionEnum::ASC->value),
            'page' => Arr::get($validated, 'page', 1),
            'per_page' => Arr::get($validated, 'per_page', 10),
            'search' => Arr::get($validated, 'search', ''),
        ];
    }

    public function selectedColumns(): array
    {
        return $this->columns;
    }

    public function searchableColumns(): array
    {
        $arrayToRemove = ['id'];
        $searchAbleColumns = array_diff($this->columns, $arrayToRemove);
        return $searchAbleColumns;
    }
}

