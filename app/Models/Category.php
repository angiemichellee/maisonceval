<?php    

namespace App\Models;    

use Illuminate\Database\Eloquent\Factories\HasFactory;     
use Illuminate\Database\Eloquent\Model;     

class Category extends Model     
{    
    /** @use HasFactory<\Database\Factories\CategoryFactory> */
    use HasFactory;     // aktifkan fitur factory

    protected $fillable = ['name', 'slug', 'description'];  //supaya bisa create
}     
