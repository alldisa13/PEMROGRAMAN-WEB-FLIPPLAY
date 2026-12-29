<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FlipPlayApiTest extends TestCase
{
    use RefreshDatabase;

    private function tokenFor(User $user, string $password = 'password'): string
    {
        return $this->postJson('/api/auth/login', [
            'email' => $user->email, 'password' => $password,
        ])->assertOk()->json('token');
    }

    private function auth(string $token): array
    {
        return ['Authorization' => "Bearer $token"];
    }

    private function mediaPayload(array $extra = []): array
    {
        return array_merge([
            'type' => 'film', 'title' => 'Film Uji', 'year' => 2020,
            'rating' => 8.1, 'duration' => 100, 'director' => 'Sutradara',
        ], $extra);
    }

    // ---------- 1. Autentikasi JWT ----------

    public function test_register_berhasil_dan_role_default_user(): void
    {
        $this->postJson('/api/auth/register', [
            'name' => 'Sari', 'email' => 'sari@test.com', 'password' => 'rahasia123',
        ])->assertCreated()->assertJsonPath('user.role', 'user');

        $this->assertDatabaseHas('users', ['email' => 'sari@test.com', 'role' => 'user']);
        $this->assertNotEquals('rahasia123', User::first()->password); // ter-hash
    }

    public function test_register_tidak_bisa_menentukan_role_sendiri(): void
    {
        $this->postJson('/api/auth/register', [
            'name' => 'Nakal', 'email' => 'nakal@test.com',
            'password' => 'rahasia123', 'role' => 'creator',
        ])->assertCreated()->assertJsonPath('user.role', 'user');

        $this->assertDatabaseHas('users', ['email' => 'nakal@test.com', 'role' => 'user']);
    }

    public function test_register_validasi_gagal_422(): void
    {
        User::factory()->create(['email' => 'ada@test.com']);

        $this->postJson('/api/auth/register', [])->assertStatus(422);
        $this->postJson('/api/auth/register', [
            'name' => 'X', 'email' => 'ada@test.com', 'password' => 'rahasia123',
        ])->assertStatus(422)->assertJsonValidationErrors('email');
        $this->postJson('/api/auth/register', [
            'name' => 'X', 'email' => 'x@test.com', 'password' => 'pendek',
        ])->assertStatus(422)->assertJsonValidationErrors('password');
    }

    public function test_login_berhasil_mengembalikan_token(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/auth/login', ['email' => $user->email, 'password' => 'password'])
            ->assertOk()
            ->assertJsonStructure(['message', 'user', 'token', 'token_type', 'expires_in']);
    }

    public function test_login_salah_401_dan_validasi_422(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/auth/login', ['email' => $user->email, 'password' => 'salah'])
            ->assertStatus(401);
        $this->postJson('/api/auth/login', [])->assertStatus(422);
    }

    public function test_me_mengembalikan_profil_dengan_token_valid(): void
    {
        $user = User::factory()->create();
        $token = $this->tokenFor($user);

        $this->getJson('/api/auth/me', $this->auth($token))
            ->assertOk()->assertJsonPath('user.email', $user->email);
    }

    public function test_token_yang_sudah_logout_tidak_bisa_dipakai_lagi(): void
    {
        $user = User::factory()->create();
        $token = $this->tokenFor($user);

        $this->postJson('/api/auth/logout', [], $this->auth($token))->assertOk();

        $this->getJson('/api/auth/me', $this->auth($token))->assertStatus(401);
    }

    // ---------- 2. Middleware & proteksi route ----------

    public function test_route_publik_bisa_diakses_tanpa_token(): void
    {
        Media::create($this->mediaPayload());

        $this->getJson('/api/media')->assertOk();
        $this->getJson('/api/media/1')->assertOk()->assertJsonMissingPath('data.users');
    }

    public function test_route_protected_tanpa_token_ditolak_401(): void
    {
        $user = User::factory()->create();

        $this->getJson('/api/auth/me')->assertStatus(401);
        $this->postJson('/api/auth/logout')->assertStatus(401);
        $this->getJson("/api/users/{$user->id}/collection")->assertStatus(401);
        $this->getJson('/api/creator-studio/media')->assertStatus(401);
        $this->getJson('/api/users')->assertStatus(401);
    }

    public function test_token_palsu_ditolak_401(): void
    {
        $this->getJson('/api/auth/me', $this->auth('token.palsu.sekali'))->assertStatus(401);
    }

    // ---------- 3. RBAC ----------

    public function test_user_biasa_ditolak_403_di_creator_studio(): void
    {
        $token = $this->tokenFor(User::factory()->create());
        $h = $this->auth($token);

        $this->getJson('/api/creator-studio/media', $h)->assertStatus(403);
        $this->postJson('/api/creator-studio/media', $this->mediaPayload(), $h)->assertStatus(403);
        $this->getJson('/api/users', $h)->assertStatus(403);

        $this->assertDatabaseCount('media', 0);
    }

    // ---------- 4. Creator Studio (CRUD) ----------

    public function test_creator_bisa_crud_konten(): void
    {
        $h = $this->auth($this->tokenFor(User::factory()->creator()->create()));

        $id = $this->postJson('/api/creator-studio/media', $this->mediaPayload(), $h)
            ->assertCreated()->json('data.id');

        $this->getJson("/api/creator-studio/media/$id", $h)->assertOk();
        $this->getJson('/api/creator-studio/media', $h)->assertOk();

        $this->putJson("/api/creator-studio/media/$id", ['title' => 'Judul Baru'], $h)
            ->assertOk()->assertJsonPath('data.title', 'Judul Baru');

        $this->deleteJson("/api/creator-studio/media/$id", [], $h)->assertOk();
        $this->assertDatabaseMissing('media', ['id' => $id]);
    }

    public function test_creator_validasi_gagal_422(): void
    {
        $h = $this->auth($this->tokenFor(User::factory()->creator()->create()));

        $this->postJson('/api/creator-studio/media', [], $h)->assertStatus(422);
    }

    // ---------- 5. File upload ----------

    public function test_upload_thumbnail_disimpan_di_disk_public_dan_urlnya_dikembalikan(): void
    {
        Storage::fake('public');
        $h = $this->auth($this->tokenFor(User::factory()->creator()->create()));

        $res = $this->post('/api/creator-studio/media',
            $this->mediaPayload(['thumbnail' => UploadedFile::fake()->image('cover.jpg')]),
            $h + ['Accept' => 'application/json'])->assertCreated();

        $path = $res->json('data.thumbnail_path');
        $this->assertNotNull($res->json('data.thumbnail_url'));
        Storage::disk('public')->assertExists($path);
    }

    public function test_upload_menolak_tipe_dan_ukuran_yang_salah(): void
    {
        Storage::fake('public');
        $h = $this->auth($this->tokenFor(User::factory()->creator()->create())) + ['Accept' => 'application/json'];

        $this->post('/api/creator-studio/media',
            $this->mediaPayload(['thumbnail' => UploadedFile::fake()->create('virus.php', 10, 'text/x-php')]), $h)
            ->assertStatus(422)->assertJsonValidationErrors('thumbnail');

        $this->post('/api/creator-studio/media',
            $this->mediaPayload(['thumbnail' => UploadedFile::fake()->image('besar.jpg')->size(3000)]), $h)
            ->assertStatus(422)->assertJsonValidationErrors('thumbnail');
    }

    public function test_update_thumbnail_mengganti_file_lama_dan_hapus_konten_menghapus_file(): void
    {
        Storage::fake('public');
        $h = $this->auth($this->tokenFor(User::factory()->creator()->create())) + ['Accept' => 'application/json'];

        $created = $this->post('/api/creator-studio/media',
            $this->mediaPayload(['thumbnail' => UploadedFile::fake()->image('a.png')]), $h)->json('data');
        $old = $created['thumbnail_path'];

        // PUT multipart harus lewat POST + _method=PUT
        $new = $this->post("/api/creator-studio/media/{$created['id']}",
            ['_method' => 'PUT', 'thumbnail' => UploadedFile::fake()->image('b.png')], $h)
            ->assertOk()->json('data.thumbnail_path');

        Storage::disk('public')->assertMissing($old);
        Storage::disk('public')->assertExists($new);

        $this->deleteJson("/api/creator-studio/media/{$created['id']}", [], $h)->assertOk();
        Storage::disk('public')->assertMissing($new);
    }

    // ---------- Koleksi: user hanya boleh koleksinya sendiri ----------

    public function test_user_hanya_boleh_mengelola_koleksi_sendiri(): void
    {
        $andi = User::factory()->create();
        $budi = User::factory()->create();
        $media = Media::create($this->mediaPayload());
        $h = $this->auth($this->tokenFor($andi));

        $this->postJson("/api/users/{$andi->id}/collection", ['media_id' => $media->id], $h)->assertCreated();
        $this->getJson("/api/users/{$andi->id}/collection", $h)->assertOk()->assertJsonCount(1, 'data');
        $this->getJson("/api/users/{$budi->id}/collection", $h)->assertStatus(403);
        $this->postJson("/api/users/{$budi->id}/collection", ['media_id' => $media->id], $h)->assertStatus(403);
    }
}
