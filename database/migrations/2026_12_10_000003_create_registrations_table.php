<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained('events')->cascadeOnDelete();
            $table->string('full_name');
            $table->string('email');
            $table->string('mobile', 20);
            $table->string('ticket_code', 64)->unique();
            $table->string('status', 32)->default('confirmed'); // confirmed | checked_in | waitlisted | cancelled
            $table->dateTime('registered_at');
            $table->dateTime('checked_in_at')->nullable();
            $table->foreignId('checked_in_by')->nullable()->constrained('staff_users')->nullOnDelete();
            $table->dateTime('undone_at')->nullable();
            $table->foreignId('undone_by')->nullable()->constrained('staff_users')->nullOnDelete();
            $table->dateTime('cancelled_at')->nullable();
            $table->timestamps();

            $table->index(['event_id', 'status']);
            $table->index(['event_id', 'email']);
        });

        // Partial unique index supported by both SQLite 3.8+ and PostgreSQL:
        // Enforces one active (non-cancelled) registration per email per event.
        if (in_array(DB::getDriverName(), ['sqlite', 'pgsql'], true)) {
            DB::statement(
                "CREATE UNIQUE INDEX registrations_active_email_unique ON registrations (event_id, email) WHERE status != 'cancelled'"
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
