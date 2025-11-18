<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('laadt de startpagina correct', function () {
    $response = $this->get('/');
    $response->assertStatus(200);
    $response->assertSee('Laravel Rekenmachine');
});

it('kan een geldige berekening uitvoeren en opslaan', function () {
    $response = $this->post('/', [
        'getal1' => 5,
        'getal2' => 3,
        'operator' => '+',
    ]);

    $response->assertStatus(200);
    $response->assertSee('5 + 3 = 8');

    // Controleer of de berekening in de database staat
    $this->assertDatabaseHas('calculations', [
        'a' => 5,
        'b' => 3,
        'operator' => '+',
        'result' => 8,
    ]);
});

it('geeft een foutmelding bij delen door nul', function () {
    $response = $this->post('/', [
        'getal1' => 10,
        'getal2' => 0,
        'operator' => '/',
    ]);

    $response->assertStatus(200);
    $response->assertSee('Fout: delen door nul niet mogelijk');

    $this->assertDatabaseHas('calculations', [
        'a' => 10,
        'b' => 0,
        'operator' => '/',
        'result' => 'Fout: delen door nul niet mogelijk',
    ]);
});

it('valideert lege invoer', function () {
    $response = $this->post('/', [
        'getal1' => '',
        'getal2' => '',
        'operator' => '+',
    ]);

    $response->assertSessionHasErrors(['getal1', 'getal2']);
});
