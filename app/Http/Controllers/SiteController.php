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

        return back()->with('success', 'Thanks! Slatepeak will follow up within one business day.');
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
            'record' => [
                'title' => 'Clinic Dashboard',
                'category' => 'Healthcare',
                'blurb' => 'Chart, Clinician, Fee, Note, Quantity, Window start',
                'body' => 'Lanternyard records Clinic Dashboard for Clinic Dashboard in Santiago.',
                'image' => '',
            ],
            'party' => [
                'title' => 'Accounts · Clinic Dashboard',
                'category' => 'Healthcare',
                'blurb' => 'Patient, Chart, Visits, Balance, Consent, Tax',
                'body' => 'Lanternyard records Accounts · Clinic Dashboard for Clinic Dashboard in Santiago.',
                'image' => '',
            ],
            'cash' => [
                'title' => 'Money · Lanternyard',
                'category' => 'Healthcare',
                'blurb' => 'Reference, Receipt sent, Late fee, Issued, Due, Net',
                'body' => 'Lanternyard records Money · Lanternyard for Clinic Dashboard in Santiago.',
                'image' => '',
            ],
            'crew' => [
                'title' => 'Crew · Santiago',
                'category' => 'Healthcare',
                'blurb' => 'Emergency contact, Shift, Hourly rate, Hired, Review, Overtime ok',
                'body' => 'Lanternyard records Crew · Santiago for Clinic Dashboard in Santiago.',
                'image' => '',
            ],
            'supply' => [
                'title' => 'Suppliers · Clinic Dashboard',
                'category' => 'Healthcare',
                'blurb' => 'Supplier SKU, Pack quantity, Preferred, Minimum order, Quality ok, Currency',
                'body' => 'Lanternyard records Suppliers · Clinic Dashboard for Clinic Dashboard in Santiago.',
                'image' => '',
            ],
            'diary' => [
                'title' => 'Diary · Lanternyard',
                'category' => 'Healthcare',
                'blurb' => 'Location, Follow up, Closed, Visible to the team, Extra note, Time',
                'body' => 'Lanternyard records Diary · Lanternyard for Clinic Dashboard in Santiago.',
                'image' => '',
            ],
        ];
    }
}
