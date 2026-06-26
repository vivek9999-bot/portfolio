<?php

namespace App\Http\Controllers;

use App\Mail\ContactNotification;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:150',
            'subject' => 'nullable|string|max:200',
            'budget'  => 'nullable|string|max:50',
            'message' => 'required|string|min:10|max:3000',
        ]);

        // 1. Save to database
        $contactMessage = ContactMessage::create($validated);

        // 2. Send email notification to portfolio owner
        try {
            Mail::to(config('portfolio.owner_email'))
                ->send(new ContactNotification($contactMessage));
        } catch (\Exception $e) {
            Log::error('Contact email failed: ' . $e->getMessage());
        }

        return redirect()->route('contact')->with('success', true);
    }
}
