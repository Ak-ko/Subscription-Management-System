<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('subscriptions')->update(['currency' => 'MYR']);
    }

    public function down(): void
    {
        //
    }
};
