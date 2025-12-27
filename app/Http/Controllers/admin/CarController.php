<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\DataTableRequest;
use App\Models\Car;
use App\Models\CarType;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;
use App\Services\CarService;
use App\Traits\HasPagination;

class CarController extends Controller
{
    use HasPagination;
    /**
     * Retrieve a list of car types ordered by newest first.
     *
     * This method returns a collection of car types on success.
     * If an exception occurs, a JSON error response (HTTP 500) is returned.
     *
     * @return \Illuminate\Support\Collection<int, \App\Models\CarType>|\Illuminate\Http\JsonResponse
     *
     * Successful response (Collection) contains:
     * - int    id
     * - string name
     * - created_at
     *
     * Error response (JSON):
     * {
     *   "status": false,
     *   "message": "Something went wrong while loading car types."
     * }
     */


    protected $carService;

    public function __construct(CarService $carService)
    {
        $this->carService = $carService;
    }

    public function index(DataTableRequest $request): Response
    {
        $cars = $this->carService->getCars($request);

        return Inertia::render('apps/cars/CarList', [
            'cars' => $cars->items(),
            'pagination' => $this->formatPagination($cars),
        ]);
    }



    public function store(Request $request)
    {
        $validated = $request->validate([
            'chassis_number' => 'required|string|max:255',
            'license_plate_number' => 'nullable|string|max:255',
            'license_number' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:255',
            'date' => 'nullable|string|max:255',
        ]);

        $car = Car::create($validated);


        return redirect()
            ->back()
            ->with(['success' => 'Car created successfully.', 'data' => $car]);
    }

    /**
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     *
     */
    public function edit(int $id): JsonResponse
    {
        if ($id <= 0) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid ID. ID must be a positive integer.',
            ], 422);
        }

        try {
            $carType = Car::find($id);

            if (!$carType) {
                return response()->json([
                    'status' => false,
                    'message' => 'Car type not found.',
                ], 404);
            }

            return response()->json([
                'status' => true,
                'data' => $carType,
            ], 200);

        } catch (\Exception $e) {
            Log::error('CarType edit error: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong while fetching the car type.',
            ], 500);
        }
    }


    public function update(Request $request, Car $car)
    {
        $validated = $request->validate([
            'chassis_number' => 'required|string|max:255',
            'license_plate_number' => 'nullable|string|max:255',
            'license_number' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'type' => 'nullable|string|max:255',
            'date' => 'nullable|string|max:255',
        ]);

        $car->update($validated);

        return redirect()
            ->back()
            ->with(['success' => 'Car updated successfully.', 'data' => $car]);
    }

    public function destroy(Car $car)
    {
        $car->delete();

        return redirect()
            ->back()
            ->with('success', 'Car deleted successfully.');
    }

}
