<?php

namespace App\Repositories\Contracts;

interface PaketRepositoryInterface{
    public function getPopularPaket($limit);
    public function getAllNewPaket();
    public function find($id);
    public function getPrice($ticketId);
    public function searchByName(string $keyword);
}
