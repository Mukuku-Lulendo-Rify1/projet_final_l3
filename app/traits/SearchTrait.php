<?php
namespace App\Traits;

trait SearchTrait
{
    public function search($query, $column, $value)
    {
        return $query->where($column, 'like', "%$value%");
    }
}