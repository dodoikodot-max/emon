<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $t) { $t->id(); $t->string('name')->unique(); $t->string('label'); $t->timestamps(); });
        Schema::create('permissions', function (Blueprint $t) { $t->id(); $t->string('name')->unique(); $t->string('label'); $t->timestamps(); });
        Schema::create('role_permission', function (Blueprint $t) { $t->foreignId('role_id')->constrained()->cascadeOnDelete(); $t->foreignId('permission_id')->constrained()->cascadeOnDelete(); $t->primary(['role_id','permission_id']); });

        Schema::create('units', function (Blueprint $t) { $t->id(); $t->string('code')->unique(); $t->string('name'); $t->enum('type',['Kantor Pusat','Kantor Cabang','Kantor Cabang Pembantu','Unit Kerja Lainnya']); $t->boolean('is_active')->default(true); $t->timestamps(); $t->softDeletes(); });

        Schema::create('users', function (Blueprint $t) { $t->id(); $t->foreignId('unit_id')->nullable()->constrained(); $t->foreignId('role_id')->constrained(); $t->string('employee_id')->nullable()->unique(); $t->string('name'); $t->string('email')->unique(); $t->string('password'); $t->boolean('must_change_password')->default(true); $t->boolean('is_active')->default(true); $t->timestamp('last_login_at')->nullable(); $t->rememberToken(); $t->timestamps(); $t->softDeletes(); });

        Schema::create('audit_assignments', function (Blueprint $t) { $t->id(); $t->string('number')->unique(); $t->string('name'); $t->enum('type',['Pemeriksaan Reguler','Pemeriksaan Khusus/Investigasi','Pemeriksaan Tematik','Pemeriksaan Tindak Lanjut','Pemeriksaan Lainnya']); $t->year('year'); $t->string('period'); $t->foreignId('unit_id')->constrained(); $t->date('start_date'); $t->date('end_date')->nullable(); $t->foreignId('team_lead_id')->constrained('users'); $t->text('description')->nullable(); $t->enum('status',['Draft','Published','Completed'])->default('Draft'); $t->timestamps(); $t->softDeletes(); });
        Schema::create('audit_teams', function (Blueprint $t) { $t->id(); $t->foreignId('audit_assignment_id')->constrained()->cascadeOnDelete(); $t->foreignId('user_id')->constrained()->cascadeOnDelete(); $t->timestamps(); });

        Schema::create('audit_findings', function (Blueprint $t) { $t->id(); $t->foreignId('audit_assignment_id')->constrained(); $t->string('number')->unique(); $t->string('title'); $t->text('condition'); $t->text('criteria')->nullable(); $t->text('cause')->nullable(); $t->text('impact')->nullable(); $t->date('finding_date'); $t->foreignId('unit_id')->constrained(); $t->foreignId('auditor_id')->constrained('users'); $t->enum('risk_level',['Rendah','Sedang','Tinggi','Sangat Tinggi']); $t->date('target_date')->nullable(); $t->enum('status',['Belum Ditindaklanjuti','Dalam Proses','Menunggu Verifikasi','Perlu Perbaikan','PANTAU','SELESAI'])->default('Belum Ditindaklanjuti'); $t->timestamps(); $t->softDeletes(); });

        Schema::create('finding_recommendations', function (Blueprint $t) { $t->id(); $t->foreignId('audit_finding_id')->constrained()->cascadeOnDelete(); $t->string('number'); $t->text('recommendation'); $t->date('target_date')->nullable(); $t->enum('status',['Belum Ditindaklanjuti','Dalam Proses','Menunggu Verifikasi','Perlu Perbaikan','PANTAU','SELESAI'])->default('Belum Ditindaklanjuti'); $t->timestamps(); $t->softDeletes(); });

        Schema::create('auditee_responses', function (Blueprint $t) { $t->id(); $t->foreignId('finding_recommendation_id')->constrained()->cascadeOnDelete(); $t->foreignId('user_id')->constrained(); $t->text('response'); $t->text('steps_taken')->nullable(); $t->text('description')->nullable(); $t->timestamp('submitted_at'); $t->timestamps(); $t->softDeletes(); });
        Schema::create('action_plans', function (Blueprint $t) { $t->id(); $t->foreignId('finding_recommendation_id')->constrained()->cascadeOnDelete(); $t->foreignId('auditee_response_id')->nullable()->constrained()->nullOnDelete(); $t->text('action'); $t->string('pic')->nullable(); $t->date('target_date')->nullable(); $t->date('realized_date')->nullable(); $t->unsignedTinyInteger('progress')->default(0); $t->text('description')->nullable(); $t->timestamps(); $t->softDeletes(); });
        Schema::create('follow_up_evidence', function (Blueprint $t) { $t->id(); $t->foreignId('finding_recommendation_id')->constrained()->cascadeOnDelete(); $t->foreignId('auditee_response_id')->nullable()->constrained()->nullOnDelete(); $t->string('title'); $t->string('original_name'); $t->string('stored_path'); $t->string('mime_type'); $t->unsignedBigInteger('size'); $t->timestamps(); $t->softDeletes(); });

        Schema::create('auditor_verifications', function (Blueprint $t) { $t->id(); $t->foreignId('finding_recommendation_id')->constrained()->cascadeOnDelete(); $t->foreignId('auditee_response_id')->nullable()->constrained()->nullOnDelete(); $t->foreignId('auditor_id')->constrained('users'); $t->enum('result',['DITERIMA','DIKEMBALIKAN','DITOLAK','PANTAU','SELESAI']); $t->text('notes'); $t->timestamp('verified_at'); $t->timestamps(); $t->softDeletes(); });

        Schema::create('finding_status_histories', function (Blueprint $t) { $t->id(); $t->foreignId('audit_finding_id')->nullable()->constrained()->cascadeOnDelete(); $t->foreignId('finding_recommendation_id')->nullable()->constrained()->cascadeOnDelete(); $t->string('from_status')->nullable(); $t->string('to_status'); $t->text('note')->nullable(); $t->foreignId('user_id')->constrained(); $t->timestamps(); });

        Schema::create('notifications', function (Blueprint $t) { $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete(); $t->string('type'); $t->string('title'); $t->text('message'); $t->string('url')->nullable(); $t->timestamp('read_at')->nullable(); $t->timestamps(); });
        Schema::create('audit_logs', function (Blueprint $t) { $t->id(); $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); $t->string('action'); $t->string('entity_type')->nullable(); $t->unsignedBigInteger('entity_id')->nullable(); $t->json('old_values')->nullable(); $t->json('new_values')->nullable(); $t->string('ip_address',45)->nullable(); $t->text('user_agent')->nullable(); $t->timestamps(); });
        Schema::create('attachments', function (Blueprint $t) { $t->id(); $t->string('attachable_type'); $t->unsignedBigInteger('attachable_id'); $t->string('original_name'); $t->string('stored_path'); $t->string('mime_type'); $t->unsignedBigInteger('size'); $t->timestamps(); $t->softDeletes(); $t->index(['attachable_type','attachable_id']); });

        Schema::create('sessions', function (Blueprint $t) { $t->string('id')->primary(); $t->foreignId('user_id')->nullable()->index(); $t->string('ip_address',45)->nullable(); $t->text('user_agent')->nullable(); $t->longText('payload'); $t->integer('last_activity')->index(); });
    }

    public function down(): void
    {
        foreach (['sessions','attachments','audit_logs','notifications','finding_status_histories','auditor_verifications','follow_up_evidence','action_plans','auditee_responses','finding_recommendations','audit_findings','audit_teams','audit_assignments','users','units','role_permission','permissions','roles'] as $table) Schema::dropIfExists($table);
    }
};
