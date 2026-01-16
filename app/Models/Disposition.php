<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Disposition extends Model
{
    protected $guarded = ['id'];

    public function letter()
    {
        return $this->belongsTo(Letter::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'disposition_users',
            'disposisi_id',
            'user_id'
        )->withPivot('done')->withTimestamps();
    }
}
