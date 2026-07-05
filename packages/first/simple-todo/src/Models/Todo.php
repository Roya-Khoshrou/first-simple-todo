<?php

namespace First\SimpleTodo\Models;

use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    protected $fillable = ['title', 'description', 'status'];

    public static function getStatuses()
    {
        return [
            'pending' => 'در انتظار',
            'in_progress' => 'در حال انجام',
            'completed' => 'تکمیل شده'
        ];
    }

    public function getStatusBadgeClass()
    {
        // اگر status null یا خالی بود، یک مقدار پیش‌فرض برگردون
        if (empty($this->status)) {
            return 'badge bg-secondary';
        }
        
        return [
            'pending' => 'badge bg-warning',
            'in_progress' => 'badge bg-primary',
            'completed' => 'badge bg-success'
        ][$this->status] ?? 'badge bg-secondary';
    }
    
    // متد کمکی برای دریافت نام وضعیت به صورت امن
    public function getStatusName()
    {
        $statuses = self::getStatuses();
        return $statuses[$this->status] ?? $this->status ?? 'نامشخص';
    }
}