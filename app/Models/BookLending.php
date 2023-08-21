<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BookLending extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'id',
        'borrower_id',
        'user_type',
        'person_name',
        'inventory_id',
        'book_title',
        'book_author',
        'date_taken',
        'date_return',
        'status',
        'is_notified',
        'date_last_notified',
        'notification_count',
        'inventory_no',
    ];
}
