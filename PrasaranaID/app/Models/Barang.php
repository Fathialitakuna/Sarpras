<?php

namespace App\Models;

use App\Models\Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Barang extends Model
{

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public $timestamps = false; //untuk mematikan created at dan updated at

    protected $fillable = [
        'name',
        'category_id',
        'stock',
        'kondisi',
    ];
}
