<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_visitors_are_sent_to_sign_in(): void
    {
        $this->get('/')->assertRedirect('/home');
        $this->get('/home')->assertRedirect('/login');
        $this->get('/login')->assertOk()->assertSee('Welcome back');
    }
}
