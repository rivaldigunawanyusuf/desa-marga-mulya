<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('village_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('village_name');
            $table->string('subdistrict_name');
            $table->string('regency_name');
            $table->string('province_name');
            $table->string('tagline');
            $table->string('hero_title');
            $table->text('hero_subtitle');
            $table->string('hero_media')->nullable();
            $table->enum('hero_media_type', ['photo', 'video'])->default('photo');
            $table->string('hero_video')->nullable();
            $table->longText('history');
            $table->text('vision');
            $table->longText('mission');
            $table->longText('geographic_info');
            $table->string('kampung_list');
            $table->string('area_size');
            $table->string('adm4_code')->default('36.03.08.2008');
            $table->string('postal_code', 10)->default('15530');
            $table->decimal('latitude', 10, 7)->default(-6.0364338);
            $table->decimal('longitude', 10, 7)->default(106.5317341);
            $table->string('official_website_url')->nullable();
            $table->string('area_bps_km2')->nullable();
            $table->string('area_monografi_ha')->nullable();
            $table->string('area_podes_km2')->nullable();
            $table->unsignedInteger('population')->default(0);
            $table->unsignedInteger('population_bps')->nullable();
            $table->string('population_bps_note')->nullable();
            $table->unsignedInteger('male_population')->nullable();
            $table->unsignedInteger('female_population')->nullable();
            $table->unsignedSmallInteger('rw_count')->default(0);
            $table->unsignedSmallInteger('rt_count')->default(0);
            $table->unsignedInteger('farmer_count')->default(0);
            $table->string('stats_source_note');
            $table->unsignedSmallInteger('idm_year')->default(2024);
            $table->string('idm_status')->default('Maju');
            $table->string('idm_score')->default('0,7473');
            $table->json('livelihood_breakdown_json')->nullable();
            $table->string('bumdes_name');
            $table->string('bumdes_leader')->nullable();
            $table->string('bumdes_whatsapp')->nullable();
            $table->text('bumdes_description');
            $table->text('bumdes_case_summary')->nullable();
            $table->text('poktan_info');
            $table->text('field_quote')->nullable();
            $table->string('field_quote_attribution')->nullable();
            $table->text('address');
            $table->string('operating_hours');
            $table->string('weekend_note');
            $table->text('transport_note');
            $table->string('phone')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('email')->nullable();
            $table->string('contact_note')->nullable();
            $table->text('maps_embed_url')->nullable();
            $table->text('footer_about');
            $table->boolean('ai_enabled')->default(true);
            $table->string('seo_meta_title', 70)->nullable();
            $table->string('seo_meta_description', 170)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('village_profiles');
    }
};
