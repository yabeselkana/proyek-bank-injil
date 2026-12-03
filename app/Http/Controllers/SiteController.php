<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\ShopSetting;
use App\Models\Submission;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function home()
    {
        return view('home', [
            'posts' => Post::visible()->latest('published_at')->limit(3)->get(),
            'events' => Event::published()->where('is_public', true)->orderBy('starts_at')->limit(3)->get(),
            'testimonials' => Testimonial::published()->get(),
            'store' => ShopSetting::current(),
            'merchandiseProducts' => Product::published()->with('availableVariants')->orderBy('sort_order')->orderBy('id')->limit(3)->get(),
        ]);
    }

    public function page(string $slug)
    {
        if ($slug === 'home') {
            return redirect('/', 301);
        }
        $page = Page::published()->where('slug', $slug)->first();
        if ($page) {
            return view('page', compact('page'));
        }
        $post = Post::visible()->where('slug', $slug)->first();
        if ($post) {
            return redirect()->route('article', $post->slug, 301);
        }
        abort(404);
    }

    public function blog(Request $request)
    {
        $search = mb_substr(trim((string) $request->query('q', '')), 0, 120);
        $posts = Post::visible()->when($search, fn ($query) => $query->where(fn ($q) => $q->where('title', 'like', '%'.$search.'%')->orWhere('excerpt', 'like', '%'.$search.'%')))->latest('published_at')->paginate(9)->withQueryString();

        return view('blog', compact('posts', 'search'));
    }

    public function article(string $slug)
    {
        $post = Post::visible()->where('slug', $slug)->firstOrFail();
        $related = Post::visible()->where('id', '!=', $post->id)->latest('published_at')->limit(2)->get();

        return view('article', compact('post', 'related'));
    }

    public function schedule()
    {
        return view('schedule', ['events' => Event::published()->where('is_public', true)->orderBy('starts_at')->get()]);
    }

    public function submit(Request $request)
    {
        $data = $request->validate(['type' => 'required|in:question,registration,volunteer,contact', 'name' => 'required|string|max:120', 'email' => 'required|email|max:200', 'phone' => 'nullable|string|max:30', 'city' => 'nullable|string|max:120', 'message' => 'required|string|min:5|max:5000', 'website' => 'nullable|max:0']);
        unset($data['website']);
        Submission::create($data);

        return back()->with('success', 'Terima kasih. Pesanmu sudah diterima dan akan ditindaklanjuti oleh tim pelayanan.');
    }
}
