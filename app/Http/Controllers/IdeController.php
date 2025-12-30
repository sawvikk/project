<?php

namespace App\Http\Controllers;

use App\Models\Ide;
use App\Services\IdeService;
use App\Http\Requests\StoreIdeRequest;
use App\Http\Requests\UpdateIdeRequest;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\RedirectResponse;

class IdeController extends Controller
{
    protected IdeService $ideService;

    public function __construct(IdeService $ideService)
    {
        $this->ideService = $ideService;
    }

    /**
     * Display a listing of the IDEs.
     */
    public function index(): Response
    {
        $ide =  $this->ideService->getAllIdes();

        return Inertia::render('Ides/Index', [
            'ides' => $ide,
            'canDelete' => Gate::allows('admin-only'),
        ]);
    }

    /**
     * Show the form for creating a new IDE.
     */
    public function create(): Response
    {
        return Inertia::render('Ides/Create');
    }

    /**
     * Store a newly created IDE in storage.
     */
    public function store(StoreIdeRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $this->ideService->createIde($validated);

        return redirect()->route('ides.index')
            ->with('success', 'IDE added successfully.');
    }

    /**
     * Show the form for editing the specified IDE.
     */
    public function edit(Ide $ide): Response
    {
        return Inertia::render('Ides/Edit', [
            'ide' => $ide
        ]);
    }
    /**
     * Display the specified IDE and the students using it.
     */
    public function show(Ide $ide): Response
    {
        // Use the service to get the IDE plus its many-to-many relationship (students)
        $ideWithDetails = $this->ideService->getIdeWithStudents($ide->id);

        return Inertia::render('Ides/Show', [
            'ide' => $ideWithDetails
        ]);
    }
    /**
     * Update the specified IDE in storage.
     */
    public function update(UpdateIdeRequest $request, Ide $ide): RedirectResponse
    {
        $validated = $request->validated();
        $this->ideService->updateIde($ide, $validated);

        return redirect()->route('ides.index')
            ->with('success', 'IDE updated successfully.');
    }

    /**
     * Remove the specified IDE from storage.
     */
    public function destroy(Ide $ide): RedirectResponse
    {

        if (!Gate::allows('admin-only')) {
            abort(403, 'Unauthorized action. Only admins can delete IDEs.');
        }

        $this->ideService->deleteIde($ide);

        return redirect()->route('ides.index')->with('success', 'IDE deleted successfully.');
    }
}
