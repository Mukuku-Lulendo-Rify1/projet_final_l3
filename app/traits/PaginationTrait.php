<?php
namespace App\Traits;

trait PaginationTrait
{
    public function paginate($query, $perPage = 10)
    {
        return $query->paginate($perPage);
    }
}