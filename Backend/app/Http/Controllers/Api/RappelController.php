<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Rappel;
use App\Services\TraitementService;
use Illuminate\Support\Facades\Gate;

class RappelController extends Controller
{
    public function __construct(private TraitementService $traitements)
    {
    }

    // POST /api/rappels/{rappel}/declencher
    public function declencher(Rappel $rappel)
    {
        Gate::authorize('declencher', $rappel);

        $notification = $this->traitements->declencher($rappel);

        return response()->json([
            'message' => 'Rappel envoyé.',
            'notification_id' => $notification->id,
        ]);
    }
}