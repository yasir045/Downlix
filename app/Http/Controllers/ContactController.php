<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // Validate the input
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'subject' => 'required',
            'message' => 'required',
        ]);

        // Save to DB
        Contact::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        return back()->with('success', 'Message sent successfully!');
    }

     public function index()
    {
        $messages = Contact::latest()->get();
        return view('admin.contact', compact('messages'));
    }

    public function destroy($id)
    {
        Contact::findOrFail($id)->delete();
        return back()->with('success', 'Message deleted successfully.');
    }

    public function reply(Request $request, $id)
{
    $request->validate([
        'reply' => 'required|string',
    ]);

    $message = Contact::findOrFail($id);

    // Example email send (configure Mail before use)
    // Mail::to($message->email)->send(new ContactReplyMail($request->reply));

    return back()->with('success', 'Reply sent successfully (mocked).');
}

}
