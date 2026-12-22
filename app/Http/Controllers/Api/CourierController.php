<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Courier;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourierController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate(['search' => ['sometimes', 'string', 'max:150'], 'level' => ['sometimes', 'string', 'regex:/^[1-5](,[1-5])*$/'], 'sort' => ['sometimes', Rule::in(['name', 'registered_at'])], 'per_page' => ['sometimes', 'integer', 'min:1', 'max:100']]);
        $query = Courier::query();
        if (! empty($filters['search'])) {
            foreach (preg_split('/\s+/', trim($filters['search'])) as $term) {
                $query->where('name', 'like', '%'.$term.'%');
            }
        }
        if (! empty($filters['level'])) {
            $query->whereIn('level', array_map('intval', explode(',', $filters['level'])));
        }
        $column = ($filters['sort'] ?? 'name') === 'registered_at' ? 'created_at' : 'name';
        $direction = $column === 'created_at' ? 'desc' : 'asc';

        return $query->orderBy($column, $direction)
            ->orderBy('id')
            ->paginate($filters['per_page'] ?? 15)
            ->withQueryString();
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:150'], 'phone' => ['nullable', 'string', 'max:30'], 'email' => ['nullable', 'email', 'max:255', 'unique:couriers,email'], 'level' => ['required', 'integer', 'between:1,5'], 'is_active' => ['sometimes', 'boolean']]);

        return response()->json(Courier::create($data), 201);
    }

    public function show(Courier $courier)
    {
        return $courier;
    }

    public function update(Request $request, Courier $courier)
    {
        $data = $request->validate(['name' => ['sometimes', 'required', 'string', 'max:150'], 'phone' => ['sometimes', 'nullable', 'string', 'max:30'], 'email' => ['sometimes', 'nullable', 'email', 'max:255', Rule::unique('couriers', 'email')->ignore($courier->id)], 'level' => ['sometimes', 'required', 'integer', 'between:1,5'], 'is_active' => ['sometimes', 'boolean']]);
        $courier->update($data);

        return $courier->refresh();
    }

    public function destroy(Courier $courier)
    {
        $courier->delete();

        return response()->noContent();
    }
}
