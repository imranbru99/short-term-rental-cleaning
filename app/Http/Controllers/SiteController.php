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

        return back()->with('success', 'Thanks! Turnnest will follow up within one business day.');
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
            'same-day-turnover' => [
                'title' => 'Same-Day Turnover',
                'summary' => 'Full reset between guests with photo checklist confirmation.',
                'body' => 'Turnnest times turns to your calendar, resets beds and baths, and uploads photos before the next check-in.',
                'image' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1600&q=80',
            ],
            'deep-clean' => [
                'title' => 'Deep Clean',
                'summary' => 'Seasonal or problem-unit deep cleans beyond standard turns.',
                'body' => 'Deep cleans tackle ovens, grout, and high dust zones hosts notice in reviews.',
                'image' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=1600&q=80',
            ],
            'linen-swap' => [
                'title' => 'Linen Swap',
                'summary' => 'Fresh sheet and towel sets with inventory notes per unit.',
                'body' => 'Linen jobs track par levels so hosts are not surprised mid-weekend.',
                'image' => 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&w=1600&q=80',
            ],
            'mid-stay-refresh' => [
                'title' => 'Mid-Stay Refresh',
                'summary' => 'Trash, towels, and light tidy for longer stays.',
                'body' => 'Mid-stay refreshes keep multi-night guests comfortable without a full turnover.',
                'image' => 'https://images.unsplash.com/photo-1560448204-61dc36dc98c8?auto=format&fit=crop&w=1600&q=80',
            ],
            'owner-quality-check' => [
                'title' => 'Owner Quality Check',
                'summary' => 'Owner-requested walkthrough photos between bookings.',
                'body' => 'Quality checks catch maintenance issues before they become reviews.',
                'image' => 'https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=1600&q=80',
            ],
            'offsite-laundry' => [
                'title' => 'Offsite Laundry',
                'summary' => 'Wash-and-fold when in-unit laundry is down or overloaded.',
                'body' => 'Offsite laundry keeps turns moving when machines fail.',
                'image' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
