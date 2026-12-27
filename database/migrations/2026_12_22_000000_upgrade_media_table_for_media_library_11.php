<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('media', function (Blueprint $table) {
            $table->uuid('uuid')->nullable()->unique()->after('model_id');
            $table->string('conversions_disk')->nullable()->after('disk');
            $table->json('generated_conversions')->nullable()->after('custom_properties');
        });

        // Older versions kept the list of generated conversions inside custom_properties.
        DB::table('media')->orderBy('id')->each(function ($media) {
            $properties = json_decode($media->custom_properties, true) ?: [];
            $generated = $properties['generated_conversions'] ?? [];
            unset($properties['generated_conversions']);

            DB::table('media')->where('id', $media->id)->update([
                'uuid' => (string) Str::uuid(),
                'conversions_disk' => $media->disk,
                'generated_conversions' => json_encode($generated),
                'custom_properties' => json_encode($properties),
            ]);
        });
    }

    public function down(): void
    {
        DB::table('media')->orderBy('id')->each(function ($media) {
            $properties = json_decode($media->custom_properties, true) ?: [];
            $properties['generated_conversions'] = json_decode($media->generated_conversions, true) ?: [];

            DB::table('media')->where('id', $media->id)->update(['custom_properties' => json_encode($properties)]);
        });

        Schema::table('media', function (Blueprint $table) {
            $table->dropUnique(['uuid']);
            $table->dropColumn(['uuid', 'conversions_disk', 'generated_conversions']);
        });
    }
};
