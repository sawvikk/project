<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreprogrammerRequest;
use App\Http\Requests\UpdateprogrammerRequest;
use App\Models\Programmer;
use App\Models\Birthplace; // Assuming you'll need this for the Create form
use App\Services\ProgrammerService;
use Inertia\Inertia;
 
class ProgrammerController extends Controller
{
    protected ProgrammerService $programmerService;
    public function __construct(ProgrammerService $programmerService)
    {
        $this->programmerService = $programmerService;
    }

    /**
     * Display a listing of the resource.
     * Fetches programmers and eager-loads the 'birthplace' relationship.
     */
    public function index()
    {
        $programmers = Programmer::with('birthplace')
            ->orderBy('name')
            ->get();

        $responseData = ['programmers' => $programmers];
        return Inertia::render('Programmers/Index', $responseData);
    }

    /**
     * Show the form for creating a new resource.
     * We need to pass the list of birthplaces for the dropdown/select field.
     */
    public function create()
    {
        $birthplaces = Birthplace::select('id', 'district', 'country')->get();
        $responseData = [
            'birthplaces' => $birthplaces->map(function ($birthplace) {
                return [
                    'id' => $birthplace->id,
                    'display_name' => "{$birthplace->district}, {$birthplace->country}",
                ];
            }),
        ];

        return Inertia::render('Programmers/Create', $responseData);
    }

    /**
     * Store a newly created resource in storage.
     * Assumes a modified service method that no longer handles IDE.
     */
    public function store(StoreprogrammerRequest $request)
    {
        $validated = $request->validated();
        $isCreated = $this->programmerService->createProgrammer($validated);
        $status = $isCreated ? 'success' : 'error';
        $message = $isCreated ? 'Programmer is saved successfully' : 'Programmer is not saved';

        return redirect()->route('programmers.index')->with($status, $message);
    }

    /**
     * Display the specified resource.
     * Eager-loads the birthplace relationship.
     */
    public function show(Programmer $programmer)
    {
        $programmer->load('birthplace');
        $responseData = ['programmer' => $programmer];
        return Inertia::render('Programmers/Show', $responseData);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Programmer $programmer)
    {
        $programmer->load('birthplace');
        $birthplaces = Birthplace::select('id', 'district', 'country')->get();

        $responseData = [
            'programmer' => $programmer,
            'birthplaces' => $birthplaces->map(function ($birthplace) {
                return [
                    'id' => $birthplace->id,
                    'display_name' => "{$birthplace->district}, {$birthplace->country}",
                ];
            }),
        ];

        return Inertia::render('Programmers/Edit', $responseData);
    }

    /**
     * Update the specified resource in storage.
     * Assumes a modified service method that no longer handles IDE.
     */
    public function update(UpdateprogrammerRequest $request, Programmer $programmer)
    {
        $validated = $request->validated();
        $this->programmerService->updateProgrammer($programmer, $validated);
        return redirect()->route('programmers.index')->with('success', 'Programmer details updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Programmer $programmer)
    {
        $this->programmerService->deleteProgrammer($programmer);
        return redirect()->route('programmers.index')->with('success', 'Programmer deleted successfully');
    }
}
