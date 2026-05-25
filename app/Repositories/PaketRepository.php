<?php

namespace App\Repositories;

use App\Models\Paket;
use App\Repositories\Contracts\PaketRepositoryInterface;

class PaketRepository implements PaketRepositoryInterface
{
    public function getPopularPaket($limit = 4)
    {
        return Paket::where('is_popular', true)->take($limit)->get();
    }

    public function searchByName(string $keyword){
        return Paket::where('name', 'LIKE', '%' . $keyword . '%')->get();
    }

    public function getAllNewPaket()
    {
        return Paket::latest()->get();
    }

    public function find($id)
    {
        return Paket::find($id);
    }

    public function getPrice($paketId)
    {
        $paket= $this->find($paketId);
        return $paket ? $paket->price : 0;
    }
}
