<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProjectRequest;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Response
    {
        return Inertia::render('NightShift', [
            'projects' => Project::query()
                ->latest()
                ->limit(6)
                ->get()
                ->map(fn (Project $project): array => $this->formatProject($project)),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProjectRequest $request): RedirectResponse
    {
        Project::query()->create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Project submitted successfully.']);

        return to_route('nightshift');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        //
    }

    /**
     * @return array{
     *     id: int,
     *     projectDescription: string,
     *     contactInformation: string,
     *     contactHref: string,
     *     contactLabel: string,
     *     offer: string,
     *     createdAt: string|null,
     * }
     */
    private function formatProject(Project $project): array
    {
        $contactAction = $this->resolveContactAction($project->contact_information);

        return [
            'id' => $project->id,
            'projectDescription' => $project->project_description,
            'contactInformation' => $project->contact_information,
            'contactHref' => $contactAction['href'],
            'contactLabel' => $contactAction['label'],
            'offer' => $project->offer,
            'createdAt' => $project->created_at?->toISOString(),
        ];
    }

    /**
     * @return array{href: string, label: string}
     */
    private function resolveContactAction(string $contactInformation): array
    {
        $trimmedContactInformation = trim($contactInformation);

        if (filter_var($trimmedContactInformation, FILTER_VALIDATE_EMAIL)) {
            return [
                'href' => 'mailto:'.$trimmedContactInformation,
                'label' => 'Email',
            ];
        }

        $digits = preg_replace('/\D+/', '', $trimmedContactInformation) ?? '';
        $phonePrefix = str_starts_with($trimmedContactInformation, '+') ? '+' : '';

        return [
            'href' => 'tel:'.$phonePrefix.$digits,
            'label' => 'Call',
        ];
    }
}
