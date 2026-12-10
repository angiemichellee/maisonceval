<?php   

namespace App\Models;  

use Illuminate\Database\Eloquent\Factories\HasFactory;  
use Illuminate\Database\Eloquent\Model;    

class Catalog extends Model     
{   
    
    use HasFactory;  

    protected $fillable = [     
        'name', 'slug', 'tagline', 'description', 'image', 'color', 'is_seasonal', 'is_active', 
    ]; 



    public static function activeData() {     // static = dipanggil langsung Catalog::activeData() tanpa new Catalog
        return Catalog::all()->where('is_active', 1); // semua row dibuat jd collection, lalu kl is_active 1 jd collection
    }    


    public function countMenus(){     // bukan static: dipanggil dari satu object katalog, misal $catalog->countMenus()
        return Menu::visible()->where('catalog_id', $this->id)->count(); // cek dulu di catalog id apa, di count buat muculin di card
    }    
}  
