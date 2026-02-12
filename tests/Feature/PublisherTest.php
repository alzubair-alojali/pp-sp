<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TestCase;

class PublisherTest extends TestCase
{
    /**
     * Test the pipeline processes content correctly.
     */
    public function test_pipeline_processes_content_correctly()
    {
        $response = $this->postJson('/api/publish', [
            'content' => 'This is a badword post.',
            'platform' => 'wordpress',
        ]);

        $response->assertStatus(200)
            ->assertJson(function (AssertableJson $json) {
                $json->where('status', true)
                    ->where('platform', 'WordPress')
                    ->where('content', '<p>This is a *** post.</p>' . "\n\n" . '#Laravel #PHP #DesignPatterns')
                    ->etc();
            });
    }

    /**
     * Test strategy selection: Twitter success.
     */
    public function test_twitter_strategy_success()
    {
        $content = 'Short tweet.';
        $response = $this->postJson('/api/publish', [
            'content' => $content,
            'platform' => 'twitter',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => true,
                'platform' => 'Twitter',
            ]);
    }

    /**
     * Test strategy selection: Twitter validation failure (too long).
     */
    public function test_twitter_strategy_failure_too_long()
    {
        // 300 characters
        $longContent = str_repeat('a', 300);

        $response = $this->postJson('/api/publish', [
            'content' => $longContent,
            'platform' => 'twitter',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => false,
                'message' => 'Tweet too long! Max 280 characters.',
                'platform' => 'Twitter',
            ]);
    }

    /**
     * Test invalid platform.
     */
    public function test_invalid_platform()
    {
        $response = $this->postJson('/api/publish', [
            'content' => 'Test',
            'platform' => 'invalid-platform',
        ]);

        $response->assertStatus(422) // Validation error
            ->assertJsonValidationErrors(['platform']);
    }
}
