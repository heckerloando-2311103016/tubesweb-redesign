<?php

namespace App\Services;

use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\PaketRepositoryInterface;

class FrontService
{
    protected $categoryRepository;
    protected $paketRepository;

    public function __construct(
        PaketRepositoryInterface $paketRepository,
        CategoryRepositoryInterface $categoryRepository
    ) {
        $this->categoryRepository = $categoryRepository;
        $this->paketRepository = $paketRepository;
    }

    public function searchPaket(string $keyword)
    {
        if (!$keyword) {
        return collect(); // atau Paket::query()->latest()->get();
    }
        return $this->paketRepository->searchByName($keyword);
    }

    public function getFrontPageData()
    {
        $categories = $this->categoryRepository->getAllCategories();
        $popularPaket = $this->paketRepository->getPopularPaket(4);
        $newPaket = $this->paketRepository->getAllNewPaket();

        return compact('categories', 'popularPaket', 'newPaket');
    }
}
