<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Tentang Kami | SMP Islam Nurul Ulum Kemiri';
        $seo = [
            'title' => $title,
            'description' => 'Mengenal lebih dekat SMP Islam Nurul Ulum Kemiri — visi pendidikan, program unggulan, ekstrakurikuler, dan nilai utama sekolah kami di Malo, Bojonegoro.',
            'keywords' => 'tentang smp islam nurul ulum kemiri, program ekstrakurikuler smp nu kemiri, sekolah islam malo bojonegoro',
            'webpage_type' => 'AboutPage',
            'breadcrumbs' => [
                ['name' => 'Beranda', 'url' => route('home-dashboard')],
                ['name' => 'Tentang Kami'],
            ],
        ];

        $programs = Program::all();
        $testimonials = Testimonial::all();
        return view('frontend.abouts.about-view', compact([
            'title',
            'seo',
            'programs',
            'testimonials'
        ]));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function visionandmission()
    {
        $title = 'Visi dan Misi | SMP Islam Nurul Ulum Kemiri';
        $seo = [
            'title' => $title,
            'description' => 'Visi dan Misi SMP Islam Nurul Ulum Kemiri dalam mencetak generasi yang beriman, berilmu, cerdas, terampil, mandiri, dan berwawasan global.',
            'keywords' => 'visi misi smp islam nurul ulum kemiri, tujuan pendidikan smp nu kemiri, sekolah islam bojonegoro',
            'breadcrumbs' => [
                ['name' => 'Beranda', 'url' => route('home-dashboard')],
                ['name' => 'Visi dan Misi'],
            ],
        ];

        return view('frontend.abouts.vision-mission-view', compact([
            'title',
            'seo',
        ]));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function profileSchool()
    {
        $title = 'Profil & Sejarah Sekolah | SMP Islam Nurul Ulum Kemiri';
        $seo = [
            'title' => $title,
            'description' => 'Identitas lembaga, sejarah pendirian, alamat lengkap, dan komitmen layanan pendidikan SMP Islam Nurul Ulum Kemiri, Kec. Malo, Kab. Bojonegoro.',
            'keywords' => 'profil smp islam nurul ulum kemiri, sejarah smp nu kemiri, identitas sekolah bojonegoro',
            'webpage_type' => 'AboutPage',
            'breadcrumbs' => [
                ['name' => 'Beranda', 'url' => route('home-dashboard')],
                ['name' => 'Profil Sekolah'],
            ],
        ];

        return view('frontend.abouts.school-profile-view', compact([
            'title',
            'seo',
        ]));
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
