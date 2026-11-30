<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationResource;
use App\Models\Notification;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class NotificationController extends Controller
{
    public function __construct(private NotificationService $notifications)
    {
    }

    // GET /api/notifications
    public function index(Request $request)
    {
        return NotificationResource::collection($this->notifications->pourUtilisateur($request->user()));
    }

    // POST /api/notifications/{notification}/lue
    public function marquerLue(Notification $notification)
    {
        Gate::authorize('marquerLue', $notification);

        return NotificationResource::make($this->notifications->marquerLue($notification));
    }
}