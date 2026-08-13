<?php

use App\Models\Url;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('encurta uma URL e devolve o codigo em JSON', function () {
    $resposta = $this->postJson('/api/urls', ['url' => 'https://laravel.com/docs/12.x']);

    $resposta->assertStatus(201)
             ->assertJsonStructure(['id', 'original', 'shortened']);

    $url = Url::first();
    expect($url->original_url)->toBe('https://laravel.com/docs/12.x');
    expect(strlen($url->short_code))->toBe(6);
    expect($resposta->json('shortened'))->toContain($url->short_code);
});

it('rejeita URL invalida', function () {
    $this->postJson('/api/urls', ['url' => 'nao-e-url'])->assertStatus(422);
});

it('rejeita URL ausente', function () {
    $this->postJson('/api/urls', [])->assertStatus(422);
});

it('redireciona o codigo curto para a URL original', function () {
    Url::create(['original_url' => 'https://example.com/destino', 'short_code' => 'aB3xY9']);

    $this->get('/aB3xY9')->assertRedirect('https://example.com/destino');
});

it('conta os cliques no redirecionamento', function () {
    $url = Url::create(['original_url' => 'https://example.com/x', 'short_code' => 'cLiCk1']);

    $this->get('/cLiCk1');
    $this->get('/cLiCk1');

    expect($url->fresh()->clicks)->toBe(2);
});

it('devolve 404 para codigo inexistente', function () {
    $this->get('/zzzzzz')->assertStatus(404);
});

it('gera codigos diferentes para URLs diferentes', function () {
    $a = $this->postJson('/api/urls', ['url' => 'https://a.com'])->json('shortened');
    $b = $this->postJson('/api/urls', ['url' => 'https://b.com'])->json('shortened');

    expect($a)->not->toBe($b);
});
