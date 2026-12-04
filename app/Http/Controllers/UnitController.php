<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUnitRequest;
use App\Models\Unit;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class UnitController extends Controller
{
    public function index()
    {
        return view('units.index', [
            'units' => Unit::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('units.manage', ['unit' => new Unit(['status' => 1])]);
    }

    public function edit(Unit $unit)
    {
        return view('units.manage', compact('unit'));
    }

    public function show(Unit $unit)
    {
        return view('units.show', compact('unit'));
    }

    public function store(StoreUnitRequest $request): JsonResponse
    {
        $id = $request->input('id');

        $unit = DB::transaction(function () use ($id, $request) {
            $previousName = $id ? Unit::findOrFail($id)->name : null;
            $unit = Unit::updateOrCreate(
                ['id' => $id],
                $request->safe()->only(['name', 'status'])
            );

            if ($previousName !== null && $previousName !== $unit->name) {
                DB::table('item_list')
                    ->where('unit', $previousName)
                    ->update(['unit' => $unit->name]);
            }

            return $unit;
        });

        return response()->json([
            'status' => 'success',
            'message' => $id ? 'Unit successfully updated.' : 'Unit successfully saved.',
            'id' => $unit->id,
        ]);
    }

    public function destroy(Unit $unit): JsonResponse
    {
        $referenced = DB::table('stock_list')->where('unit', $unit->name)->exists();
        $referenced = $referenced
            || DB::table('item_list')->where('unit', $unit->name)->exists()
            || DB::table('po_items')->where('unit', $unit->name)->exists()
            || DB::table('bo_items')->where('unit', $unit->name)->exists();

        if ($referenced) {
            return response()->json([
                'status' => 'failed',
                'message' => 'This unit cannot be deleted because it is used by inventory or transaction records.',
            ], 422);
        }

        $unit->delete();

        return response()->json(['status' => 'success', 'message' => 'Unit successfully deleted.']);
    }
}
