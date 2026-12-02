<?php

namespace Tests\Feature;

use App\Http\Middleware\AdminMiddleware;
use App\Models\Author;
use App\Models\Genre;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class MiddlewareAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_can_access_author_and_genre_read_endpoints_without_login(): void
    {
        $author = Author::firstOrFail();
        $genre = Genre::firstOrFail();

        $this->getJson('/api/authors')->assertStatus(200);
        $this->getJson('/api/authors/' . $author->id)->assertStatus(200);
        $this->getJson('/api/genres')->assertStatus(200);
        $this->getJson('/api/genres/' . $genre->id)->assertStatus(200);
    }

    public function test_unauthenticated_requests_to_protected_endpoints_return_401(): void
    {
        $author = Author::firstOrFail();
        $genre = Genre::firstOrFail();

        $this->postJson('/api/authors', ['name' => 'Test'])->assertStatus(401);
        $this->putJson('/api/authors/' . $author->id, ['name' => 'Test'])->assertStatus(401);
        $this->patchJson('/api/authors/' . $author->id, ['name' => 'Test'])->assertStatus(401);
        $this->deleteJson('/api/authors/' . $author->id)->assertStatus(401);

        $this->postJson('/api/genres', ['name' => 'Test'])->assertStatus(401);
        $this->putJson('/api/genres/' . $genre->id, ['name' => 'Test'])->assertStatus(401);
        $this->patchJson('/api/genres/' . $genre->id, ['name' => 'Test'])->assertStatus(401);
        $this->deleteJson('/api/genres/' . $genre->id)->assertStatus(401);
    }

    public function test_non_admin_user_requests_to_protected_endpoints_return_403(): void
    {
        $nonAdmin = User::where('role', 'user')->firstOrFail();
        $author = Author::firstOrFail();
        $genre = Genre::firstOrFail();

        Sanctum::actingAs($nonAdmin);

        $this->postJson('/api/authors', ['name' => 'Test'])->assertStatus(403);
        $this->putJson('/api/authors/' . $author->id, ['name' => 'Test'])->assertStatus(403);
        $this->patchJson('/api/authors/' . $author->id, ['name' => 'Test'])->assertStatus(403);
        $this->deleteJson('/api/authors/' . $author->id)->assertStatus(403);

        $this->postJson('/api/genres', ['name' => 'Test'])->assertStatus(403);
        $this->putJson('/api/genres/' . $genre->id, ['name' => 'Test'])->assertStatus(403);
        $this->patchJson('/api/genres/' . $genre->id, ['name' => 'Test'])->assertStatus(403);
        $this->deleteJson('/api/genres/' . $genre->id)->assertStatus(403);
    }

    public function test_admin_can_login_and_perform_crud_with_bearer_token(): void
    {
        $loginResponse = $this->postJson('/api/login', [
            'email' => 'admin@example.com',
            'password' => 'password123',
        ]);

        $loginResponse->assertStatus(200)
            ->assertJsonPath('data.user.role', 'admin');

        $token = $loginResponse->json('data.token');
        $headers = ['Authorization' => 'Bearer ' . $token];

        $createAuthor = $this->withHeaders($headers)->postJson('/api/authors', [
            'name' => 'Author Admin Test',
            'country' => 'Indonesia',
            'bio' => 'Bio test',
        ]);
        $createAuthor->assertStatus(201);
        $authorId = $createAuthor->json('data.id');

        $this->withHeaders($headers)->patchJson('/api/authors/' . $authorId, [
            'name' => 'Author Admin Updated',
        ])->assertStatus(200);

        $this->withHeaders($headers)->deleteJson('/api/authors/' . $authorId)
            ->assertStatus(200);

        $createGenre = $this->withHeaders($headers)->postJson('/api/genres', [
            'name' => 'Genre Admin Test',
            'description' => 'Deskripsi test',
        ]);
        $createGenre->assertStatus(201);
        $genreId = $createGenre->json('data.id');

        $this->withHeaders($headers)->patchJson('/api/genres/' . $genreId, [
            'name' => 'Genre Admin Updated',
        ])->assertStatus(200);

        $this->withHeaders($headers)->deleteJson('/api/genres/' . $genreId)
            ->assertStatus(200);
    }

    public function test_admin_middleware_handles_unauthenticated_non_admin_and_admin_directly(): void
    {
        $middleware = new AdminMiddleware();
        $next = fn (Request $req) => response()->json(['ok' => true], 200);

        $guestRequest = Request::create('/api/authors', 'POST');
        $this->assertSame(401, $middleware->handle($guestRequest, $next)->getStatusCode());

        $user = User::where('role', 'user')->firstOrFail();
        $userRequest = Request::create('/api/authors', 'POST');
        $userRequest->setUserResolver(fn () => $user);
        $this->assertSame(403, $middleware->handle($userRequest, $next)->getStatusCode());

        $admin = User::where('role', 'admin')->firstOrFail();
        $adminRequest = Request::create('/api/authors', 'POST');
        $adminRequest->setUserResolver(fn () => $admin);
        $this->assertSame(200, $middleware->handle($adminRequest, $next)->getStatusCode());
    }
}
