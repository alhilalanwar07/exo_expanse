<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Middleware\EnsureUserIsActive;
use App\Models\MobileDeviceSession;
use App\Models\User;
use App\Services\MobileAccessService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use InvalidArgumentException;

class MobileAccessController extends Controller
{
    public function exchange(Request $request, MobileAccessService $mobileAccessService): JsonResponse
    {
        $validated = $request->validate([
            'access_code' => 'required|string|max:64',
            'device_alias' => 'nullable|string|max:120',
            'platform' => 'nullable|in:ios,android,web',
        ]);

        try {
            $payload = $mobileAccessService->exchangeAccessCode(
                $validated['access_code'],
                $validated['device_alias'] ?? null,
                $validated['platform'] ?? null,
                $request->ip(),
                $request->userAgent()
            );

            return response()->json($payload);
        } catch (InvalidArgumentException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 422);
        }
    }

    public function refresh(Request $request, MobileAccessService $mobileAccessService): JsonResponse
    {
        $validated = $request->validate([
            'refresh_token' => 'required|string|max:255',
        ]);

        try {
            $payload = $mobileAccessService->refreshSession(
                $validated['refresh_token'],
                $request->ip(),
                $request->userAgent()
            );

            return response()->json($payload);
        } catch (InvalidArgumentException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 422);
        }
    }

    public function issue(Request $request, MobileAccessService $mobileAccessService): JsonResponse
    {
        $validated = $request->validate([
            'device_alias' => 'nullable|string|max:120',
            'platform' => 'nullable|in:ios,android,web',
        ]);

        $user = $request->user();

        if (! $user instanceof User) {
            return response()->json([
                'message' => 'Unauthorized.',
            ], 401);
        }

        if (! $user->isActive()) {
            return response()->json([
                'message' => EnsureUserIsActive::INACTIVE_MESSAGE,
                'account_inactive' => true,
            ], 403);
        }

        $payload = $mobileAccessService->issueAccessCode(
            $user,
            $validated['device_alias'] ?? null,
            $validated['platform'] ?? null
        );

        return response()->json($payload);
    }

    public function revoke(Request $request, MobileAccessService $mobileAccessService): JsonResponse
    {
        $session = $request->attributes->get('mobileSession');

        if (! $session instanceof MobileDeviceSession) {
            return response()->json([
                'message' => 'Unauthorized.',
            ], 401);
        }

        $mobileAccessService->revokeSession($session);

        return response()->json([
            'success' => true,
        ]);
    }

    public function devices(Request $request, MobileAccessService $mobileAccessService): JsonResponse
    {
        $user = $request->attributes->get('mobileUser');
        $currentSession = $request->attributes->get('mobileSession');

        if (! $user instanceof User || ! $currentSession instanceof MobileDeviceSession) {
            return response()->json([
                'message' => 'Unauthorized.',
            ], 401);
        }

        return response()->json([
            'data' => $mobileAccessService->listDevices($user, $currentSession->id),
        ]);
    }

    public function updateProfile(Request $request): JsonResponse
    {
        $user = $request->attributes->get('mobileUser');

        if (! $user instanceof User) {
            return response()->json([
                'message' => 'Unauthorized.',
            ], 401);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $user->update([
            'name' => $validated['name'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Profil berhasil diperbarui.',
            'data' => [
                'name' => $user->name,
                'email' => $user->email,
            ],
        ]);
    }
}
