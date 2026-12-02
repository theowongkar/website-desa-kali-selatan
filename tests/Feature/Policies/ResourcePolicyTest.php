<?php

use App\Models\FamilyCard;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Resident;
use App\Models\User;
use App\Models\VillageBanner;
use App\Models\VillageOfficial;
use App\Models\VillageProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;

pest()->use(RefreshDatabase::class);

dataset('resource policy access', [
    'Super Admin manages family cards' => [
        FamilyCard::class,
        'Super Admin',
        ['viewAny', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete'],
    ],
    'Admin manages family cards without delete' => [
        FamilyCard::class,
        'Admin',
        ['viewAny', 'view', 'create', 'update'],
    ],
    'Operator has no family card access' => [
        FamilyCard::class,
        'Operator',
        [],
    ],
    'Super Admin manages residents' => [
        Resident::class,
        'Super Admin',
        ['viewAny', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete'],
    ],
    'Admin manages residents without delete' => [
        Resident::class,
        'Admin',
        ['viewAny', 'view', 'create', 'update'],
    ],
    'Operator has no resident access' => [
        Resident::class,
        'Operator',
        [],
    ],
    'Super Admin manages posts' => [
        Post::class,
        'Super Admin',
        ['viewAny', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete'],
    ],
    'Admin manages posts without delete' => [
        Post::class,
        'Admin',
        ['viewAny', 'view', 'create', 'update'],
    ],
    'Operator manages posts without delete' => [
        Post::class,
        'Operator',
        ['viewAny', 'view', 'create', 'update'],
    ],
    'Super Admin manages post categories' => [
        PostCategory::class,
        'Super Admin',
        ['viewAny', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete'],
    ],
    'Admin manages post categories without delete' => [
        PostCategory::class,
        'Admin',
        ['viewAny', 'view', 'create', 'update'],
    ],
    'Operator manages post categories without delete' => [
        PostCategory::class,
        'Operator',
        ['viewAny', 'view', 'create', 'update'],
    ],
    'Super Admin manages users' => [
        User::class,
        'Super Admin',
        ['viewAny', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete'],
    ],
    'Admin reads users' => [
        User::class,
        'Admin',
        ['viewAny', 'view'],
    ],
    'Operator has no user access' => [
        User::class,
        'Operator',
        [],
    ],
    'Super Admin updates village profile' => [
        VillageProfile::class,
        'Super Admin',
        ['viewAny', 'view', 'update'],
    ],
    'Admin reads village profile' => [
        VillageProfile::class,
        'Admin',
        ['viewAny', 'view'],
    ],
    'Operator reads village profile' => [
        VillageProfile::class,
        'Operator',
        ['viewAny', 'view'],
    ],
    'Super Admin manages village officials' => [
        VillageOfficial::class,
        'Super Admin',
        ['viewAny', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete'],
    ],
    'Admin reads village officials' => [
        VillageOfficial::class,
        'Admin',
        ['viewAny', 'view'],
    ],
    'Operator reads village officials' => [
        VillageOfficial::class,
        'Operator',
        ['viewAny', 'view'],
    ],
    'Super Admin manages village banners' => [
        VillageBanner::class,
        'Super Admin',
        ['viewAny', 'view', 'create', 'update', 'delete', 'restore', 'forceDelete'],
    ],
    'Admin reads village banners' => [
        VillageBanner::class,
        'Admin',
        ['viewAny', 'view'],
    ],
    'Operator reads village banners' => [
        VillageBanner::class,
        'Operator',
        ['viewAny', 'view'],
    ],
]);

it('enforces the resource access matrix', function (string $modelClass, string $role, array $allowedAbilities) {
    $user = new User(['role' => $role]);
    $model = new $modelClass;
    $gate = Gate::forUser($user);
    $arguments = [
        'viewAny' => $modelClass,
        'view' => $model,
        'create' => $modelClass,
        'update' => $model,
        'delete' => $model,
        'restore' => $model,
        'forceDelete' => $model,
    ];

    $actualAbilities = array_keys(array_filter(
        $arguments,
        fn (mixed $argument, string $ability): bool => $gate->allows($ability, $argument),
        ARRAY_FILTER_USE_BOTH
    ));

    expect($actualAbilities)->toBe($allowedAbilities);
})->with('resource policy access');

it('forbids an operator from creating village officials', function () {
    $operator = User::factory()->make(['role' => 'Operator']);

    $this->actingAs($operator)
        ->post(route('admin.village-official.store'))
        ->assertForbidden();
});

it('forbids an admin from deleting posts', function () {
    $admin = User::factory()->create(['role' => 'Admin']);
    $category = PostCategory::factory()->create();
    $post = Post::factory()->create([
        'author_id' => $admin->id,
        'post_category_id' => $category->id,
    ]);

    $this->actingAs($admin)
        ->delete(route('admin.post.destroy', $post))
        ->assertForbidden();
});

it('forbids an operator from deleting post categories', function () {
    $operator = User::factory()->create(['role' => 'Operator']);
    $category = PostCategory::factory()->create();

    $this->actingAs($operator)
        ->delete(route('admin.post-category.destroy', $category))
        ->assertForbidden();
});

it('forbids an operator from accessing family cards', function () {
    $operator = User::factory()->make(['role' => 'Operator']);

    $this->actingAs($operator)
        ->get(route('admin.family-card.index'))
        ->assertForbidden();
});

it('forbids an operator from accessing residents', function () {
    $operator = User::factory()->make(['role' => 'Operator']);

    $this->actingAs($operator)
        ->get(route('admin.resident.index'))
        ->assertForbidden();
});
