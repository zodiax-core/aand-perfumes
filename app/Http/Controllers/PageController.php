<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function show(string $slug)
    {
        $page = Page::where('slug', $slug)->first();
        if (!$page) {
            abort(404);
        }

        $pageTitle = strip_tags(html_entity_decode($page->title));
        return view('page', compact('page', 'pageTitle'));
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:30'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $clean = fn (string $v): string => trim(strip_tags(str_replace("\0", '', $v)));

        ContactMessage::create([
            'name' => $clean($validated['name']),
            'email' => $clean($validated['email']),
            'phone' => $clean((string) ($validated['phone'] ?? '')) ?: null,
            'message' => $clean($validated['message']),
            'is_read' => false,
            'created_at' => now(),
        ]);

        return redirect()->route('page.show', 'contact-us')->with('sent', true);
    }
}
