<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\EnrollmentPeriod;
use App\Models\Event;
use App\Models\Post;
use App\Models\SchoolHeadmaster;
use App\Models\Teacher;
use Illuminate\Support\Carbon;

class SitemapController extends Controller
{
    public function index()
    {
        $blogs = Post::where('status', 'published')
            ->whereNotNull('slug')
            ->latest('updated_at')
            ->get(['slug', 'title', 'image', 'created_at', 'updated_at']);

        $events = Event::whereNotNull('slug')
            ->latest('updated_at')
            ->get(['slug', 'event_name', 'image', 'created_at', 'updated_at']);

        $headmaster = SchoolHeadmaster::first(['name', 'image', 'updated_at', 'created_at']);

        $latestBlogDate = optional($blogs->first())->updated_at
            ?? optional($blogs->first())->created_at
            ?? now();

        $latestEventDate = optional($events->first())->updated_at
            ?? optional($events->first())->created_at
            ?? now();

        $latestTeacherDate = Teacher::max('updated_at') ?? now();
        $latestPpdbDate = EnrollmentPeriod::max('updated_at') ?? now();

        $latestOverall = collect([
            Carbon::parse($latestBlogDate),
            Carbon::parse($latestEventDate),
            Carbon::parse($latestPpdbDate),
        ])->max() ?? now();

        return response()
            ->view('frontend.sitemap', [
                'blogs' => $blogs,
                'events' => $events,
                'headmaster' => $headmaster,
                'latestOverall' => Carbon::parse($latestOverall),
                'latestBlogDate' => Carbon::parse($latestBlogDate),
                'latestEventDate' => Carbon::parse($latestEventDate),
                'latestTeacherDate' => Carbon::parse($latestTeacherDate),
                'latestPpdbDate' => Carbon::parse($latestPpdbDate),
            ])
            ->header('Content-Type', 'application/xml; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=3600')
            ->header('X-Robots-Tag', 'noindex, follow');
    }

    public function robots()
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            '',
            '# Private, Admin & Auth Routes',
            'Disallow: /admin',
            'Disallow: /admin/',
            'Disallow: /login',
            'Disallow: /register',
            'Disallow: /logout',
            'Disallow: /postLogin',
            'Disallow: /postRegister',
            'Disallow: /ppdb/registration',
            'Disallow: /ppdb/registrationProcess',
            'Disallow: /ppdb/showRegistrationResult',
            'Disallow: /ppdb/showResumeRegistration',
            'Disallow: /download-student-files',
            'Disallow: /livewire/',
            '',
            'Sitemap: ' . route('sitemap'),
        ];

        return response(implode("\n", $lines) . "\n", 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=86400');
    }
}
