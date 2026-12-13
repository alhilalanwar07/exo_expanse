<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SafeDatabaseMigrationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DatabaseMigrationController extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect()->route('admin.settings', ['tab' => 'database']);
    }

    public function pretend(Request $request, SafeDatabaseMigrationService $migrationService): RedirectResponse|JsonResponse
    {
        $migration = $request->input('migration');
        $migrationName = is_string($migration) && trim($migration) !== '' ? trim($migration) : null;

        $preview = $migrationService->previewPending($migrationName);

        if ($request->expectsJson()) {
            return response()->json($preview, $preview['success'] ? 200 : 422);
        }

        return redirect()
            ->route('admin.settings', ['tab' => 'database'])
            ->with('migration_preview', $preview);
    }

    public function migrate(Request $request, SafeDatabaseMigrationService $migrationService): RedirectResponse|JsonResponse
    {
        $migration = $request->input('migration');
        $migrationName = is_string($migration) && trim($migration) !== '' ? trim($migration) : null;

        $result = $migrationService->runPending($migrationName, $request->user()?->id);

        if ($request->expectsJson()) {
            return response()->json($result, $result['success'] ? 200 : 422);
        }

        return redirect()
            ->route('admin.settings', ['tab' => 'database'])
            ->with('migration_result', $result);
    }
}
