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
        return view('pages.services', ['services' => $this->serviceCatalog()]);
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

        return back()->with('success', 'Thanks! Ventwright Dryer Care will follow up within one business day.');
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
            'residential-vent-cleaning' => [
                'title' => 'Residential Dryer Vent Cleaning',
                'summary' => 'Full-run rotary brushing and HEPA vacuum from the dryer to the exterior termination.',
                'body' => 'Short dry cycles start with a clear duct. Ventwright technicians disconnect safely, brush the transition and rigid run, clear the wall or roof cap, and vacuum lint with HEPA filtration. We note flexible hose condition, crushed elbows, and recommended replacement parts so you leave with faster dry times and lower fire risk.',
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80',
            ],
            'camera-inspection' => [
                'title' => 'Camera Vent Inspections',
                'summary' => 'Video scoping to find lint dams, bird nests, crushed ducts, and moisture damage.',
                'body' => 'A camera inspection documents the full path when dryers overheat, take multiple cycles, or smell scorched. We record crushed ducts behind walls, nesting at exterior caps, and improper foil or vinyl hose. Property managers and home buyers get a written report with stills for repairs or real-estate disclosures across Franklin County.',
                'image' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1600&q=80',
            ],
            'multifamily-laundry' => [
                'title' => 'Multifamily Laundry Stacks',
                'summary' => 'Vertical and horizontal stack cleaning for apartments, condos, and shared laundry rooms.',
                'body' => 'Shared laundry rooms and stacked dryers load vents differently than single homes. We schedule building-wide cleanings, coordinate access with managers, brush main trunks and branches, and log unit-level notes in our ERP so maintenance teams know which stacks need booster fans or roof-cap upgrades.',
                'image' => 'https://images.unsplash.com/photo-1460317440166-cc28afee0d78?auto=format&fit=crop&w=1600&q=80',
            ],
            'booster-fan-service' => [
                'title' => 'Booster Fans & Long Runs',
                'summary' => 'Sizing, install support, and cleaning for long dryer ducts that need assisted airflow.',
                'body' => 'When duct length or turns exceed manufacturer limits, a booster fan restores safe exhaust. We measure run length, verify voltage, clean before install, and leave settings documented. Existing fans get lint-safe service so bearings and sensors keep working through Columbus humidity swings.',
                'image' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1600&q=80',
            ],
            'exterior-cap-repair' => [
                'title' => 'Exterior Caps & Terminations',
                'summary' => 'Roof and wall caps, bird guards, and damper flaps that actually open under airflow.',
                'body' => 'A stuck damper or nest-filled cap can undo a perfect indoor clean. We replace plastic louvered covers with metal bird-guard caps, reseal penetrations, and confirm backdraft dampers swing freely so moist air leaves the home instead of condensing in the duct.',
                'image' => 'https://images.unsplash.com/photo-1563453392212-326f5e854473?auto=format&fit=crop&w=1600&q=80',
            ],
            'commercial-laundry' => [
                'title' => 'Light Commercial Laundry',
                'summary' => 'Coin laundry, salons, and small facility dryer banks with scheduled maintenance plans.',
                'body' => 'High-cycle commercial dryers produce lint faster than homes. We build recurring schedules, stock brush and hose inventory for your site, invoice per bank of machines, and flag fire-code concerns early so insurance inspections stay boring.',
                'image' => 'https://images.unsplash.com/photo-1600489000022-c2086d79f9d4?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
