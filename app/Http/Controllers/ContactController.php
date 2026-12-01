
<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\Message;

class ContactController extends Controller
{
    public function store(StoreContactMessageRequest $request)
    {
        // Save the validated contact form information.
        Message::create($request->validated());

        // Redirect back to the contact page with a success message.
        return redirect()->route('contact')
            ->with('success', 'Your message has been sent successfully.');
    }
}
