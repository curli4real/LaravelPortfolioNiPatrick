<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\ContactMessage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

class PortfolioController extends Controller
{
    public function index()
    {
        $projects = Project::orderBy('published_at', 'desc')->take(6)->get();

        $profile = [
            'name' => 'Patrick Barnaja',
            'title' => 'Back-end Web Developer',
            'email' => 'pbarnaja@gmail.com',
            'phone' => '+639074562134',
            'location' => 'Manila, Philippines',
            'bio' => 'Passionate web developer focused on building reliable backend systems with Laravel and clean APIs.',
            'profile_image' => '/images/patrick.jpg',
            'skills' => ['Laravel', 'PHP', 'JavaScript', 'HTML5', 'CSS3'],
        ];

        return view('portfolio.index', compact('projects', 'profile'));
    }

    public function about()
    {
        $profile = [
            'name' => 'Patrick Barnaja',
            'title' => 'Back-end Web Developer',
            'email' => 'pbarnaja@gmail.com',
            'phone' => '+639074562134',
            'location' => 'Manila, Philippines',
            'bio' => 'Passionate web developer focused on building reliable backend systems with Laravel and clean APIs.',
            'profile_image' => '/images/patrick.jpg',
            'skills' => ['Laravel', 'PHP', 'JavaScript', 'HTML5', 'CSS3'],
        ];

        return view('portfolio.about', compact('profile'));
    }

    public function projects()
    {
        $projects = Project::orderBy('published_at', 'desc')->paginate(9);
        return view('portfolio.projects', compact('projects'));
    }

    public function showProject($slug)
    {
        $project = Project::where('slug', $slug)->firstOrFail();
        return view('portfolio.show', compact('project'));
    }

    public function contactForm()
    {
        return view('portfolio.contact');
    }

    public function submitContact(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:191',
            'email' => 'required|email|max:191',
            'subject' => 'nullable|string|max:191',
            'message' => 'required|string|max:5000',
        ]);

        $data['ip_address'] = $request->ip();
        $message = ContactMessage::create($data);

        try {
            Mail::raw(
                'New contact message from ' . $message->name . "\n\n" . $message->message,
                function ($m) use ($message) {
                    $m->to(config('mail.from.address'))
                      ->subject('New contact message: ' . $message->subject);
                }
            );
        } catch (\Exception $e) {
            // Continue even if mail fails
        }

        return redirect()->back()->with('success', 'Thanks! Your message was sent.');
    }
}
