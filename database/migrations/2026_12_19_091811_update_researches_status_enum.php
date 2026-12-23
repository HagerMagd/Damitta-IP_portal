<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('researches', function (Blueprint $table) {
            $table->enum('status', [
                'pending',
                'under_review',
                'revision_required',
                'committee_review',
                'approved',
                'rejected',
            ])->change();
        });
    }

    public function down(): void
    {
        Schema::table('researches', function (Blueprint $table) {
            $table->enum('status', [
                'pending',
                'under_review',
                'approved',
                'rejected',
            ])->change();
        });
    }
};
