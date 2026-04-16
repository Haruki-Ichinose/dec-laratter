<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tweets', function (Blueprint $table) {
            $table->string('title')->nullable()->after('user_id');
            $table->text('body')->nullable()->after('title');
            $table->string('log_type')->default('build')->after('body');
            $table->string('visibility')->default('public')->after('log_type');
            $table->string('project_name')->nullable()->after('visibility');
            $table->date('worked_on')->nullable()->after('project_name');
            $table->string('problem_title')->nullable()->after('worked_on');
            $table->string('problem_url')->nullable()->after('problem_title');
            $table->string('contest_name')->nullable()->after('problem_url');
            $table->string('difficulty_label')->nullable()->after('contest_name');
            $table->string('language')->nullable()->after('difficulty_label');
            $table->string('result_status')->nullable()->after('language');
            $table->string('review_status')->nullable()->after('result_status');
            $table->date('next_review_on')->nullable()->after('review_status');
        });

        DB::table('tweets')->update([
            'title' => DB::raw('tweet'),
            'body' => DB::raw('description'),
            'worked_on' => DB::raw('DATE(created_at)'),
        ]);
    }

    public function down(): void
    {
        Schema::table('tweets', function (Blueprint $table) {
            $table->dropColumn([
                'title',
                'body',
                'log_type',
                'visibility',
                'project_name',
                'worked_on',
                'problem_title',
                'problem_url',
                'contest_name',
                'difficulty_label',
                'language',
                'result_status',
                'review_status',
                'next_review_on',
            ]);
        });
    }
};
