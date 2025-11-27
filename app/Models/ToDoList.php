<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ToDoList extends Model
{
    protected $table = 'lists';
    protected $fillable = ['name'];

    public function tasks()
    {
        return $this->hasMany(Task::class, 'list_id');
    }
}