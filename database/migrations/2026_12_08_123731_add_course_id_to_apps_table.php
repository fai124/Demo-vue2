<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('apps', function (Blueprint $table) {
            $table->foreignId('course_id')->after('user_id')->nullable()->constrained()->onDelete('cascade');
        });

        $apps = DB::table('apps')->get();
        foreach ($apps as $app) {
            $course = DB::table('courses')->where('name', $app->course_name)->first();
            if ($course) {
                DB::table('apps')->where('id', $app->id)->update(['course_id' => $course->id]);
            }
        }

        Schema::table('apps', function (Blueprint $table) {
            $table->dropColumn('course_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('apps', function (Blueprint $table) {
            $table->string('course_name')->after('user_id');
            $table->dropForeign(['course_id']);
            $table->dropColumn('course_id');
        });
    }
};
