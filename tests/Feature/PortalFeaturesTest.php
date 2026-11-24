<?php

namespace Tests\Feature;

use App\Models\Categories;
use App\Models\News;
use App\Models\Page;
use App\Models\Tag;
use App\Models\User;
use Tests\TestCase;

class PortalFeaturesTest extends TestCase
{
    public function test_homepage_loads_successfully()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('TECH BROADSHEET');
    }

    public function test_article_detail_page_loads_with_seo_and_author()
    {
        $article = News::published()->first();
        if ($article) {
            $response = $this->get('/news/' . $article->slug);
            $response->assertStatus(200);
            $response->assertSee($article->title);
            $response->assertSee('NewsArticle');
        }
    }

    public function test_category_archive_loads_successfully()
    {
        $category = Categories::first();
        if ($category) {
            $response = $this->get('/category/' . $category->slug);
            $response->assertStatus(200);
            $response->assertSee($category->name);
        }
    }

    public function test_tag_archive_loads_successfully()
    {
        $tag = Tag::first();
        if ($tag) {
            $response = $this->get('/tag/' . $tag->slug);
            $response->assertStatus(200);
            $response->assertSee($tag->name);
        }
    }

    public function test_search_feature_works()
    {
        $response = $this->get('/search?q=teknologi');
        $response->assertStatus(200);
        $response->assertSee('Hasil Pencarian');
    }

    public function test_mandatory_adsense_pages_load_successfully()
    {
        $this->get('/about')->assertStatus(200)->assertSee('Tentang');
        $this->get('/contact')->assertStatus(200)->assertSee('Kontak');
        $this->get('/privacy-policy')->assertStatus(200)->assertSee('Kebijakan Privasi');
        $this->get('/editorial-policy')->assertStatus(200)->assertSee('Pedoman Editorial');
    }

    public function test_sitemap_xml_is_generated()
    {
        $response = $this->get('/sitemap.xml');
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/xml; charset=UTF-8');
        $response->assertSee('urlset');
    }

    public function test_admin_routes_are_protected_from_guests()
    {
        $response = $this->get('/admin');
        $response->assertRedirect('/login');
    }

    public function test_admin_can_access_dashboard()
    {
        $admin = User::where('role', 'admin')->first();
        if ($admin) {
            $response = $this->actingAs($admin)->get('/admin');
            $response->assertStatus(200);
            $response->assertSee('Pusat Kendali Redaksi');
        }
    }
}
