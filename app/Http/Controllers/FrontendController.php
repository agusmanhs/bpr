<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Contact;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\InterestRate;
use App\Models\News;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index()
    {
        $banners = Banner::active()->get();
        $products = Product::active()->get();
        $rates = InterestRate::active()->get()->groupBy('type');
        $news = News::published()->limit(3)->get();
        $testimonials = Testimonial::active()->get();
        $gallery = Gallery::active()->limit(8)->get();
        $faqs = Faq::active()->limit(8)->get();

        return view('frontend.index', compact(
            'banners', 'products', 'rates', 'news', 'testimonials', 'gallery', 'faqs'
        ));
    }

    public function news(Request $request)
    {
        $query = News::published();
        if ($request->filled('kategori')) {
            $query->where('category', $request->kategori);
        }
        $news = $query->paginate(9);
        return view('frontend.news', compact('news'));
    }

    public function newsDetail($slug)
    {
        $news = News::where('slug', $slug)->where('is_published', true)->firstOrFail();
        $news->increment('views');
        $related = News::published()->where('id', '!=', $news->id)->where('category', $news->category)->limit(3)->get();
        $latest  = News::published()->where('id', '!=', $news->id)->limit(5)->get();
        return view('frontend.news-detail', compact('news', 'related', 'latest'));
    }

    public function sendContact(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email',
            'phone'   => 'nullable|string|max:20',
            'subject' => 'required|string|max:200',
            'message' => 'required|string',
        ]);

        Contact::create($request->only('name', 'email', 'phone', 'subject', 'message'));

        return back()->with('success', 'Pesan Anda telah terkirim! Kami akan segera menghubungi Anda.');
    }
}
