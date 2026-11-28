<?php

namespace CarlosDev\ModelChangeLogger\Tests\Feature;

use CarlosDev\ModelChangeLogger\Models\ModelChange;
use CarlosDev\ModelChangeLogger\Tests\Models\Post;
use CarlosDev\ModelChangeLogger\Tests\Models\UuidPost;
use CarlosDev\ModelChangeLogger\Tests\TestCase;

class TracksChangesTest extends TestCase
{
    public function test_it_logs_create_as_json(): void
    {
        Post::create([
            'title' => 'Hello World',
            'content' => 'First post',
        ]);

        $change = ModelChange::where('event', 'created')->first();

        $this->assertNotNull($change);
        $this->assertNull($change->old_value);

        $newValue = json_decode($change->new_value, true);
        $this->assertSame('Hello World', $newValue['title']);
        $this->assertSame('First post', $newValue['content']);
    }

    public function test_it_logs_update_as_json(): void
    {
        $post = Post::create([
            'title' => 'Old title',
            'content' => 'Body',
        ]);

        $post->update(['title' => 'New title']);

        $change = ModelChange::where('event', 'updated')->first();

        $this->assertNotNull($change);

        $oldValue = json_decode($change->old_value, true);
        $newValue = json_decode($change->new_value, true);

        $this->assertSame(['title' => 'Old title'], $oldValue);
        $this->assertSame(['title' => 'New title'], $newValue);
    }

    public function test_it_logs_delete_snapshot_in_old_value(): void
    {
        $post = Post::create([
            'title' => 'To delete',
            'content' => 'Body',
        ]);

        $post->delete();

        $change = ModelChange::where('event', 'deleted')->first();

        $this->assertNotNull($change);
        $this->assertNull($change->new_value);

        $oldValue = json_decode($change->old_value, true);
        $this->assertSame('To delete', $oldValue['title']);
        $this->assertSame('Body', $oldValue['content']);
    }

    public function test_it_excludes_hidden_attributes(): void
    {
        $post = Post::create(['title' => 'Hi', 'secret' => 'hash']);
        $post->update(['secret' => 'other']);
        $post->delete();

        $this->assertSame(0, ModelChange::where('event', 'updated')->count());
        foreach (ModelChange::all() as $change) {
            $this->assertStringNotContainsString('hash', (string) $change->old_value . $change->new_value);
        }
    }

    public function test_it_does_not_log_cancelled_update(): void
    {
        $post = Post::create(['title' => 'Old title']);
        Post::updating(fn () => false);

        $post->update(['title' => 'New title']);

        $this->assertSame(0, ModelChange::where('event', 'updated')->count());
    }

    public function test_it_supports_uuid_keys(): void
    {
        $post = UuidPost::create(['title' => 'Uuid']);

        $this->assertSame($post->id, ModelChange::where('event', 'created')->value('model_id'));
    }
}
