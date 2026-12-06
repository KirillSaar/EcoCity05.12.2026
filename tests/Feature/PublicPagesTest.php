<?php
namespace Tests\Feature;
use Tests\TestCase; use Illuminate\Foundation\Testing\RefreshDatabase;
class PublicPagesTest extends TestCase { use RefreshDatabase; public function test_public_pages_are_available(): void { $this->get('/')->assertOk(); $this->get('/about')->assertOk(); $this->get('/events')->assertOk(); $this->get('/volunteer')->assertOk(); } }
