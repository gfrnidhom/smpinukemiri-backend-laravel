<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\AdministrationOfficer;
use App\Models\SchoolHeadmaster;
use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Guru dan Staf | SMP Islam Nurul Ulum Kemiri';

        $teacher = Teacher::all();
        $staff = AdministrationOfficer::all();

        $seo = [
            'title' => $title,
            'description' => 'Daftar Dewan Guru dan Tenaga Kependidikan profesional SMP Islam Nurul Ulum Kemiri yang berdedikasi membimbing prestasi dan akhlak siswa.',
            'keywords' => 'guru smp islam nurul ulum kemiri, staf tata usaha smp nu kemiri, pendidik bojonegoro',
            'breadcrumbs' => [
                ['name' => 'Beranda', 'url' => route('home-dashboard')],
                ['name' => 'Guru dan Staf'],
            ],
        ];

        return view('frontend.teacher.teacher-staff-view', compact([
            'title',
            'seo',
            'teacher',
            'staff'
        ]));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function headmaster($name = null)
    {
        $headmaster = $name
            ? SchoolHeadmaster::where('name', $name)->first() ?? SchoolHeadmaster::first()
            : SchoolHeadmaster::first();

        $hmName = $headmaster->name ?? 'Kepala Sekolah';
        $title = $hmName . ' — Kepala Sekolah | SMP Islam Nurul Ulum Kemiri';

        $hmImage = !empty($headmaster?->image)
            ? asset('storage/' . $headmaster->image)
            : asset('frontend/img/logo_smp.png');

        $seo = [
            'title' => $title,
            'description' => !empty($headmaster?->remarks)
                ? strip_tags($headmaster->remarks)
                : 'Profil resmi, kualifikasi pendidikan, dan sambutan Kepala Sekolah ' . $hmName . ' di SMP Islam Nurul Ulum Kemiri.',
            'keywords' => 'kepala sekolah smp islam nurul ulum kemiri, ' . strtolower($hmName) . ', pimpinan smp nu kemiri',
            'type' => 'profile',
            'image' => $hmImage,
            'image_alt' => 'Kepala Sekolah ' . $hmName,
            'webpage_type' => 'ProfilePage',
            'breadcrumbs' => [
                ['name' => 'Beranda', 'url' => route('home-dashboard')],
                ['name' => 'Kepala Sekolah'],
            ],
            'schema' => $headmaster ? [
                '@type' => 'Person',
                'name' => $headmaster->name,
                'jobTitle' => $headmaster->position ?: 'Kepala Sekolah',
                'image' => $hmImage,
                'worksFor' => ['@id' => rtrim(url('/'), '/') . '/#organization'],
            ] : null,
        ];

        return view('frontend.teacher.headmaster-view', compact([
            'title',
            'seo',
            'headmaster',
        ]));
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
