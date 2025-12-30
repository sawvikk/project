<?php

namespace App\Services;

use App\Models\Programmer;
use Illuminate\Support\Facades\DB;
use App\Services\Core\BaseModelService;

class ProgrammerService extends BaseModelService
{
    public function model(): string
    {
        return Programmer::class;
    }

    public function getAllProgrammers()
    {
        return $this->model()::orderBy('id', 'desc')->get();
    }

    public function getProgrammerWithBirthplace(Programmer $programmer): Programmer
    {
        $programmer->load('birthplace');
        return $programmer;
    }

    public function createProgrammer(array $data): Programmer
    {
        $programmer = $this->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'birthplace_id' => $data['birthplace_id'] ?? null,
        ]);

        return $programmer;
    }

    public function updateProgrammer(Programmer $programmer, array $data): bool
    {
        $updated = $programmer->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'birthplace_id' => $data['birthplace_id'] ?? null,
        ]);

        return $updated;
    }

    public function deleteProgrammer(Programmer $programmer): bool
    {
        return $programmer->delete();
    }
}