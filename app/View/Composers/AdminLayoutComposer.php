<?php

namespace App\View\Composers;

use App\Models\VillageProfile;
use Illuminate\View\View;

class AdminLayoutComposer
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function compose(View $view): void
    {
        $villageProfile = VillageProfile::query()->first()
            ?? VillageProfile::defaultProfile();

        $view->with('villageProfile', $villageProfile);
    }
}
