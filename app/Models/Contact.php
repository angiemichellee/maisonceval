<?php    

namespace App\Models;    

use Illuminate\Database\Eloquent\Factories\HasFactory;     
use Illuminate\Database\Eloquent\Model;     

class Contact extends Model    
{    
    /** @use HasFactory<\Database\Factories\ContactFactory> */
    use HasFactory;     // aktifkan fitur factory

    protected $fillable = ['instagram', 'email', 'phoneNumber', 'whatsapp', 'address', 'opening_hours'];     // kolom tabel contacts yang boleh diisi lewat create() / update()



    public static function current() {    
        $contact = Contact::all()->first(); // ambil kontak paling pertama

        if ($contact == null) {     // kalau tabel contacts masih kosong (belum ada data)
            $contact = new Contact(['instagram' => 'maisonceval', 'email' => 'hello@maisonceval.com']); // pake ini kl null
        }     

        return $contact;     // kembalikan object kontak (dari database atau default di atas)
    }     // akhir fungsi current





    public function instagramUrl(){    
        return 'https://www.instagram.com/maisonceval';     // alamat Instagram yang dikembalikan
    }     



   
    public function whatsappNumber() {   
        $number = preg_replace('/[^0-9]/', '', (string) $this->whatsapp); //remove semua yg bukan angka

        if (str_starts_with($number, '0')) { // karakter pertama hrs 0
            $number = '62' . substr($number, 1); // 0 diganti 62
        }    

        return $number;     // kembalikan nomor yang sudah rapi, contoh 6281234567890
    }     




    public function orderUrl($message = 'Hello Maison Céval, I would like to place an order.') {     // link tombol "Order"; $message = isi pesan default kalau tidak dikirim dari view
        if ($this->whatsappNumber() != '') {     // kalau nomor WhatsApp ada (tidak kosong)
            return 'https://api.whatsapp.com/send/?phone=6285190071733&text&type=phone_number&app_absent=0';     // arahkan ke chat WhatsApp toko
        }    

        return 'https://www.instagram.com/maisonceval';     // kalau tidak ada nomor WA, arahkan ke Instagram
    }     




    public function orderChannel() {     // nama channel order, ditampilkan di tombol "Order via ..."
        if ($this->whatsappNumber() != '') {     // kalau nomor WhatsApp ada
            return 'WhatsApp';     // channel-nya WhatsApp
        }   

        return 'Instagram';     // kalau tidak ada, channel-nya Instagram
    }    
}     
