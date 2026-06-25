<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reward extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category',
        'points_required',
        'image',
        'description',
        'stock',
    ];

    public function redemptions()
    {
        return $this->hasMany(Redemption::class);
    }
}
