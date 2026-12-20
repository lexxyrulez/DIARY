<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * People create their own diaries by registering. The demo diaries are for trying the app.
     */
    public function run(): void
    {
        $this->call(DemoSeeder::class);
    }
}
