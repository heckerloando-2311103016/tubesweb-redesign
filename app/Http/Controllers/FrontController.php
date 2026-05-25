<?php

namespace App\Http\Controllers;

use App\Services\FrontService;
use App\Models\Paket;
use App\Models\Category;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    protected $frontService;

    public function __construct(FrontService $frontService)
    {
        $this->frontService = $frontService;
    }

    public function search(Request $request)
    {
        $keyword = $request->input('keyword');

        $paket = $this->frontService->searchPaket($keyword);

        return view('front.search', [
            'paket' => $paket,
            'keyword' => $keyword,
        ]);
    }


    public function index()
    {
        $data = $this->frontService->getFrontPageData();
        return view('front.index', $data);
    }

    public function details(Paket $paket)
    {
        return view('front.details', compact('paket'));
    }

    public function category(Category $category)
    {
        return view('front.category', compact('category'));
       // return view('front.category', ['category' => $category->load('paket')
       // ]);
    }
}
