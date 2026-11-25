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

        return back()->with('success', 'Thanks! SierraCast will follow up within one business day.');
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
            'traditional-three-coat' => [
                'title' => 'Traditional 3-Coat Stucco',
                'summary' => 'Scratch, brown, and finish coats over paper and metal lath — the gold standard for Arizona façades.',
                'body' => 'SierraCast builds traditional cementitious stucco with correct weep screeds, control joints, and curing. Ideal for new construction and full re-clads where mass, fire resistance, and long service life matter.',
                'image' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=1600&q=80',
            ],
            'acrylic-finish-systems' => [
                'title' => 'Acrylic Finish Systems',
                'summary' => 'Flexible color coats that handle desert temperature swings without crazing.',
                'body' => 'Acrylic finishes deliver color range and elasticity over approved base coats. We match textures to surrounding elevations and specify breathable systems that shed monsoon moisture without trapping vapor.',
                'image' => 'https://images.unsplash.com/photo-1600566753086-00fbc71ff6df?auto=format&fit=crop&w=1600&q=80',
            ],
            'stucco-repair-remediation' => [
                'title' => 'Stucco Repair & Remediation',
                'summary' => 'Crack stitching, water intrusion fixes, and texture-matched patches that disappear.',
                'body' => 'Most cracks are symptoms. We diagnose substrate movement, flashing failures, and irrigation splash-back before repairing. Patches are keyed, reinforced, and finished to match existing sand and dash textures.',
                'image' => 'https://images.unsplash.com/photo-1600047509807-ba8f99d2b3d9?auto=format&fit=crop&w=1600&q=80',
            ],
            'color-coat-recolor' => [
                'title' => 'Color Coat & Recolor',
                'summary' => 'Refresh faded elevations with breathable color coats instead of film-forming paint.',
                'body' => 'Arizona UV fades cement finishes unevenly. SierraCast applies mineral or acrylic color coats designed for stucco — not house paint that traps moisture. We sample walls in morning and afternoon light before committing.',
                'image' => 'https://images.unsplash.com/photo-1613490493576-7fde63acd811?auto=format&fit=crop&w=1600&q=80',
            ],
            'new-construction-stucco' => [
                'title' => 'New Construction Stucco',
                'summary' => 'Builder and custom-home packages sequenced with framers, roofers, and window crews.',
                'body' => 'We stage paper and lath after rough openings are set, coordinate control joints with architectural elevations, and protect finished planes through punch-list. Production schedules stay honest — no overnight miracle coats.',
                'image' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1600&q=80',
            ],
            'architectural-accents' => [
                'title' => 'Architectural Accents',
                'summary' => 'Foam shapes, bands, quoins, and window surrounds finished integral with the wall system.',
                'body' => 'Accent packages elevate elevations when detailed correctly. We mesh, base, and finish accents so they move with the wall — avoiding the hollow “stuck-on” look that fails at the first monsoon.',
                'image' => 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
