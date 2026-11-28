<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GearItem;
use App\Models\MaintenanceNote;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MaintenanceNoteController extends Controller
{
    public function index(GearItem $gear): JsonResponse
    {
        $notes = $gear->maintenanceNotes()
            ->with('author:id,name')
            ->latest()
            ->orderByDesc('id')
            ->get()
            ->map($this->payload(...));

        return response()->json(['data' => $notes]);
    }

    public function store(Request $request, GearItem $gear): JsonResponse
    {
        $data = $request->validate(['body' => ['required', 'string', 'max:500']]);

        $note = DB::transaction(function () use ($request, $gear, $data): MaintenanceNote {
            // Serialize the status check and insert with updates to the equipment row.
            $equipment = GearItem::query()->lockForUpdate()->findOrFail($gear->getKey());

            if ($equipment->status !== 'maintenance') {
                throw ValidationException::withMessages([
                    'equipment_status' => 'Maintenance notes can only be added while equipment is under maintenance.',
                ]);
            }

            return $equipment->maintenanceNotes()->create([
                'body' => $data['body'],
                'author_id' => $request->user()->getKey(),
            ]);
        });

        return response()->json(['data' => $this->payload($note->load('author:id,name'))], 201);
    }

    private function payload(MaintenanceNote $note): array
    {
        return [
            'id' => $note->id,
            'body' => $note->body,
            'author_id' => $note->author_id,
            'author_name' => $note->author->name,
            'created_at' => $note->created_at->toISOString(),
        ];
    }
}
