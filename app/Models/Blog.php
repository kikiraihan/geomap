<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Blog extends Model
{
    use HasFactory;

    protected $fillable=[
        'title',
        'text',
        'gambar',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];


    public function getGambarAttribute($value){
        if($value!=NULL){
            return Storage::disk('gambar')->url($value);
        }else
        return asset('images/sistem/kosong2.png');
    }

    
}
