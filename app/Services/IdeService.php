<?php

namespace App\Services;

use App\Models\Ide;
use Illuminate\Database\Eloquent\Collection;

class IdeService
{
    /**
     * Get all IDEs for the management index.
     */
    public function getAllIdes(): Collection
    {
        return Ide::orderBy('name')->get();
    }

    /**
     * Get a single IDE with associated students.
     */
    public function getIdeWithStudents(int $ideId): Ide
    {
        return Ide::with(['students.profile', 'students.birthplace'])->findOrFail($ideId);
    }

    /**
     * Get simplified IDE data for dropdowns/lookup.
     */
    public function getIdeLookupData(): \Illuminate\Support\Collection
    {
        $ides = Ide::select('id', 'name')->orderBy('name')->get();
        
        return $ides->map(function ($ide) {
            return [
                'id' => $ide->id,
                'display_name' => $ide->name,
            ];
        });
    }

    /**
     * Create a new IDE record.
     */
    public function createIde(array $data): Ide
    {
        return Ide::create($data);
    }

    /**
     * Update an existing IDE.
     */
    public function updateIde(Ide $ide, array $data): Ide
    {
        $ide->update($data);
        return $ide;
    }

    /**
     * Delete an IDE.
     */
    public function deleteIde(Ide $ide): void
    {
        $ide->delete();
    }
}
