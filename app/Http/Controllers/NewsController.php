<?php

namespace App\Http\Controllers;

use App\Models\News;

class NewsController extends Controller
{
    // Trang Tin tức
    public function news()
        {
            $news = News::where('tag', 'News')
                        ->orderBy('created_at', 'desc')
                        ->paginate(4); // bắt buộc dùng paginate, không dùng get()
            return view('news', compact('news'));
        }

    // Trang Sự kiện
    public function events()
    {
        $events = News::where('tag', 'Event')
                      ->orderBy('created_at', 'desc')
                      ->paginate(6); // 6 tin / trang

        return view('events', compact('events')); // truyền biến $events
    }
}
