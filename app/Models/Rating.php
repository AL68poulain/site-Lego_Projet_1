<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    protected $fillable = ['user_id', 'lego_set_id', 'value'];

    public function user() { return $this->belongsTo(User::class); }
    public function legoSet() { return $this->belongsTo(LegoSet::class); }
}
