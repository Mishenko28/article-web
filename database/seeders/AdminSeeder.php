<?php

namespace Database\Seeders;

use App\Laravel\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Seed the single admin account used to access the Admin Portal.
     */
    public function run(): void
    {
        $admin = Admin::withTrashed()->where('email', 'admin@blogs.ph')->first();

        if ($admin) {
            if ($admin->trashed()) {
                $admin->restore();
            }
            return;
        }

        if (Admin::withTrashed()->exists()) {
            return;
        }

        $admin = new Admin();
        $admin->full_name = 'Administrator';
        $admin->email = 'admin@blogs.ph';
        $admin->password = 'password';
        $admin->save();
    }
}
