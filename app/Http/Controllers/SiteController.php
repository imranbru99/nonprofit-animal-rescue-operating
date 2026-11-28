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

        return back()->with('success', 'Thanks! Harborpack will follow up within one business day.');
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
            'animal-intake' => [
                'title' => 'Animal Intake',
                'summary' => 'Documented intake with photos, medical notes, and temperament sketches.',
                'body' => 'Harborpack logs every intake so fosters and adopters inherit accurate context instead of rumor.',
                'image' => 'https://images.unsplash.com/photo-1548686304-89d188a8000c?auto=format&fit=crop&w=1600&q=80',
            ],
            'foster-placement' => [
                'title' => 'Foster Placement',
                'summary' => 'Matching animals to foster homes with supply kits and check-ins.',
                'body' => 'Foster placements include emergency contacts and scheduled progress notes.',
                'image' => 'https://images.unsplash.com/photo-1601758174114-e711c0cbaa69?auto=format&fit=crop&w=1600&q=80',
            ],
            'adoption-match' => [
                'title' => 'Adoption Match',
                'summary' => 'Counseling-led matches with trial periods when appropriate.',
                'body' => 'Adoption matches prioritize lifestyle fit and known behavior notes over impulse weekends.',
                'image' => 'https://images.unsplash.com/photo-1415369629372-26f2fe60c467?auto=format&fit=crop&w=1600&q=80',
            ],
            'medical-hold' => [
                'title' => 'Medical Hold Coordination',
                'summary' => 'Surgery, quarantine, and recovery scheduling before public listing.',
                'body' => 'Medical holds keep animals off the adoption floor until clinicians clear them.',
                'image' => 'https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?auto=format&fit=crop&w=1600&q=80',
            ],
            'spay-neuter-voucher' => [
                'title' => 'Spay/Neuter Voucher',
                'summary' => 'Community vouchers coordinated with partner clinics.',
                'body' => 'Voucher programs track redemptions so community funds are accountable.',
                'image' => 'https://images.unsplash.com/photo-1450778869180-41d0601e046e?auto=format&fit=crop&w=1600&q=80',
            ],
            'donor-stewardship' => [
                'title' => 'Donor Stewardship',
                'summary' => 'Receipts, impact notes, and restricted-fund tracking.',
                'body' => 'Donor stewardship ties gifts to care days and medical holds visible in the ERP.',
                'image' => 'https://images.unsplash.com/photo-1544568100-847a948585b9?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
