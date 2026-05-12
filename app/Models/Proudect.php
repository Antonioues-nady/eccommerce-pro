<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;


class Proudect extends Model
{
    use HasFactory;
    use HasTranslations;
    public $translatable = ['name', 'short_description', 'description', 'meta_description'];
    protected $fillable = [
        'category_id',
        'name',
        'short_description',
        'description',
        'slug',
        'tax',
        'status',
        'price',
        'image',
        'trend',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'selling_price',
        'qty'
    ];
    public function category(){
        return $this->belongsTo(Category::class,'category_id','id');
    }

}
