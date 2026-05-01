<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Event;
use App\Models\Registration;
use App\Models\Certificate;
use App\Models\SocialLink;

class AdminController extends Controller
{
    public function dashboard()
    {
        $eventsCount = Event::count();
        $registrationsCount = Registration::count();
        return view('admin.dashboard', compact('eventsCount', 'registrationsCount'));
    }

    public function index()
    {
        $events = Event::latest()->get();
        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $validated['is_free'] = $request->boolean('is_free');
        $validated['instagram_required'] = $request->boolean('instagram_required');
        $validated['price'] = $validated['is_free'] ? 0 : ($validated['price'] ?? 0);

        if ($request->hasFile('poster')) {
            $path = $request->file('poster')->store('posters', 'public');
            $validated['poster_path'] = $path;
        }

        Event::create($validated);

        return redirect()->route('admin.events.index')->with('success', 'Event created successfully.');
    }

    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $validated['is_free'] = $request->boolean('is_free');
        $validated['instagram_required'] = $request->boolean('instagram_required');
        $validated['price'] = $validated['is_free'] ? 0 : ($validated['price'] ?? 0);

        if ($request->hasFile('poster')) {
            $path = $request->file('poster')->store('posters', 'public');
            $validated['poster_path'] = $path;
        }

        $event->update($validated);

        return redirect()->route('admin.events.index')->with('success', 'Event updated successfully.');
    }

    public function destroy(Event $event)
    {
        $event->delete();
        return redirect()->route('admin.events.index')->with('success', 'Event deleted successfully.');
    }

    public function registrations()
    {
        $registrations = Registration::with('user', 'event', 'certificate')->latest()->get();
        return view('admin.registrations.index', compact('registrations'));
    }

    public function uploadCertificate(Request $request, Registration $registration)
    {
        $request->validate([
            'certificate' => 'required|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $path = $request->file('certificate')->store('certificates', 'public');

        if ($registration->certificate) {
            $registration->certificate->update(['file_path' => $path]);
        } else {
            Certificate::create([
                'registration_id' => $registration->id,
                'file_path' => $path,
                'uploaded_by' => auth()->id(),
            ]);
        }

        return back()->with('success', 'Certificate uploaded successfully.');
    }

    public function createSocialLink()
    {
        return view('admin.social_links.create');
    }
    
    // Social Links Methods
    public function socialLinksIndex()
    {
        $links = SocialLink::latest()->get();
        return view('admin.social_links.index', compact('links'));
    }

    public function socialLinksCreate()
    {
        return view('admin.social_links.create');
    }

    public function socialLinksStore(Request $request)
    {
        $validated = $request->validate([
            'platform' => 'required|string|max:50',
            'url' => 'required|url',
            'is_active' => 'boolean',
        ]);

        SocialLink::create($validated);
        return redirect()->route('admin.social-links.index')->with('success', 'Social link added.');
    }

    public function socialLinksEdit(SocialLink $social_link)
    {
        return view('admin.social_links.edit', compact('social_link'));
    }

    public function socialLinksUpdate(Request $request, SocialLink $social_link)
    {
        $validated = $request->validate([
            'platform' => 'required|string|max:50',
            'url' => 'required|url',
            'is_active' => 'boolean',
        ]);

        $social_link->update($validated);
        return redirect()->route('admin.social-links.index')->with('success', 'Social link updated.');
    }

    public function socialLinksDestroy(SocialLink $social_link)
    {
        $social_link->delete();
        return redirect()->route('admin.social-links.index')->with('success', 'Social link deleted.');
    }
}
