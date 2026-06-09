<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Contact;
use App\Models\News;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'banners'  => Banner::count(),
            'products' => Product::count(),
            'news'     => News::count(),
            'contacts' => Contact::where('is_read', false)->count(),
        ];

        $latestContacts = Contact::latest()->limit(5)->get();
        $latestNews     = News::latest()->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'latestContacts', 'latestNews'));
    }
}

