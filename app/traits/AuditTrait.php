<?php
namespace App\Traits;

trait AuditTrait
{
    public function createdBy($userId)
    {
        return ['created_by' => $userId];
    }

    public function updatedBy($userId)
    {
        return ['updated_by' => $userId];
    }
}