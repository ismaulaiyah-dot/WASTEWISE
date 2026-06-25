<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartnerDemand extends Model
{
    use HasFactory;

    protected $fillable = [
        'partner_name',
        'partner_type',
        'waste_category_id',
        'required_weight',
        'location',
        'description',
    ];

    public function category()
    {
        return $this->belongsTo(WasteCategory::class, 'waste_category_id');
    }
}
