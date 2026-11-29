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

        return back()->with('success', 'Thanks! Larkwing will follow up within one business day.');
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
            'pediatric-ed-pathway' => [
                'title' => 'Pediatric ED Pathway',
                'summary' => 'Triage-to-bed pathways with acuity notes.',
                'body' => 'Larkwing logs ESI and family contact on the ED job.',
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85f82e?auto=format&fit=crop&w=1600&q=80',
            ],
            'inpatient-admission' => [
                'title' => 'Inpatient Admission',
                'summary' => 'Ward admissions with bed boards.',
                'body' => 'Admission jobs attach acuity and attending notes.',
                'image' => 'https://images.unsplash.com/photo-1584467735871-8e8578274891?auto=format&fit=crop&w=1600&q=80',
            ],
            'specialty-or-coord' => [
                'title' => 'Specialty OR Coord',
                'summary' => 'Pediatric surgery blocks with clearance labs.',
                'body' => 'OR cases publish NPO and consent windows.',
                'image' => 'https://images.unsplash.com/photo-1527613426602-eca45ddb3a3b?auto=format&fit=crop&w=1600&q=80',
            ],
            'respiratory-care' => [
                'title' => 'Respiratory Care',
                'summary' => 'Neb and vent support pathways.',
                'body' => 'Respiratory slots store device inventory on the file.',
                'image' => 'https://images.unsplash.com/photo-1516302752625-fcc3c50ae61f?auto=format&fit=crop&w=1600&q=80',
            ],
            'family-liaison-update' => [
                'title' => 'Family Liaison Update',
                'summary' => 'Scheduled status huddles for caregivers.',
                'body' => 'Liaison visits publish next-update times.',
                'image' => 'https://images.unsplash.com/photo-1543286386-713bdd548da4?auto=format&fit=crop&w=1600&q=80',
            ],
            'discharge-planning' => [
                'title' => 'Discharge Planning',
                'summary' => 'Home meds, follow-ups, and transport notes.',
                'body' => 'Discharge jobs attach script and appointment boards.',
                'image' => 'https://images.unsplash.com/photo-1666214280557-f1b502b0c4f1?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
