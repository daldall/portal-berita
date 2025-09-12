<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categories extends Model
{
    use HasFactory;

    protected $table = 'categories';
    protected $fillable = ['name'];

    // Relasi ke News
    public function news()
    {
        // Pastikan huruf N besar sesuai nama model News
        return $this->hasMany(\App\Models\News::class, 'category_id');
    }
}
