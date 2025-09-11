<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HealthRecord;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class HealthRecordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $records = Auth::user()
            ->healthRecords()
            ->when($request->has('start_date'), function ($query) use ($request) {
                return $query->where('record_date', '>=', $request->start_date);
            })
            ->when($request->has('end_date'), function ($query) use ($request) {
                return $query->where('record_date', '<=', $request->end_date);
            })
            ->orderBy('record_date', 'desc')
            ->get();

        return response()->json($records);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'record_date' => 'required|date',
            'weight' => 'required|numeric|min:20|max:300',
            'steps' => 'required|integer|min:0|max:100000',
            'calories' => 'required|integer|min:0|max:10000',
            'memo' => 'nullable|string|max:1000',
        ]);

        $record = Auth::user()->healthRecords()->create($validated);

        return response()->json($record, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $record = Auth::user()
            ->healthRecords()
            ->findOrFail($id);

        return response()->json($record);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $validated = $request->validate([
            'record_date' => 'sometimes|required|date',
            'weight' => 'sometimes|required|numeric|min:20|max:300',
            'steps' => 'sometimes|required|integer|min:0|max:100000',
            'calories' => 'sometimes|required|integer|min:0|max:10000',
            'memo' => 'nullable|string|max:1000',
        ]);

        $record = Auth::user()
            ->healthRecords()
            ->findOrFail($id);

        $record->update($validated);

        return response()->json($record);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $record = Auth::user()
            ->healthRecords()
            ->findOrFail($id);

        $record->delete();

        return response()->json(null, 204);
    }
}
