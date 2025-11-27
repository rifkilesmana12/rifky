<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = ['list_id', 'title', 'description', 'is_done'];

    public function list()
    {
        return $this->belongsTo(ToDoList::class, 'list_id');
    }
}