<?php

namespace Tests\Feature;

use App\Models\Categories;
use App\Models\News;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    public function test_admin_can_create_new_category_via_admin_panel()
    {
        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            $admin = User::create([
                'name' => 'Admin Redaksi',
                'email' => 'admin_cat_' . time() . '@example.com',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]);
        }

        $catName = 'Investigasi Khusus ' . time();
        $response = $this->actingAs($admin)->post('/admin/categories', [
            'name' => $catName,
            'slug' => '',
            'description' => 'Laporan investigasi mendalam tim jurnalis.',
        ]);

        $response->assertRedirect('/admin/categories');

        $created = Categories::where('name', $catName)->first();
        $this->assertNotNull($created);
        $this->assertEquals(Str::slug($catName), $created->slug);

        // Clean up
        $created->delete();
    }

    public function test_contributor_can_create_new_custom_category_inline_when_submitting_article()
    {
        $member = User::updateOrCreate(
            ['email' => 'contributor_cat@portalberita.com'],
            [
                'name' => 'Wartawan Lapangan',
                'password' => Hash::make('password123'),
                'role' => 'member',
            ]
        );

        $customCatName = 'Hukum & Keadilan ' . time();
        $fakeImage = UploadedFile::fake()->image('hukum.jpg', 600, 400);

        $response = $this->actingAs($member)->post('/my-articles', [
            'title' => 'Ulasan Putusan Hakim Terkait Regulasi Siber ' . time(),
            'new_category' => $customCatName,
            'content' => '<p>Analisis komprehensif mengenai implikasi hukum pada perlindungan data pribadi dan kebebasan sipil di era digital.</p>',
            'thumbnail' => $fakeImage,
            'meta_description' => 'Tinjauan kritis putusan regulasi privasi siber.',
            'tags' => ['Hukum', 'Regulasi'],
        ]);

        $response->assertRedirect('/my-articles');

        // Check that category was created automatically
        $category = Categories::where('name', $customCatName)->first();
        $this->assertNotNull($category);

        // Check article is associated with this newly created category
        $article = News::where('category_id', $category->id)->first();
        $this->assertNotNull($article);
        $this->assertEquals('pending', $article->status);

        // Clean up
        $article->delete();
        $category->delete();
    }
}
