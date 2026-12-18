<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_landing_page_renders_with_an_empty_database(): void
    {
        Schema::create('complaints', function (Blueprint $table): void {
            $table->id();
            $table->string('status');
            $table->timestamps();
        });

        Schema::create('complaint_categories', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->boolean('is_active');
            $table->timestamps();
        });

        Schema::create('announcements', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->text('content');
            $table->string('status');
            $table->timestamp('published_at')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Satu Laporan');
    }
}
