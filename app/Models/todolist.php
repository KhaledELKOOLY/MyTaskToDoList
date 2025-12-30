<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class todolist extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'is_active',

    ];




    protected function casts()
    {
        return [
            'is_active' => 'boolean'
        ];
    }


    public function user()
    {
        return $this->has(User::class);
    }
}
