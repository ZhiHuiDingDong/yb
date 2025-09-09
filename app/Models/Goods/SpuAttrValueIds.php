<?php

namespace App\Models\Goods;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpuAttrValueIds extends Model
{
    protected $table = 'spu_attrValueIds';
    use HasFactory;
    protected $with = [];
    protected $guarded = [];
}
