<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;

class ContactMessageController extends Controller
{
    public function store(StoreContactMessageRequest $request): JsonResponse
    {
        $successMessage = 'Brief kamu sudah kami terima! Tim PlayOn akan menghubungi kamu maksimal dalam 24 jam.';

        if ($request->filled('website')) {
            return response()->json([
                'ok' => true,
                'message' => $successMessage,
            ]);
        }

        $validated = $request->validated();

        $contactMessage = ContactMessage::create([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'phone' => isset($validated['phone']) && trim($validated['phone']) !== '' ? trim($validated['phone']) : null,
            'company' => isset($validated['company']) && trim($validated['company']) !== '' ? trim($validated['company']) : null,
            'services' => $validated['services'] ?? [],
            'event_scale' => $validated['eventScale'] ?? $validated['event_scale'] ?? null,
            'location' => isset($validated['location']) && trim($validated['location']) !== '' ? trim($validated['location']) : null,
            'message' => trim($validated['message']),
            'status' => 'new',
        ]);

        return response()->json([
            'ok' => true,
            'message' => $successMessage,
            'data' => [
                'id' => $contactMessage->id,
            ],
        ], 201);
    }
}
