<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_published_posts()
    {
        Post::factory()->count(3)->create();
        Post::factory()->create(['published_at' => null]);

        $this->getJson('/api/posts')->assertOk()->assertJsonCount(3, 'data');
    }

    public function test_can_create_post_with_unique_slug()
    {
        $payload = ['title' => 'Hello World', 'body' => 'First post body.'];

        $this->postJson('/api/posts', $payload)->assertCreated()->assertJsonPath('slug', 'hello-world');
        $this->postJson('/api/posts', $payload)->assertCreated()->assertJsonPath('slug', 'hello-world-2');
    }

    public function test_create_post_validates_input()
    {
        $this->postJson('/api/posts', ['title' => ''])->assertStatus(422);
    }

    public function test_can_update_and_delete_post()
    {
        $post = Post::factory()->create();

        $this->putJson('/api/posts/' . $post->id, ['title' => 'Updated', 'body' => 'New body'])
            ->assertOk()->assertJsonPath('title', 'Updated');

        $this->deleteJson('/api/posts/' . $post->id)->assertNoContent();
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }
}
