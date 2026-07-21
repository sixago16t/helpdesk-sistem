<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'ticket_code', 'title', 'description', 
        'user_id', 'technician_id', 'category_id', 
        'priority_id', 'status_id'
    ];

    public function user() { return $this->belongsTo(User::class, 'user_id'); }
    public function technician() { return $this->belongsTo(User::class, 'technician_id'); }
    public function category() { return $this->belongsTo(Category::class); }
    public function priority() { return $this->belongsTo(Priority::class); }
    public function status() { return $this->belongsTo(Status::class); }
}