<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Url;
use App\Services\UrlService;

class UrlController extends Controller
{
    public function store(Request $request){
        //1. Validar os dados da requisição
        $request->validate(
            ["url"=>"required|url|max:2048"],
            [
                "url.required" => "A URL é obrigatório",
                "url.url" => "O URL deve ser um link válido(ex: www.meusite.com)",
                "url.max" => "O tamanho máximo permitido é 2048 caracteres"
            ]
        );
        //2. Criar o código de 6 digitos
        $urlService = new UrlService();
        $url = $urlService->shorten($request->url);

        //3. Retornar  URL curta
        //Retorna a resposta em JSON
        return response()->json([
            'id'        => $url->id,
            'original'  => $url->original_url,
            'shortened' => url('/' . $url->short_code)
        ], 201); //Status HTTP: 201: Criado com sucesso
    }

    //Redireciona o código curto para a URL original e conta o acesso
    public function redirect(string $code){
        $url = Url::where('short_code', $code)->firstOrFail();

        $url->increment('clicks');

        return redirect()->away($url->original_url);
    }
}
