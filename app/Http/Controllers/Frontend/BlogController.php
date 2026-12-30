<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $title = $search !== ''
            ? 'Pencarian: ' . $search . ' | Berita SMP Islam Nurul Ulum Kemiri'
            : 'Berita & Artikel Terbaru | SMP Islam Nurul Ulum Kemiri';

        $categories = Category::all();

        $blogs = Post::where('status', 'published')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%');
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $seo = [
            'title' => $title,
            'description' => 'Berita terbaru, pengumuman resmi, artikel pendidikan, dan prestasi siswa SMP Islam Nurul Ulum Kemiri, Malo, Bojonegoro.',
            'keywords' => 'berita smp islam nurul ulum kemiri, artikel pendidikan, prestasi siswa bojonegoro, pengumuman sekolah',
            'webpage_type' => 'CollectionPage',
            'robots' => $search !== '' ? 'noindex, follow' : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
            'prev_url' => $blogs->previousPageUrl(),
            'next_url' => $blogs->nextPageUrl(),
            'breadcrumbs' => [
                ['name' => 'Beranda', 'url' => route('home-dashboard')],
                ['name' => 'Berita'],
            ],
        ];

        return view('frontend.blogs.blog-view', compact([
            'title',
            'seo',
            'blogs',
            'categories',
            'search',
        ]));
    }


    public function sendComment(Request $request, $slug)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:150',
            'description' => 'required|string|max:2000',
        ]);

        $blogs = Post::where('slug', $slug)->where('status', 'published')->firstOrFail();

        Comment::create([
            'post_id' => $blogs->id,
            'name' => strip_tags($validated['name']),
            'email' => $validated['email'],
            'description' => strip_tags($validated['description']),
            'status' => 'pending',
        ]);

        Alert::success('Sukses', 'Komentar berhasil dikirim dan menunggu moderasi.');

        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $slug)
    {
        $blog = Post::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $blogImageUrl = \Illuminate\Support\Str::startsWith((string) $blog->image, ['http://', 'https://'])
            ? $blog->image
            : asset('storage/' . $blog->image);

        $blogs = [
            'slug' => $blog->slug,
            'title' => $blog->title,
            'description' => $blog->description,
            'image' => $blogImageUrl,
            'created_at' => $blog->created_at,
            'updated_at' => $blog->updated_at,
            'url' => url()->current(),
        ];

        $author = $blog->author ? $blog->author->toArray() : [];
        $authorName = $author['name'] ?? 'SMP Islam Nurul Ulum Kemiri';
        $categoryName = optional($blog->categories)->name ?? 'Berita Sekolah';
        $title = $blog->title . ' | SMP Islam Nurul Ulum Kemiri';
        $categories = Category::all();

        $comments = Comment::where('post_id', $blog->id)->where('status', 'approved')->get();

        $relatedPosts = Post::where('status', 'published')
            ->where('category_id', $blog->category_id)
            ->where('id', '!=', $blog->id)
            ->latest()
            ->take(5)
            ->get();

        $publishedIso = optional($blog->created_at)->toAtomString();
        $modifiedIso = optional($blog->updated_at ?? $blog->created_at)->toAtomString();
        $siteUrl = rtrim(url('/'), '/');
        $canonicalUrl = route('blogs-detail', $blog->slug);

        $seo = [
            'title' => $title,
            'description' => strip_tags((string) $blog->description),
            'keywords' => 'smp islam nurul ulum kemiri, ' . strtolower($categoryName) . ', ' . strtolower($blog->title),
            'author' => $authorName,
            'type' => 'article',
            'canonical' => $canonicalUrl,
            'image' => $blogImageUrl,
            'image_alt' => $blog->title,
            'published_time' => $publishedIso,
            'modified_time' => $modifiedIso,
            'section' => $categoryName,
            'breadcrumbs' => [
                ['name' => 'Beranda', 'url' => route('home-dashboard')],
                ['name' => 'Berita', 'url' => route('blogs')],
                ['name' => $blog->title],
            ],
            'schema' => [
                '@type' => 'NewsArticle',
                'headline' => \Illuminate\Support\Str::limit($blog->title, 110, ''),
                'description' => \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags((string) $blog->description))), 160),
                'image' => [$blogImageUrl],
                'datePublished' => $publishedIso,
                'dateModified' => $modifiedIso,
                'articleSection' => $categoryName,
                'inLanguage' => 'id-ID',
                'author' => [
                    '@type' => 'Person',
                    'name' => $authorName,
                ],
                'publisher' => ['@id' => $siteUrl . '/#organization'],
                'mainEntityOfPage' => ['@id' => $canonicalUrl . '#webpage'],
            ],
        ];

        return view('frontend.blogs.blog-detail', compact([
            'title',
            'seo',
            'blogs',
            'author',
            'categories',
            'relatedPosts',
            'comments'
        ]));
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
