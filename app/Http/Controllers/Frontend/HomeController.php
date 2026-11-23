<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Classes;
use App\Models\Event;
use App\Models\Partner;
use App\Models\Post;
use App\Models\Program;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'SMP Islam Nurul Ulum Kemiri — Pendidikan Berkualitas & Berakhlakul Karimah';

        $programs = Program::all();
        $partners = Partner::all();
        $blogs = Post::where('status', 'published')->limit(6)->latest()->get();
        $events = Event::all();
        $testimonials = Testimonial::all();
        $teachers = Teacher::limit(8)->get();

        $totalTeachers = Teacher::count();
        $totalStudents = Student::count();
        $totalClasses = Classes::count();
        $totalExtra = Program::count();

        $seo = [
            'title' => $title,
            'description' => 'Website resmi SMP Islam Nurul Ulum Kemiri, Kec. Malo, Kab. Bojonegoro. Memadukan pendidikan akademik nasional, pembinaan akhlakul karimah, ekstrakurikuler unggulan, dan portal PPDB online.',
            'keywords' => 'smp islam nurul ulum kemiri, smp nu kemiri, sekolah islam bojonegoro, smp malo bojonegoro, ppdb smp islam nurul ulum, pendidikan menengah islam',
            'type' => 'website',
            'image_alt' => 'Kampus SMP Islam Nurul Ulum Kemiri',
            'breadcrumbs' => [
                ['name' => 'Beranda', 'url' => route('home-dashboard')],
            ],
        ];

        $seo = [
            'title' => $title,
            'description' => 'Website resmi SMP Islam Nurul Ulum Kemiri, Kec. Malo, Kab. Bojonegoro. Memadukan pendidikan akademik nasional, pembinaan akhlakul karimah, ekstrakurikuler unggulan, dan portal PPDB online.',
            'keywords' => 'smp islam nurul ulum kemiri, smp nu kemiri, sekolah islam bojonegoro, smp malo bojonegoro, ppdb smp islam nurul ulum, pendidikan menengah islam',
            'type' => 'website',
            'image_alt' => 'Kampus SMP Islam Nurul Ulum Kemiri',
            'breadcrumbs' => [
                ['name' => 'Beranda', 'url' => route('home-dashboard')],
            ],
        ];

        return view('frontend.home-view.index', compact([
            'title',
            'seo',
            'blogs',
            'programs',
            'partners',
            'testimonials',
            'events',
            'teachers',
            'totalTeachers',
            'totalStudents',
            'totalClasses',
            'totalExtra',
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
    public function show(string $id)
    {
        //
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
