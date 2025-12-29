<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail; // <- Add this
use App\Mail\ContactReplyMail; 

class ContactController extends Controller
{
    // Spam detection function
    private function isSpam(Request $request)
    {
        $message = $request->message;

        // 1. Spammy keywords
        $keywords = ['buy now', 'free', 'click here', 'visit', 'offer', 'lottery', 'win'];
        foreach ($keywords as $word) {
            if (stripos($message, $word) !== false) return true;
        }

        // 2. Links
        if (preg_match('/https?:\/\/\S+/i', $message)) return true;

        // 3. Excessive capitals
        $capsCount = preg_match_all('/[A-Z]/', $message);
        if ($capsCount > strlen($message) * 0.6) return true;

        // 4. Excessive symbols
        if (preg_match_all('/[!@#$%^&*()_+=\[\]{};:"|,.<>?~]/', $message) > 10) return true;

        return false; // Not spam
    }

    // Store new message
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'subject' => 'required',
            'message' => 'required',
        ]);

        $isSpam = $this->isSpam($request);

        Contact::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'subject' => $request->subject,
            'message' => $request->message,
            'is_spam' => $isSpam, // store spam flag
        ]);

        $msg = $isSpam ? 'Message flagged as spam.' : 'Message sent successfully!';
        return back()->with('success', $msg);
    }

    // List messages
    public function index()
    {
        $messages = Contact::latest()->get();
        return view('admin.contact', compact('messages'));
    }

    // Delete message
    public function destroy($id)
    {
        Contact::findOrFail($id)->delete();
        return back()->with('success', 'Message deleted successfully.');
    }

    // Reply to message
 public function reply(Request $request, $id)
{
    $request->validate([
        'reply' => 'required|string',
    ]);

    $message = Contact::findOrFail($id);

    Mail::to($message->email)->send(
        new ContactReplyMail($request->reply, $message->name, $message->subject)
    );

    return back()->with('success', 'Reply sent successfully.');
}

}
