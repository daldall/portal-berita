<?php

namespace Tests\Feature;

use App\Models\Categories;
use App\Models\News;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ContributorSubmissionWorkflowTest extends TestCase
{
    public function test_guest_cannot_access_contributor_routes()
    {
        $this->get('/my-articles')->assertRedirect('/login');
        $this->get('/my-articles/create')->assertRedirect('/login');
    }

    public function test_member_can_submit_article_and_it_waits_for_admin_approval()
    {
        // 1. Create a regular member
        $member = User::updateOrCreate(
            ['email' => 'contributor@portalberita.com'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password123'),
                'role' => 'member',
            ]
        );

        $category = Categories::first();

        // 2. Member visits submission form
        $this->actingAs($member)
            ->get('/my-articles/create')
            ->assertStatus(200)
            ->assertSee('Kirim Naskah Berita');

        // 3. Member submits the article
        $fakeImage = UploadedFile::fake()->image('komputasi.jpg', 600, 400);

        $response = $this->actingAs($member)->post('/my-articles', [
            'title' => 'Inovasi Komputasi Kuantum Terapan Tahun 2026',
            'category_id' => $category->id,
            'content' => '<p>Artikel panjang mendalam mengenai perkembangan komputasi kuantum terapan dalam enkripsi pasca kuantum.</p>',
            'thumbnail' => $fakeImage,
            'meta_description' => 'Eksplorasi algoritma enkripsi pasca kuantum.',
            'tags' => ['Keamanan Siber', 'Komputasi'],
        ]);

        $response->assertRedirect('/my-articles');

        // 4. Verify article is stored with status 'pending'
        $submittedNews = News::where('title', 'Inovasi Komputasi Kuantum Terapan Tahun 2026')->first();
        $this->assertNotNull($submittedNews);
        $this->assertEquals('pending', $submittedNews->status);
        $this->assertEquals($member->id, $submittedNews->user_id);

        // 5. Verify public cannot see the pending article
        $this->get('/')->assertDontSee('Inovasi Komputasi Kuantum Terapan Tahun 2026');

        // 6. Admin logs in, sees the pending article in dashboard and approves it
        $admin = User::where('role', 'admin')->first();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertStatus(200)
            ->assertSee('Menunggu Persetujuan');

        $approveResponse = $this->actingAs($admin)->post('/admin/news/' . $submittedNews->id . '/approve');
        $approveResponse->assertSessionHas('success');

        // 7. Verify status is now 'published'
        $submittedNews->refresh();
        $this->assertEquals('published', $submittedNews->status);
        $this->assertNotNull($submittedNews->published_at);

        // 8. Public can now see the approved article on the homepage
        $this->get('/')->assertSee('Inovasi Komputasi Kuantum Terapan Tahun 2026');

        // Clean up
        $submittedNews->delete();
    }
}
