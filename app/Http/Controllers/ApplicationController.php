<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreApplicationRequest;
use App\Http\Requests\UpdateApplicationRequest;
use App\Models\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $applications = Application::query()
            ->withCount('tickets')
            ->when($search !== '', function ($query) use ($search): void {
                $like = '%'.$search.'%';
                $query->where(function ($inner) use ($like): void {
                    $inner->where('name', 'like', $like)
                        ->orWhere('description', 'like', $like);
                });
            })
            ->orderBy('name')
            ->get();

        $totalApplications = Application::query()->count();

        return view('applications.index', [
            'applications' => $applications,
            'search' => $search,
            'totalApplications' => $totalApplications,
        ]);
    }

    public function store(StoreApplicationRequest $request): RedirectResponse
    {
        $application = Application::create($request->validated());

        return redirect()
            ->route('applications.index')
            ->with('status', "Aplikasi {$application->name} berhasil ditambahkan.");
    }

    public function update(UpdateApplicationRequest $request, Application $application): RedirectResponse
    {
        $application->update($request->validated());

        // Keep historical snapshot aligned when an existing application is renamed.
        $application->tickets()->update(['application_name' => $application->name]);

        return redirect()
            ->route('applications.index')
            ->with('status', "Aplikasi {$application->name} berhasil diperbarui.");
    }

    public function destroy(Application $application): RedirectResponse
    {
        $applicationName = $application->name;
        $application->delete();

        return redirect()
            ->route('applications.index')
            ->with('status', "Aplikasi {$applicationName} berhasil dihapus.");
    }

    public function list(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('q', ''));

        $applications = Application::query()
            ->when($search !== '', function ($query) use ($search): void {
                $like = '%'.$search.'%';
                $query->where(function ($inner) use ($like): void {
                    $inner->where('name', 'like', $like)
                        ->orWhere('description', 'like', $like);
                });
            })
            ->orderBy('name')
            ->get(['id', 'name', 'description']);

        return response()->json([
            'applications' => $applications,
        ]);
    }
}
