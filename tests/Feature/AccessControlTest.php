<?php
namespace Tests\Feature;
use Tests\TestCase; use App\Models\{User,Event}; use Illuminate\Foundation\Testing\RefreshDatabase;
class AccessControlTest extends TestCase { use RefreshDatabase;
 public function test_guest_is_redirected_to_login_for_private_pages(): void { $this->get('/profile')->assertRedirect('/login');$this->get('/teams')->assertRedirect('/login');$this->get('/users')->assertRedirect('/login'); }
 public function test_non_admin_cannot_open_admin_pages(): void { $user=User::create(['name'=>'Тестовый пользователь','email'=>'test@example.test','phone'=>'+77019999999','password'=>bcrypt('password123')]);$this->actingAs($user)->get('/users')->assertForbidden();$this->actingAs($user)->get('/audit')->assertForbidden(); }
 public function test_get_logout_is_not_available(): void { $this->get('/logout')->assertStatus(405); }
}
