<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Velvetcoil will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'cosmetology-diploma' => [
                'title' => 'Cosmetology Diploma',
                'summary' => 'Full program covering hair, skin, and nails with clinic floor rotations.',
                'body' => 'Velvetcoil sequences theory blocks and guest services so clock hours stay audit-ready.',
                'image' => 'https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&w=1600&q=80',
            ],
            'esthetics-track' => [
                'title' => 'Esthetics Track',
                'summary' => 'Facials, skin analysis, and spa-service practice with product inventory.',
                'body' => 'Esthetics enrollments track station kits and treatment menus for clinic days.',
                'image' => 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=1600&q=80',
            ],
            'nail-tech-program' => [
                'title' => 'Nail Tech Program',
                'summary' => 'Manicure, pedicure, and enhancement training with sanitation drills.',
                'body' => 'Nail tech hours include tool sterilization logs tied to the student job.',
                'image' => 'https://images.unsplash.com/photo-1487412947147-5cebf100ffc2?auto=format&fit=crop&w=1600&q=80',
            ],
            'board-exam-coaching' => [
                'title' => 'Board Exam Coaching',
                'summary' => 'Practical and written board prep with timed station runs.',
                'body' => 'Coaching sessions score practicals so weak skills get targeted practice.',
                'image' => 'https://images.unsplash.com/photo-1595476108010-b4d1f102b1b1?auto=format&fit=crop&w=1600&q=80',
            ],
            'student-clinic-service' => [
                'title' => 'Student Clinic Service',
                'summary' => 'Supervised guest services that build portfolio hours.',
                'body' => 'Clinic appointments book guests while students log service outcomes.',
                'image' => 'https://images.unsplash.com/photo-1516975080664-ed2fc6a32937?auto=format&fit=crop&w=1600&q=80',
            ],
            'ce-workshop' => [
                'title' => 'CE Workshop',
                'summary' => 'Short continuing education workshops for licensed professionals.',
                'body' => 'CE seats track credits and product demos without cluttering diploma cohorts.',
                'image' => 'https://images.unsplash.com/photo-1522335789203-aabd92fc6283?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
