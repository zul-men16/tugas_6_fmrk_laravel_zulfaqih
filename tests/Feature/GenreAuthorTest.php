<?php

namespace Tests\Feature;

use App\Models\Author;
use App\Models\Genre;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class GenreAuthorTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->admin = User::where('role', 'admin')->firstOrFail();
    }

    public function test_can_read_all_genres(): void
    {
        $response = $this->getJson('/api/genres');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Data genre berhasil diambil',
        ]);
        $response->assertJsonStructure([
            'success',
            'message',
            'data' => [
                '*' => ['id', 'name', 'description', 'created_at', 'updated_at']
            ]
        ]);
    }

    public function test_can_create_genre_with_valid_data(): void
    {
        Sanctum::actingAs($this->admin);
        $payload = [
            'name' => 'Petualangan',
            'description' => 'Genre yang menceritakan perjalanan dan eksplorasi seru.',
        ];

        $response = $this->postJson('/api/genres', $payload);

        $response->assertStatus(201);
        $response->assertJson([
            'success' => true,
            'message' => 'Data genre berhasil dibuat',
            'data' => [
                'name' => 'Petualangan',
                'description' => 'Genre yang menceritakan perjalanan dan eksplorasi seru.',
            ]
        ]);
        $this->assertDatabaseHas('genres', [
            'name' => 'Petualangan'
        ]);
    }

    public function test_create_genre_fails_when_name_is_missing(): void
    {
        Sanctum::actingAs($this->admin);
        $payload = [
            'description' => 'Tanpa nama',
        ];

        $response = $this->postJson('/api/genres', $payload);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name']);
    }

    public function test_create_genre_fails_when_name_is_duplicate(): void
    {
        Sanctum::actingAs($this->admin);
        $payload = [
            'name' => 'Fiksi',
            'description' => 'Duplikat fiksi',
        ];

        $response = $this->postJson('/api/genres', $payload);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name']);
    }

    public function test_can_show_existing_genre(): void
    {
        $genre = Genre::first();

        $response = $this->getJson('/api/genres/' . $genre->id);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Data genre berhasil ditemukan',
            'data' => [
                'id' => $genre->id,
                'name' => $genre->name,
            ]
        ]);
    }

    public function test_show_genre_returns_404_when_not_found(): void
    {
        $response = $this->getJson('/api/genres/99999');

        $response->assertStatus(404);
        $response->assertJson([
            'success' => false,
            'message' => 'Genre tidak ditemukan',
        ]);
    }

    public function test_can_update_genre_with_valid_data(): void
    {
        Sanctum::actingAs($this->admin);
        $genre = Genre::first();

        $payload = [
            'name' => 'Fiksi Ilmiah Terkini',
            'description' => 'Deskripsi genre fiksi ilmiah yang diperbarui.',
        ];

        $response = $this->putJson('/api/genres/' . $genre->id, $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Data genre berhasil diperbarui',
            'data' => [
                'id' => $genre->id,
                'name' => 'Fiksi Ilmiah Terkini',
                'description' => 'Deskripsi genre fiksi ilmiah yang diperbarui.',
            ]
        ]);
        $this->assertDatabaseHas('genres', [
            'id' => $genre->id,
            'name' => 'Fiksi Ilmiah Terkini',
        ]);
    }

    public function test_update_genre_fails_when_input_is_invalid(): void
    {
        Sanctum::actingAs($this->admin);
        $genre = Genre::first();

        $payload = [
            'name' => '',
            'description' => 'Nama kosong',
        ];

        $response = $this->putJson('/api/genres/' . $genre->id, $payload);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name']);
    }

    public function test_update_genre_returns_404_when_not_found(): void
    {
        Sanctum::actingAs($this->admin);
        $payload = [
            'name' => 'Genre Baru',
            'description' => 'Deskripsi',
        ];

        $response = $this->putJson('/api/genres/99999', $payload);

        $response->assertStatus(404);
        $response->assertJson([
            'success' => false,
            'message' => 'Genre tidak ditemukan',
        ]);
    }

    public function test_can_delete_existing_genre(): void
    {
        Sanctum::actingAs($this->admin);
        $genre = Genre::first();

        $response = $this->deleteJson('/api/genres/' . $genre->id);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Data genre berhasil dihapus',
        ]);
        $this->assertDatabaseMissing('genres', [
            'id' => $genre->id,
        ]);
    }

    public function test_delete_genre_returns_404_when_not_found(): void
    {
        Sanctum::actingAs($this->admin);
        $response = $this->deleteJson('/api/genres/99999');

        $response->assertStatus(404);
        $response->assertJson([
            'success' => false,
            'message' => 'Genre tidak ditemukan',
        ]);
    }

    public function test_can_read_all_authors(): void
    {
        $response = $this->getJson('/api/authors');

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Data author berhasil diambil',
        ]);
        $response->assertJsonStructure([
            'success',
            'message',
            'data' => [
                '*' => ['id', 'name', 'bio', 'country', 'created_at', 'updated_at']
            ]
        ]);
    }

    public function test_can_create_author_with_valid_data(): void
    {
        Sanctum::actingAs($this->admin);
        $payload = [
            'name' => 'Habiburrahman El Shirazy',
            'bio' => 'Novelis Indonesia nomor 1, sarjana Al-Azhar Mesir.',
            'country' => 'Indonesia',
        ];

        $response = $this->postJson('/api/authors', $payload);

        $response->assertStatus(201);
        $response->assertJson([
            'success' => true,
            'message' => 'Data author berhasil dibuat',
            'data' => [
                'name' => 'Habiburrahman El Shirazy',
                'country' => 'Indonesia',
            ]
        ]);
        $this->assertDatabaseHas('authors', [
            'name' => 'Habiburrahman El Shirazy'
        ]);
    }

    public function test_create_author_fails_when_name_is_missing(): void
    {
        Sanctum::actingAs($this->admin);
        $payload = [
            'bio' => 'Penulis tanpa nama',
        ];

        $response = $this->postJson('/api/authors', $payload);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name']);
    }

    public function test_can_show_existing_author(): void
    {
        $author = Author::first();

        $response = $this->getJson('/api/authors/' . $author->id);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Data author berhasil ditemukan',
            'data' => [
                'id' => $author->id,
                'name' => $author->name,
            ]
        ]);
    }

    public function test_show_author_returns_404_when_not_found(): void
    {
        $response = $this->getJson('/api/authors/99999');

        $response->assertStatus(404);
        $response->assertJson([
            'success' => false,
            'message' => 'Author tidak ditemukan',
        ]);
    }

    public function test_can_update_author_with_valid_data(): void
    {
        Sanctum::actingAs($this->admin);
        $author = Author::first();

        $payload = [
            'name' => 'Pramoedya Ananta Toer (Updated)',
            'country' => 'Indonesia',
            'bio' => 'Biografi yang telah diperbarui.',
        ];

        $response = $this->putJson('/api/authors/' . $author->id, $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Data author berhasil diperbarui',
            'data' => [
                'id' => $author->id,
                'name' => 'Pramoedya Ananta Toer (Updated)',
                'bio' => 'Biografi yang telah diperbarui.',
            ]
        ]);
        $this->assertDatabaseHas('authors', [
            'id' => $author->id,
            'name' => 'Pramoedya Ananta Toer (Updated)',
        ]);
    }

    public function test_update_author_fails_when_input_is_invalid(): void
    {
        Sanctum::actingAs($this->admin);
        $author = Author::first();

        $payload = [
            'name' => '',
            'bio' => 'Nama kosong',
        ];

        $response = $this->putJson('/api/authors/' . $author->id, $payload);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name']);
    }

    public function test_update_author_returns_404_when_not_found(): void
    {
        Sanctum::actingAs($this->admin);
        $payload = [
            'name' => 'Author Baru',
            'country' => 'Indonesia',
        ];

        $response = $this->putJson('/api/authors/99999', $payload);

        $response->assertStatus(404);
        $response->assertJson([
            'success' => false,
            'message' => 'Author tidak ditemukan',
        ]);
    }

    public function test_can_delete_existing_author(): void
    {
        Sanctum::actingAs($this->admin);
        $author = Author::first();

        $response = $this->deleteJson('/api/authors/' . $author->id);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Data author berhasil dihapus',
        ]);
        $this->assertDatabaseMissing('authors', [
            'id' => $author->id,
        ]);
    }

    public function test_delete_author_returns_404_when_not_found(): void
    {
        Sanctum::actingAs($this->admin);
        $response = $this->deleteJson('/api/authors/99999');

        $response->assertStatus(404);
        $response->assertJson([
            'success' => false,
            'message' => 'Author tidak ditemukan',
        ]);
    }
}
