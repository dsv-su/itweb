<?php

namespace App\Http\Controllers;

use App\Services\Daisy\DaisyApi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function test(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_if($user === null, 401);

        $userid = trim((string) $user->userid);
        if ($userid === '') {
            return response()->json(['message' => 'Your account has no user ID.'], 422);
        }

        $unit = app(DaisyApi::class)->getDaisyEmployeeUnitName($userid);
        if ($unit === null) {
            return response()->json(['message' => 'No unit was found for this user in Daisy.'], 404);
        }

        $user->unit = $unit;
        if ($user->isDirty('unit') && !$user->save()) {
            return response()->json(['message' => 'The unit could not be saved.'], 500);
        }

        return response()->json(['unit' => $unit]);
    }
}
