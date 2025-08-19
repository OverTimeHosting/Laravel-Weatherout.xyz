<?php

use App\Livewire\Weather;
use Livewire\Livewire;

it('renders successfully', function () {
    Livewire::test(Weather::class)
        ->assertStatus(200);
});
