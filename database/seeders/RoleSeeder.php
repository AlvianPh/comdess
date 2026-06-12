<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run()
    {
        collect(['admin','teacher','kurikulum','student','parent'])
            ->each(fn($role) => Role::firstOrCreate(['name'=>$role]));
    }
}
