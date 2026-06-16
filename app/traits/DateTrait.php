<?php
namespace App\Traits;

trait DateTrait
{
    public function formatDate($date)
    {
        return date('d/m/Y', strtotime($date));
    }

    public function formatDateTime($date)
    {
        return date('d/m/Y H:i', strtotime($date));
    }
}