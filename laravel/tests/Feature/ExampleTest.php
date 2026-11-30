<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_pagina_inicial_responde(): void
    {
        $this->get('/')->assertOk();
    }
}
