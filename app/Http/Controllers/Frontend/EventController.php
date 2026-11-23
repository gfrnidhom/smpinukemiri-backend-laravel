<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Agenda & Event Sekolah | SMP Islam Nurul Ulum Kemiri';

        $events = Event::latest()->paginate(9);

        $seo = [
            'title' => $title,
            'description' => 'Kalender kegiatan, acara keagamaan, lomba akademik, dan dokumentasi event resmi di SMP Islam Nurul Ulum Kemiri.',
            'keywords' => 'agenda smp islam nurul ulum kemiri, event sekolah bojonegoro, kegiatan siswa smp nu kemiri',
            'webpage_type' => 'CollectionPage',
            'prev_url' => $events->previousPageUrl(),
            'next_url' => $events->nextPageUrl(),
            'breadcrumbs' => [
                ['name' => 'Beranda', 'url' => route('home-dashboard')],
                ['name' => 'Event'],
            ],
        ];

        return view('frontend.events.event-view', compact([
            'title',
            'seo',
            'events',
        ]));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();
        $title = $event->event_name . ' | Event SMP Islam Nurul Ulum Kemiri';
        $recentEvents = Event::latest()->where('id', '!=', $event->id)->take(5)->get();

        $eventImage = !empty($event->image)
            ? (\Illuminate\Support\Str::startsWith($event->image, ['http://', 'https://']) ? $event->image : asset('storage/' . $event->image))
            : asset('frontend/img/hero-campus-apple.jpg');

        $startDate = \Illuminate\Support\Carbon::parse($event->start_date ?? $event->created_at)->toAtomString();
        $endDate = \Illuminate\Support\Carbon::parse($event->end_date ?? $event->start_date ?? $event->created_at)->toAtomString();
        $canonicalUrl = route('events-detail', $event->slug);
        $siteUrl = rtrim(url('/'), '/');

        $seo = [
            'title' => $title,
            'description' => strip_tags((string) $event->description) ?: 'Informasi jadwal dan detail kegiatan ' . $event->event_name . ' di SMP Islam Nurul Ulum Kemiri.',
            'keywords' => 'event smp islam nurul ulum kemiri, ' . strtolower($event->event_name) . ', kegiatan sekolah bojonegoro',
            'type' => 'article',
            'canonical' => $canonicalUrl,
            'image' => $eventImage,
            'image_alt' => $event->event_name,
            'breadcrumbs' => [
                ['name' => 'Beranda', 'url' => route('home-dashboard')],
                ['name' => 'Event', 'url' => route('events')],
                ['name' => $event->event_name],
            ],
            'schema' => [
                '@type' => 'Event',
                'name' => $event->event_name,
                'description' => \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $event->description))), 220),
                'image' => [$eventImage],
                'startDate' => $startDate,
                'endDate' => $endDate,
                'eventStatus' => 'https://schema.org/EventScheduled',
                'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
                'location' => [
                    '@type' => 'Place',
                    'name' => 'SMP Islam Nurul Ulum Kemiri',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => 'Jl. Desa Kemiri No. 100, Kemiri, Kec. Malo',
                        'addressLocality' => 'Bojonegoro',
                        'addressRegion' => 'Jawa Timur',
                        'addressCountry' => 'ID',
                    ],
                ],
                'organizer' => ['@id' => $siteUrl . '/#organization'],
            ],
        ];

        return view('frontend.events.event-detail', compact('event', 'title', 'seo', 'recentEvents'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
