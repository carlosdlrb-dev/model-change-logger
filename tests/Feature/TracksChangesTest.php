<?php

namespace CarlosDev\ModelChangeLogger\Tests\Feature;

use CarlosDev\ModelChangeLogger\Models\ModelChange;
use CarlosDev\ModelChangeLogger\Tests\Models\AuditedPost;
use CarlosDev\ModelChangeLogger\Tests\Models\Post;
use CarlosDev\ModelChangeLogger\Tests\Models\SoftPost;
use CarlosDev\ModelChangeLogger\Tests\Models\UuidPost;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Foundation\Auth\User;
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

        $newValue = $change->new_value;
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

        $oldValue = $change->old_value;
        $newValue = $change->new_value;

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

        $oldValue = $change->old_value;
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
            $this->assertStringNotContainsString('hash', json_encode($change->only('old_value', 'new_value')));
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

    public function test_it_logs_soft_delete_restore_and_force_delete(): void
    {
        $post = SoftPost::create(['title' => 'Soft']);
        $post->delete();
        $post->restore();
        $post->forceDelete();

        $this->assertSame(
            ['created', 'deleted', 'restored', 'force_deleted'],
            $post->modelChanges()->orderBy('id')->pluck('event')->all()
        );
        $this->assertSame(['deleted_at' => null], ModelChange::where('event', 'restored')->value('new_value'));
    }

    public function test_it_uses_morph_map_alias(): void
    {
        Relation::morphMap(['post' => Post::class]);

        $post = Post::create(['title' => 'Mapped']);

        $this->assertSame('post', ModelChange::value('model_type'));
        $this->assertTrue($post->is(ModelChange::first()->model));

        Relation::morphMap([], false);
    }

    public function test_it_only_logs_audit_fields(): void
    {
        $post = AuditedPost::create(['title' => 'Title', 'content' => 'Body']);
        $post->update(['content' => 'Other body']);
        $post->update(['title' => 'New title', 'content' => 'Third body']);

        $this->assertSame(['title' => 'Title'], ModelChange::where('event', 'created')->value('new_value'));
        $this->assertSame(['title' => 'New title'], ModelChange::where('event', 'updated')->sole()->new_value);
    }

    public function test_it_logs_authenticated_user(): void
    {
        $this->actingAs((new User())->forceFill(['id' => 7]));

        Post::create(['title' => 'With user']);

        $change = ModelChange::first();
        $this->assertEquals(7, $change->user_id);
        $this->assertSame(User::class, $change->user_type);
    }

    public function test_it_does_not_log_update_without_changes(): void
    {
        $post = Post::create(['title' => 'Same']);
        $post->save();
        $post->update(['title' => 'Same']);

        $this->assertSame(0, ModelChange::where('event', 'updated')->count());
    }

    public function test_it_prunes_old_changes(): void
    {
        Post::create(['title' => 'Recent']);
        ModelChange::query()->update(['changed_at' => now()->subDays(10)]);
        Post::create(['title' => 'Old']);
        ModelChange::where('id', ModelChange::max('id'))->update(['changed_at' => now()->subDays(400)]);

        $this->artisan('model:prune', ['--model' => ModelChange::class])->assertSuccessful();

        $this->assertSame(['Recent'], ModelChange::pluck('new_value')->pluck('title')->all());
    }
}
