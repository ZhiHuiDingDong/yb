<?php

namespace App\Models\Goods;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkuSpecValueIds extends Model
{
    protected $table = 'sku_specValueIds';
    use HasFactory;
    protected $with = [];
    protected $guarded = [];
}
