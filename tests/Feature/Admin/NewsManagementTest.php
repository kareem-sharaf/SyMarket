<?php

namespace Tests\Feature\Admin;

use App\Models\News;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * News Management Tests
 * اختبارات إدارة الأخبار
 */
class NewsManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin']);
        Storage::fake('public');
    }

    /**
     * Test admin can list news
     * اختبار عرض المدير للأخبار
     */
    public function test_admin_can_list_news(): void
    {
        News::factory()->count(5)->create();

        $response = $this->actingAs($this->admin)->get('/admin/news');

        $response->assertStatus(200)
            ->assertViewHas('news');
    }

    /**
     * Test admin can create news with image
     * اختبار إنشاء المدير لخبر مع صورة
     */
    public function test_admin_can_create_news_with_image(): void
    {
        $image = UploadedFile::fake()->image('news.jpg');

        $response = $this->actingAs($this->admin)->post('/admin/news', [
            'title' => 'Test News',
            'content' => 'Test content',
            'source' => 'Test Source',
            'image' => $image,
            'published_at' => now(),
        ]);

        $response->assertRedirect('/admin/news');
        
        $this->assertDatabaseHas('news', [
            'title' => 'Test News',
        ]);

        Storage::disk('public')->assertExists('news/' . $image->hashName());
    }

    /**
     * Test admin can update news
     * اختبار تحديث المدير لخبر
     */
    public function test_admin_can_update_news(): void
    {
        $news = News::factory()->create();

        $response = $this->actingAs($this->admin)->put("/admin/news/{$news->id}", [
            'title' => 'Updated Title',
            'content' => $news->content,
            'source' => $news->source,
        ]);

        $response->assertRedirect('/admin/news');
        
        $this->assertDatabaseHas('news', [
            'id' => $news->id,
            'title' => 'Updated Title',
        ]);
    }

    /**
     * Test admin can delete news
     * اختبار حذف المدير لخبر
     */
    public function test_admin_can_delete_news(): void
    {
        $news = News::factory()->create(['image' => 'news/test.jpg']);
        Storage::disk('public')->put('news/test.jpg', 'test content');

        $response = $this->actingAs($this->admin)->delete("/admin/news/{$news->id}");

        $response->assertRedirect('/admin/news');
        
        $this->assertDatabaseMissing('news', ['id' => $news->id]);
    }
}

