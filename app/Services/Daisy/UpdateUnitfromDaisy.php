<?php

namespace App\Services\Daisy;

use Illuminate\Http\Request;

class UpdateUnitfromDaisy
{
    public function dsvUnit(Request $request): void
    {
        $user = $request->user();
        abort_if($user === null, 401);

        $userid = trim((string) $user->userid);
        if ($userid === '') {
            return;
        }

        $unit = app(DaisyApi::class)->getDaisyEmployeeUnitName($userid);
        if ($unit === null) {
            return;
        }

        $user->unit = $unit;
        if ($user->isDirty('unit') && !$user->save()) {
            abort(500, 'The unit could not be saved.');
        }
    }
}
