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
        fn(mixed $argument, string $ability): bool => $gate->allows($ability, $argument),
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

it('rejects a head of family from another family card', function () {
    $superAdmin = User::factory()->create(['role' => 'Super Admin']);
    $familyCard = FamilyCard::factory()->create();
    $otherFamilyCard = FamilyCard::factory()->create();
    $resident = Resident::factory()->create([
        'family_card_id' => $otherFamilyCard->id,
    ]);

    $this->actingAs($superAdmin)
        ->put(route('admin.family-card.update', $familyCard), [
            'no_kk' => $familyCard->no_kk,
            'head_of_family_id' => $resident->id,
            'address' => $familyCard->address,
            'rt' => $familyCard->rt,
            'rw' => $familyCard->rw,
            'hamlet' => $familyCard->hamlet,
            'village' => $familyCard->village,
            'district' => $familyCard->district,
            'regency' => $familyCard->regency,
            'province' => $familyCard->province,
            'status' => $familyCard->status,
        ])
        ->assertSessionHasErrors('head_of_family_id');

    expect($familyCard->fresh()->head_of_family_id)->toBeNull();
});

it('allows a family card member to be selected as head of family', function () {
    $superAdmin = User::factory()->create(['role' => 'Super Admin']);
    $familyCard = FamilyCard::factory()->create();
    $resident = Resident::factory()->create([
        'family_card_id' => $familyCard->id,
    ]);

    $this->actingAs($superAdmin)
        ->put(route('admin.family-card.update', $familyCard), [
            'no_kk' => $familyCard->no_kk,
            'head_of_family_id' => $resident->id,
            'address' => $familyCard->address,
            'rt' => $familyCard->rt,
            'rw' => $familyCard->rw,
            'hamlet' => $familyCard->hamlet,
            'village' => $familyCard->village,
            'district' => $familyCard->district,
            'regency' => $familyCard->regency,
            'province' => $familyCard->province,
            'status' => $familyCard->status,
        ])
        ->assertRedirect(route('admin.family-card.index'));

    expect($familyCard->fresh()->head_of_family_id)->toBe($resident->id);
});

it('guides adding a family card member before setting the head of family', function () {
    $superAdmin = User::factory()->create(['role' => 'Super Admin']);
    $familyCard = FamilyCard::factory()->create();

    $this->actingAs($superAdmin)
        ->get(route('admin.family-card.edit', $familyCard))
        ->assertOk()
        ->assertSee(route('admin.family-card.edit', [
            'familyCard' => $familyCard,
            'add_resident' => 1,
        ]));

    $this->get(route('admin.resident.create', ['family_card_id' => $familyCard->id]))
        ->assertOk()
        ->assertViewHas('selectedFamilyCardId', $familyCard->id);

    $this->post(route('admin.resident.store'), [
        'nik' => '1234567890123456',
        'family_card_id' => $familyCard->id,
        'return_to_family_card_id' => $familyCard->id,
        'name' => 'Nama Penduduk',
        'place_of_birth' => 'Minahasa',
        'date_of_birth' => '1990-01-01',
        'gender' => 'Laki-laki',
        'religion' => 'Kristen',
        'marital_status' => 'Belum Kawin',
        'occupation' => 'Petani',
        'status' => 'Aktif',
    ])
        ->assertRedirect(route('admin.family-card.edit', $familyCard));

    $this->assertDatabaseHas('residents', [
        'nik' => '1234567890123456',
        'family_card_id' => $familyCard->id,
    ]);
});

it('allows admins to manage residents from the family card edit page', function () {
    $admin = User::factory()->create(['role' => 'Admin']);
    $familyCard = FamilyCard::factory()->create();
    $resident = Resident::factory()->create([
        'family_card_id' => $familyCard->id,
    ]);

    $this->actingAs($admin)
        ->get(route('admin.family-card.edit', $familyCard))
        ->assertOk()
        ->assertSee($resident->nik)
        ->assertSee($resident->place_of_birth)
        ->assertSee($resident->gender)
        ->assertSee($resident->religion)
        ->assertSee($resident->marital_status)
        ->assertSee($resident->occupation)
        ->assertSee(route('admin.family-card.edit', [
            'familyCard' => $familyCard,
            'edit_resident' => $resident->id,
        ]))
        ->assertDontSee(route('admin.resident.destroy', $resident));

    $this->get(route('admin.family-card.edit', [
        'familyCard' => $familyCard,
        'add_resident' => 1,
    ]))
        ->assertOk()
        ->assertSee(route('admin.resident.store'));

    $this->post(route('admin.resident.store'), [
        'nik' => '1234567890123456',
        'family_card_id' => $familyCard->id,
        'return_to_family_card_id' => $familyCard->id,
        'name' => 'Nama Anggota Baru',
        'place_of_birth' => 'Minahasa',
        'date_of_birth' => '1990-01-01',
        'gender' => 'Laki-laki',
        'religion' => 'Kristen',
        'marital_status' => 'Belum Kawin',
        'occupation' => 'Petani',
        'status' => 'Aktif',
    ])
        ->assertRedirect(route('admin.family-card.edit', $familyCard));

    $this->assertDatabaseHas('residents', [
        'nik' => '1234567890123456',
        'family_card_id' => $familyCard->id,
    ]);
});

it('allows admins to edit a family card resident without leaving the page', function () {
    $admin = User::factory()->create(['role' => 'Admin']);
    $familyCard = FamilyCard::factory()->create();
    $resident = Resident::factory()->create([
        'family_card_id' => $familyCard->id,
    ]);

    $this->actingAs($admin)
        ->get(route('admin.family-card.edit', [
            'familyCard' => $familyCard,
            'edit_resident' => $resident->id,
        ]))
        ->assertOk()
        ->assertSee(route('admin.resident.update', $resident));

    $this->put(route('admin.resident.update', $resident), [
        'nik' => $resident->nik,
        'family_card_id' => $familyCard->id,
        'return_to_family_card_id' => $familyCard->id,
        'name' => 'Nama Diperbarui',
        'place_of_birth' => $resident->place_of_birth,
        'date_of_birth' => $resident->date_of_birth->format('Y-m-d'),
        'gender' => $resident->gender,
        'blood_type' => $resident->blood_type,
        'religion' => $resident->religion,
        'marital_status' => $resident->marital_status,
        'occupation' => $resident->occupation,
        'status' => $resident->status,
    ])
        ->assertRedirect(route('admin.family-card.edit', $familyCard));

    $this->assertDatabaseHas('residents', [
        'id' => $resident->id,
        'name' => 'Nama Diperbarui',
        'family_card_id' => $familyCard->id,
    ]);
});

it('allows only super admins to delete residents from the family card edit page', function () {
    $familyCard = FamilyCard::factory()->create();
    $resident = Resident::factory()->create([
        'family_card_id' => $familyCard->id,
    ]);

    $admin = User::factory()->create(['role' => 'Admin']);

    $this->actingAs($admin)
        ->delete(route('admin.resident.destroy', $resident), [
            'return_to_family_card_id' => $familyCard->id,
        ])
        ->assertForbidden();

    $this->assertModelExists($resident);

    $superAdmin = User::factory()->create(['role' => 'Super Admin']);

    $this->actingAs($superAdmin)
        ->get(route('admin.family-card.edit', $familyCard))
        ->assertOk()
        ->assertSee(route('admin.resident.destroy', $resident));

    $this->delete(route('admin.resident.destroy', $resident), [
        'return_to_family_card_id' => $familyCard->id,
    ])
        ->assertRedirect(route('admin.family-card.edit', $familyCard));

    $this->assertDatabaseMissing('residents', [
        'id' => $resident->id,
    ]);
});

it('forbids operators from managing family card residents on the edit page', function () {
    $operator = User::factory()->create(['role' => 'Operator']);
    $familyCard = FamilyCard::factory()->create();

    $this->actingAs($operator)
        ->get(route('admin.family-card.edit', $familyCard))
        ->assertForbidden();
});

it('clears the previous family head when a resident moves to another family card', function () {
    $superAdmin = User::factory()->create(['role' => 'Super Admin']);
    $previousFamilyCard = FamilyCard::factory()->create();
    $newFamilyCard = FamilyCard::factory()->create();
    $resident = Resident::factory()->create([
        'family_card_id' => $previousFamilyCard->id,
    ]);
    $previousFamilyCard->update(['head_of_family_id' => $resident->id]);

    $this->actingAs($superAdmin)
        ->put(route('admin.resident.update', $resident), [
            'nik' => $resident->nik,
            'family_card_id' => $newFamilyCard->id,
            'name' => $resident->name,
            'place_of_birth' => $resident->place_of_birth,
            'date_of_birth' => $resident->date_of_birth->format('Y-m-d'),
            'gender' => $resident->gender,
            'blood_type' => $resident->blood_type,
            'religion' => $resident->religion,
            'marital_status' => $resident->marital_status,
            'occupation' => $resident->occupation,
            'status' => $resident->status,
        ])
        ->assertRedirect(route('admin.resident.index'));

    expect($resident->fresh()->family_card_id)->toBe($newFamilyCard->id);
    expect($previousFamilyCard->fresh()->head_of_family_id)->toBeNull();
});

it('accepts three-digit RT and RW values without removing leading zeros', function () {
    $superAdmin = User::factory()->create(['role' => 'Super Admin']);

    $this->actingAs($superAdmin)
        ->post(route('admin.family-card.store'), [
            'no_kk' => '1234567890123456',
            'address' => 'Jalan Desa',
            'rt' => '001',
            'rw' => '009',
            'hamlet' => 'Dusun Satu',
            'village' => 'Kali Selatan',
            'district' => 'Pineleng',
            'regency' => 'Minahasa',
            'province' => 'Sulawesi Utara',
            'status' => 'Aktif',
        ])
        ->assertRedirect(route('admin.family-card.index'));

    $this->assertDatabaseHas('family_cards', [
        'no_kk' => '1234567890123456',
        'rt' => '001',
        'rw' => '009',
    ]);
});

it('rejects RT and RW values that are not exactly three digits', function () {
    $superAdmin = User::factory()->create(['role' => 'Super Admin']);
    $familyCard = FamilyCard::factory()->create();

    $this->actingAs($superAdmin)
        ->put(route('admin.family-card.update', $familyCard), [
            'no_kk' => $familyCard->no_kk,
            'address' => $familyCard->address,
            'rt' => '01',
            'rw' => '0001',
            'hamlet' => $familyCard->hamlet,
            'village' => $familyCard->village,
            'district' => $familyCard->district,
            'regency' => $familyCard->regency,
            'province' => $familyCard->province,
            'status' => $familyCard->status,
        ])
        ->assertSessionHasErrors(['rt', 'rw']);

    expect($familyCard->fresh()->rt)->toBe($familyCard->rt);
    expect($familyCard->fresh()->rw)->toBe($familyCard->rw);

    $this->post(route('admin.family-card.store'), [
        'no_kk' => '9876543210987654',
        'address' => 'Jalan Desa',
        'rt' => '01',
        'rw' => '0001',
        'hamlet' => 'Dusun Satu',
        'village' => 'Kali Selatan',
        'district' => 'Pineleng',
        'regency' => 'Minahasa',
        'province' => 'Sulawesi Utara',
        'status' => 'Aktif',
    ])
        ->assertSessionHasErrors(['rt', 'rw']);

    $this->assertDatabaseMissing('family_cards', [
        'no_kk' => '9876543210987654',
    ]);
});
