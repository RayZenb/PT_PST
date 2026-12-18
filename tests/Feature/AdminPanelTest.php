<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\CompanyProfile;
use App\Models\ContactMessage;
use App\Models\Gallery;
use App\Models\News;
use App\Models\SiteSetting;
use App\Models\User;
use App\Support\IdCipher;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use DatabaseTransactions;

    private User $admin;

    private User $editor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'name' => 'Admin Test',
            'email' => 'admin-test@example.com',
            'password' => Hash::make('PratamaAdmin#2026'),
            'role' => 'admin',
        ]);

        $this->editor = User::factory()->create([
            'name' => 'Editor Test',
            'email' => 'editor-test@example.com',
            'password' => Hash::make('PratamaEditor#2026'),
            'role' => 'editor',
        ]);

        if (SiteSetting::query()->doesntExist()) {
            SiteSetting::create([
                'company_name' => 'PT Pratama Solusi Teknologi',
                'email' => 'office@pratamatechsolution.co.id',
            ]);
        }

        if (CompanyProfile::query()->doesntExist()) {
            CompanyProfile::create([
                'about' => 'Tentang perusahaan.',
                'goal' => 'Tujuan perusahaan.',
                'vision' => 'Visi perusahaan.',
                'mission' => "Misi 1\nMisi 2",
            ]);
        }
    }

    public function test_public_pages_still_return_ok(): void
    {
        $this->get('/')->assertOk();
        $this->get('/profil')->assertOk();
        $this->get('/berita')->assertOk();
        $this->get('/galeri')->assertOk();
        $this->get('/kontak')->assertOk();
    }

    public function test_guests_are_redirected_to_login_from_admin_routes(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
        $this->get('/admin/news')->assertRedirect(route('login'));
        $this->get('/admin/users')->assertRedirect(route('login'));
        $this->get('/admin/settings')->assertRedirect(route('login'));
    }

    public function test_login_and_logout_flow(): void
    {
        $this->get('/login')->assertOk();

        $this->post('/login', [
            'email' => 'admin-test@example.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->post('/login', [
            'email' => 'admin-test@example.com',
            'password' => 'PratamaAdmin#2026',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($this->admin);

        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_role_middleware_restricts_editor_from_admin_only_routes(): void
    {
        $this->actingAs($this->editor);

        $this->get('/admin/dashboard')->assertOk();
        $this->get('/admin/news')->assertOk();
        $this->get('/admin/news/create')->assertOk();
        $this->get('/admin/categories')->assertOk();
        $this->get('/admin/categories/create')->assertOk();
        $this->get('/admin/profile')->assertOk();
        $this->get('/admin/galleries')->assertOk();
        $this->get('/admin/galleries/create')->assertOk();
        $this->get('/admin/messages')->assertOk();

        $this->get('/admin/users')->assertForbidden();
        $this->get('/admin/users/create')->assertForbidden();
        $this->get('/admin/settings')->assertForbidden();
        $this->put('/admin/settings', ['company_name' => 'Test'])->assertForbidden();

        $this->actingAs($this->admin);
        $this->get('/admin/users')->assertOk();
        $this->get('/admin/users/create')->assertOk();
        $this->get('/admin/settings')->assertOk();
    }

    public function test_encrypted_id_returns_404_for_plain_or_invalid_tokens(): void
    {
        $category = Category::create(['name' => 'Teknologi Uji', 'slug' => 'teknologi-uji-'.uniqid()]);
        $news = News::create([
            'title' => 'Artikel Uji',
            'slug' => 'artikel-uji-'.uniqid(),
            'category_id' => $category->id,
            'user_id' => $this->admin->id,
            'content' => '<p>Konten</p>',
            'status' => 'published',
            'published_at' => now(),
        ]);
        $gallery = Gallery::create([
            'title' => 'Galeri Uji',
            'type' => 'photo',
            'file_path' => 'images/test.svg',
        ]);
        $message = ContactMessage::create([
            'name' => 'Pengunjung',
            'email' => 'pengunjung@example.com',
            'subject' => 'Tanya ERP',
            'message' => 'Halo kami butuh konsultasi ERP.',
            'is_read' => false,
        ]);

        $this->actingAs($this->admin);

        // Plain numeric IDs or tampered tokens must fail with 404
        $this->get("/admin/categories/{$category->id}/edit")->assertNotFound();
        $this->get("/admin/news/{$news->id}/edit")->assertNotFound();
        $this->get('/admin/news/invalid-token-123/edit')->assertNotFound();
        $this->get("/admin/galleries/{$gallery->id}/edit")->assertNotFound();
        $this->get("/admin/messages/{$message->id}")->assertNotFound();
        $this->get("/admin/users/{$this->editor->id}/edit")->assertNotFound();

        // Valid encrypted IDs succeed
        $this->get(route('admin.categories.edit', $category->encryptedId()))->assertOk();
        $this->get(route('admin.news.edit', $news->encryptedId()))->assertOk();
        $this->get(route('admin.galleries.edit', $gallery->encryptedId()))->assertOk();
        $this->get(route('admin.messages.show', $message->encryptedId()))->assertOk();
        $this->get(route('admin.users.edit', $this->editor->encryptedId()))->assertOk();

        $this->assertTrue($message->fresh()->is_read);

        $this->patch(route('admin.messages.toggle-read', $message->encryptedId()))->assertRedirect();
        $this->assertFalse($message->fresh()->is_read);

        $this->assertSame($news->id, IdCipher::decryptOrFail($news->encryptedId()));
    }

    public function test_user_password_validation_requires_uppercase_number_and_symbol(): void
    {
        $this->actingAs($this->admin);

        // Too short
        $this->post('/admin/users', [
            'name' => 'User Baru',
            'email' => 'baru-test@example.com',
            'role' => 'editor',
            'password' => 'Ab1!',
            'password_confirmation' => 'Ab1!',
        ])->assertSessionHasErrors('password');

        // Missing uppercase
        $this->post('/admin/users', [
            'name' => 'User Baru',
            'email' => 'baru-test@example.com',
            'role' => 'editor',
            'password' => 'lowercase1!',
            'password_confirmation' => 'lowercase1!',
        ])->assertSessionHasErrors('password');

        // Missing symbol
        $this->post('/admin/users', [
            'name' => 'User Baru',
            'email' => 'baru-test@example.com',
            'role' => 'editor',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ])->assertSessionHasErrors('password');

        // Valid strong password
        $this->post('/admin/users', [
            'name' => 'User Baru',
            'email' => 'baru-test@example.com',
            'role' => 'editor',
            'password' => 'PratamaUser#2026',
            'password_confirmation' => 'PratamaUser#2026',
        ])->assertRedirect(route('admin.users.index'));

        $created = User::where('email', 'baru-test@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('PratamaUser#2026', $created->password));
    }

    public function test_news_and_gallery_file_upload_validations_and_crud(): void
    {
        Storage::fake('public');
        $this->actingAs($this->editor);

        $category = Category::create(['name' => 'ERP Uji', 'slug' => 'erp-uji-'.uniqid()]);

        // Reject invalid thumbnail format
        $this->post('/admin/news', [
            'title' => 'Berita Upload Salah',
            'category_id' => $category->id,
            'content' => '<p>Konten berita.</p>',
            'status' => 'published',
            'thumbnail' => UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('thumbnail');

        // Accept valid jpg thumbnail
        $this->post('/admin/news', [
            'title' => 'Berita Baru Valid Uji',
            'category_id' => $category->id,
            'excerpt' => 'Ringkasan singkat',
            'content' => '<p>Konten lengkap berita.</p>',
            'status' => 'published',
            'thumbnail' => UploadedFile::fake()->image('thumb.jpg', 800, 500),
        ])->assertRedirect(route('admin.news.index'));

        $createdNews = News::where('title', 'Berita Baru Valid Uji')->firstOrFail();
        Storage::disk('public')->assertExists($createdNews->thumbnail);

        // Gallery: reject invalid photo extension
        $this->post('/admin/galleries', [
            'title' => 'Galeri Salah',
            'type' => 'photo',
            'photo_file' => UploadedFile::fake()->create('anim.gif', 100, 'image/gif'),
        ])->assertSessionHasErrors('photo_file');

        // Gallery: accept valid YouTube URL
        $this->post('/admin/galleries', [
            'title' => 'Video Profil Uji',
            'type' => 'video',
            'video_source' => 'url',
            'video_url' => 'https://www.youtube.com/watch?v=aqz-KE-bpKQ',
            'caption' => 'Video demo produk',
        ])->assertRedirect(route('admin.galleries.index'));

        $this->assertDatabaseHas('galleries', [
            'title' => 'Video Profil Uji',
            'type' => 'video',
        ]);

        // Gallery: accept valid mp4 file
        $this->post('/admin/galleries', [
            'title' => 'Video Lokal MP4 Uji',
            'type' => 'video',
            'video_source' => 'file',
            'video_file' => UploadedFile::fake()->create('demo.mp4', 1024, 'video/mp4'),
        ])->assertRedirect(route('admin.galleries.index'));

        $mp4Gallery = Gallery::where('title', 'Video Lokal MP4 Uji')->firstOrFail();
        Storage::disk('public')->assertExists($mp4Gallery->file_path);
    }
}
