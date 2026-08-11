<?php
namespace App\Services;

use Illuminate\Support\Str;

use App\Models\Url;

class UrlService{

    public function shorten(string $url): Url{
        do{
            $code = Str::random(6);
        }while(Url::where('short_code', $code)->exists());

        return Url::create([
            'original_url' => $url,
            'short_code'   => $code
        ]);

    }//fim do shorten

}//fim da classe