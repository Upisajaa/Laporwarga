<?php

namespace Tests\Feature;

use App\Models\Complaint;
use App\Models\ComplaintAssignment;
use App\Models\ComplaintCategory;
use App\Models\ComplaintComment;
use App\Models\ComplaintImage;
use App\Models\ComplaintStatusHistory;
use App\Models\User;
use App\Models\WorkDocument;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ComplaintWorkflowTest extends TestCase
{
    public function test_complaint_form_provides_gps_and_keeps_coordinates_when_validation_fails(): void
    {
        $this->createWorkflowSchema();
        $resident = User::factory()->create(['role' => 'masyarakat']);
        $category = ComplaintCategory::create([
            'name' => 'Infrastruktur',
            'is_active' => true,
        ]);

        $this->actingAs($resident)
            ->get(route('resident.complaints.create'))
            ->assertOk()
            ->assertSee('Sesuaikan dengan Lokasi Saya')
            ->assertSee('navigator.geolocation.getCurrentPosition', false)
            ->assertSee('id="latitude"', false)
            ->assertSee('id="longitude"', false);

        $this->from(route('resident.complaints.create'))
            ->post(route('resident.complaints.store'), [
                'category_id' => $category->id,
                'description' => 'Jalan berlubang di depan balai desa.',
                'address' => 'Jalan Melati',
                'latitude' => '-6.2001234',
                'longitude' => '106.8005678',
                'priority' => 'sedang',
            ])
            ->assertSessionHasErrors('title')
            ->assertSessionHas('_old_input.latitude', '-6.2001234')
            ->assertSessionHas('_old_input.longitude', '106.8005678');

        $this->assertDatabaseCount('complaints', 0);
    }

    public function test_admin_dashboard_renders_with_empty_and_populated_complaint_data(): void
    {
        $this->createWorkflowSchema();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Beranda Admin Desa')
            ->assertSee('Data terbaru')
            ->assertSee('Distribusi Status')
            ->assertSee('Belum ada data pengaduan.');

        $category = ComplaintCategory::create([
            'name' => 'Infrastruktur',
            'is_active' => true,
        ]);
        Complaint::create([
            'ticket_number' => 'LW-TEST-0006',
            'user_id' => $admin->id,
            'category_id' => $category->id,
            'title' => 'Jalan rusak',
            'description' => 'Jalan berlubang.',
            'address' => 'Jalan Melati',
            'priority' => 'sedang',
            'status' => 'menunggu_verifikasi',
        ]);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Menunggu Verifikasi')
            ->assertSee('Jalan rusak');
    }

    public function test_admin_report_statistics_use_the_selected_period_and_latest_complaint_statuses(): void
    {
        $this->travelTo('2026-12-18 12:00:00');
        $this->createWorkflowSchema();
        $admin = User::factory()->create(['role' => 'admin']);
        $resident = User::factory()->create(['role' => 'masyarakat']);
        $officer = User::factory()->create(['role' => 'petugas']);
        $roadCategory = ComplaintCategory::create([
            'name' => 'Infrastruktur',
            'is_active' => true,
        ]);
        $cleanlinessCategory = ComplaintCategory::create([
            'name' => 'Kebersihan',
            'is_active' => true,
        ]);

        $createComplaint = function (string $ticket, string $status, ComplaintCategory $category, string $priority, string $createdAt) use ($resident): Complaint {
            $complaint = Complaint::create([
                'ticket_number' => $ticket,
                'user_id' => $resident->id,
                'category_id' => $category->id,
                'title' => $ticket,
                'description' => 'Deskripsi '.$ticket,
                'address' => 'Jalan Melati',
                'priority' => $priority,
                'status' => $status,
            ]);
            Complaint::query()->whereKey($complaint->id)->update([
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            return $complaint;
        };

        $resolvedComplaint = $createComplaint('LW-REPORT-001', 'selesai', $roadCategory, 'darurat', '2026-12-17 09:00:00');
        $processingComplaint = $createComplaint('LW-REPORT-002', 'sedang_diproses', $roadCategory, 'tinggi', '2026-12-16 09:00:00');
        $waitingComplaint = $createComplaint('LW-REPORT-003', 'menunggu_verifikasi', $cleanlinessCategory, 'sedang', '2026-12-18 09:00:00');
        $rejectedComplaint = $createComplaint('LW-REPORT-004', 'ditolak', $roadCategory, 'rendah', '2026-12-05 09:00:00');
        $revisionComplaint = $createComplaint('LW-REPORT-005', 'perlu_revisi', $cleanlinessCategory, 'rendah', '2026-12-10 09:00:00');
        $outsidePeriodComplaint = $createComplaint('LW-REPORT-006', 'selesai', $roadCategory, 'darurat', '2026-11-30 09:00:00');

        ComplaintStatusHistory::create([
            'complaint_id' => $processingComplaint->id,
            'user_id' => $admin->id,
            'new_status' => 'menunggu_verifikasi',
            'created_at' => '2026-12-16 08:00:00',
        ]);
        ComplaintStatusHistory::create([
            'complaint_id' => $processingComplaint->id,
            'user_id' => $admin->id,
            'old_status' => 'menunggu_verifikasi',
            'new_status' => 'sedang_diproses',
            'created_at' => '2026-12-16 09:00:00',
        ]);

        $createAssignment = fn (Complaint $complaint, string $status, string $assignedAt): ComplaintAssignment => ComplaintAssignment::create([
            'complaint_id' => $complaint->id,
            'admin_id' => $admin->id,
            'officer_id' => $officer->id,
            'status' => $status,
            'assigned_at' => $assignedAt,
        ]);

        $createAssignment($resolvedComplaint, 'selesai', '2026-12-17 09:00:00');
        $createAssignment($processingComplaint, 'sedang_dikerjakan', '2026-12-16 09:00:00');
        $createAssignment($revisionComplaint, 'dikembalikan', '2026-12-09 09:00:00');
        $createAssignment($revisionComplaint, 'dikembalikan', '2026-12-10 09:00:00');
        $createAssignment($outsidePeriodComplaint, 'selesai', '2026-11-30 09:00:00');
        ComplaintAssignment::create([
            'complaint_id' => $waitingComplaint->id,
            'admin_id' => $admin->id,
            'officer_id' => $admin->id,
            'status' => 'ditugaskan',
            'assigned_at' => '2026-12-18 09:00:00',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.reports.index', [
                'period' => 'custom',
                'date_from' => '2026-12-01',
                'date_to' => '2026-12-18',
            ]))
            ->assertOk();

        $response->assertViewHas('counts', [
            'total' => 5,
            'resolved' => 1,
            'processing' => 2,
            'waiting' => 1,
            'rejected' => 1,
        ]);
        $response->assertViewHas('statusChart', fn (array $chart): bool => collect($chart['items'])->firstWhere('label', 'Sedang Diproses')['count'] === 2
            && collect($chart['items'])->firstWhere('label', 'Menunggu Verifikasi')['count'] === 1
            && collect($chart['items'])->firstWhere('label', 'Selesai')['count'] === 1);
        $response->assertViewHas('trendCounts', fn ($trendCounts): bool => $trendCounts->count() === 18
            && $trendCounts->sum('aggregate') === 5);
        $response->assertViewHas('categoryCounts', fn ($categories): bool => (int) $categories->firstWhere('id', $roadCategory->id)->aggregate === 3
            && (int) $categories->firstWhere('id', $cleanlinessCategory->id)->aggregate === 2);
        $response->assertViewHas('priorityCounts', fn ($priorities): bool => $priorities['darurat'] === 1
            && $priorities['tinggi'] === 1
            && $priorities['sedang'] === 1
            && $priorities['rendah'] === 2);
        $response->assertViewHas('officerStats', fn ($staff): bool => $staff->count() === 1
            && (int) $staff->first()->total_assignments === 4
            && (int) $staff->first()->in_progress === 1
            && (int) $staff->first()->completed === 1
            && (int) $staff->first()->needs_revision === 1);
        $response->assertSee('linearGradient', false)
            ->assertSee('<polygon', false)
            ->assertSee('<polyline', false)
            ->assertSee('<rect', false);
    }

    public function test_admin_report_rejects_a_custom_date_range_with_end_before_start(): void
    {
        $this->travelTo('2026-12-18 12:00:00');
        $this->createWorkflowSchema();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->from(route('admin.reports.index'))
            ->get(route('admin.reports.index', [
                'period' => 'custom',
                'date_from' => '2026-12-10',
                'date_to' => '2026-12-09',
            ]))
            ->assertRedirect(route('admin.reports.index'))
            ->assertSessionHasErrors('date_to');
    }

    public function test_admin_report_shows_empty_states_when_the_period_has_no_complaints(): void
    {
        $this->travelTo('2026-12-18 12:00:00');
        $this->createWorkflowSchema();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.reports.index'))
            ->assertOk()
            ->assertViewHas('counts', [
                'total' => 0,
                'resolved' => 0,
                'processing' => 0,
                'waiting' => 0,
                'rejected' => 0,
            ])
            ->assertViewHas('trendCounts', fn ($trendCounts): bool => $trendCounts->count() === 6
                && $trendCounts->sum('aggregate') === 0)
            ->assertSee('Belum ada pengaduan pada periode ini.')
            ->assertSee('Belum ada data kategori pada periode ini.')
            ->assertSee('Belum ada data prioritas pada periode ini.')
            ->assertSee('Belum ada penugasan petugas pada periode ini.')
            ->assertSee('Belum ada pengaduan berkoordinat pada periode ini.');
    }

    public function test_inactive_resident_cannot_access_complaint_media(): void
    {
        $this->createWorkflowSchema();

        $resident = User::factory()->create([
            'role' => 'masyarakat',
            'is_active' => false,
        ]);
        $admin = User::factory()->create(['role' => 'admin']);
        $officer = User::factory()->create(['role' => 'petugas']);
        $category = ComplaintCategory::create([
            'name' => 'Infrastruktur',
            'is_active' => true,
        ]);
        $complaint = Complaint::create([
            'ticket_number' => 'LW-TEST-0003',
            'user_id' => $resident->id,
            'category_id' => $category->id,
            'title' => 'Jalan rusak',
            'description' => 'Jalan berlubang.',
            'address' => 'Jalan Melati',
            'priority' => 'sedang',
            'status' => 'sedang_dikerjakan',
        ]);
        $assignment = ComplaintAssignment::create([
            'complaint_id' => $complaint->id,
            'admin_id' => $admin->id,
            'officer_id' => $officer->id,
            'status' => 'diterima',
        ]);
        $image = ComplaintImage::create([
            'complaint_id' => $complaint->id,
            'image_path' => 'complaints/evidence.jpg',
        ]);
        $document = WorkDocument::create([
            'assignment_id' => $assignment->id,
            'uploaded_by' => $officer->id,
            'document_type' => 'proses',
            'file_path' => 'work-documents/progress.jpg',
        ]);

        $this->actingAs($resident)
            ->get(route('media.complaint-image', $image))
            ->assertForbidden();

        $this->get(route('media.work-document', $document))
            ->assertForbidden();
    }

    public function test_reassigned_officer_cannot_change_or_upload_but_current_officer_can(): void
    {
        $this->createWorkflowSchema();
        Storage::fake('local');

        $resident = User::factory()->create(['role' => 'masyarakat']);
        $admin = User::factory()->create(['role' => 'admin']);
        $formerOfficer = User::factory()->create(['role' => 'petugas']);
        $currentOfficer = User::factory()->create(['role' => 'petugas']);
        $category = ComplaintCategory::create([
            'name' => 'Infrastruktur',
            'is_active' => true,
        ]);
        $complaint = Complaint::create([
            'ticket_number' => 'LW-TEST-0004',
            'user_id' => $resident->id,
            'category_id' => $category->id,
            'title' => 'Lampu jalan mati',
            'description' => 'Lampu jalan tidak menyala.',
            'address' => 'Jalan Melati',
            'priority' => 'sedang',
            'status' => 'diverifikasi',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.complaints.assign', $complaint), ['officer_id' => $formerOfficer->id])
            ->assertRedirect();
        $formerAssignment = ComplaintAssignment::query()->sole();

        $this->post(route('admin.complaints.assign', $complaint), ['officer_id' => $currentOfficer->id])
            ->assertRedirect();
        $formerAssignment->refresh();
        $currentAssignment = ComplaintAssignment::query()->latest('id')->firstOrFail();
        $this->assertSame('dikembalikan', $formerAssignment->status);
        $this->assertSame('ditugaskan', $currentAssignment->status);

        $this->actingAs($formerOfficer)
            ->patch(route('officer.tasks.progress', $formerAssignment), ['status' => 'diterima'])
            ->assertForbidden();
        $this->post(route('officer.tasks.documents.store', $formerAssignment), [
            'document_type' => 'proses',
            'file' => UploadedFile::fake()->image('former-officer.jpg'),
        ])->assertForbidden();
        $this->assertSame(0, WorkDocument::query()->count());

        $this->actingAs($currentOfficer)
            ->patch(route('officer.tasks.progress', $currentAssignment), ['status' => 'diterima'])
            ->assertRedirect();
        $this->patch(route('officer.tasks.progress', $currentAssignment), ['status' => 'sedang_dikerjakan'])
            ->assertRedirect();
        $this->post(route('officer.tasks.documents.store', $currentAssignment), [
            'document_type' => 'proses',
            'file' => UploadedFile::fake()->image('current-officer.jpg'),
        ])->assertRedirect();
        $this->assertDatabaseHas('work_documents', [
            'assignment_id' => $currentAssignment->id,
            'uploaded_by' => $currentOfficer->id,
        ]);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $resident->id,
            'title' => 'Progres pengaduan diperbarui',
            'related_complaint_id' => $complaint->id,
        ]);

        $currentAssignment->refresh();
        $this->patch(route('officer.tasks.progress', $currentAssignment), ['status' => 'dikembalikan'])
            ->assertRedirect();
        $currentAssignment->refresh();
        $this->assertSame('dikembalikan', $currentAssignment->status);
        $this->patch(route('officer.tasks.progress', $currentAssignment), ['status' => 'diterima'])
            ->assertForbidden();
        $this->post(route('officer.tasks.documents.store', $currentAssignment), [
            'document_type' => 'proses',
            'file' => UploadedFile::fake()->image('returned-task.jpg'),
        ])->assertForbidden();
        $this->assertSame(1, WorkDocument::query()->count());
    }

    public function test_admin_can_change_priority_and_reject_a_complaint_with_a_reason(): void
    {
        $this->createWorkflowSchema();

        $resident = User::factory()->create(['role' => 'masyarakat']);
        $admin = User::factory()->create(['role' => 'admin']);
        $category = ComplaintCategory::create([
            'name' => 'Infrastruktur',
            'is_active' => true,
        ]);
        $complaint = Complaint::create([
            'ticket_number' => 'LW-TEST-0001',
            'user_id' => $resident->id,
            'category_id' => $category->id,
            'title' => 'Jalan rusak',
            'description' => 'Jalan berlubang.',
            'address' => 'Jalan Melati',
            'priority' => 'rendah',
            'status' => 'menunggu_verifikasi',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.complaints.priority', $complaint), ['priority' => 'tinggi'])
            ->assertRedirect();
        $this->assertDatabaseHas('complaints', [
            'id' => $complaint->id,
            'priority' => 'tinggi',
        ]);

        $this->patch(route('admin.complaints.reject', $complaint), [
            'rejection_reason' => 'Lokasi dan bukti perlu dilengkapi.',
        ])->assertRedirect();

        $this->assertDatabaseHas('complaints', [
            'id' => $complaint->id,
            'status' => 'ditolak',
            'rejection_reason' => 'Lokasi dan bukti perlu dilengkapi.',
        ]);
    }

    public function test_resident_can_cancel_a_complaint_waiting_for_verification(): void
    {
        $this->createWorkflowSchema();

        $resident = User::factory()->create(['role' => 'masyarakat']);
        $category = ComplaintCategory::create([
            'name' => 'Infrastruktur',
            'is_active' => true,
        ]);
        $complaint = Complaint::create([
            'ticket_number' => 'LW-TEST-0002',
            'user_id' => $resident->id,
            'category_id' => $category->id,
            'title' => 'Laporan duplikat',
            'description' => 'Laporan yang sama sudah dikirim.',
            'address' => 'Jalan Melati',
            'priority' => 'sedang',
            'status' => 'menunggu_verifikasi',
        ]);

        $this->actingAs($resident)
            ->patch(route('resident.complaints.cancel', $complaint))
            ->assertRedirect();

        $this->assertDatabaseHas('complaints', [
            'id' => $complaint->id,
            'status' => 'dibatalkan',
        ]);
    }

    public function test_resident_cannot_read_or_comment_on_another_residents_complaint(): void
    {
        $this->createWorkflowSchema();

        $owner = User::factory()->create(['role' => 'masyarakat']);
        $anotherResident = User::factory()->create(['role' => 'masyarakat']);
        $category = ComplaintCategory::create([
            'name' => 'Infrastruktur',
            'is_active' => true,
        ]);
        $complaint = Complaint::create([
            'ticket_number' => 'LW-TEST-0005',
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'title' => 'Saluran tersumbat',
            'description' => 'Saluran air tersumbat.',
            'address' => 'Jalan Melati',
            'priority' => 'sedang',
            'status' => 'menunggu_verifikasi',
        ]);

        $this->actingAs($anotherResident)
            ->get(route('resident.complaints.show', $complaint))
            ->assertNotFound();
        $this->post(route('resident.complaints.comment', $complaint), [
            'comment' => 'Komentar tidak berhak.',
        ])->assertNotFound();

        $this->assertDatabaseMissing('complaint_comments', [
            'complaint_id' => $complaint->id,
            'user_id' => $anotherResident->id,
        ]);
    }

    public function test_resident_complaint_is_verified_assigned_and_completed_by_respective_roles(): void
    {
        $this->createWorkflowSchema();

        $resident = User::factory()->create(['role' => 'masyarakat']);
        $admin = User::factory()->create(['role' => 'admin']);
        $anotherAdmin = User::factory()->create(['role' => 'admin']);
        $officer = User::factory()->create(['role' => 'petugas']);
        $category = ComplaintCategory::create([
            'name' => 'Infrastruktur',
            'is_active' => true,
        ]);
        Storage::fake('local');
        $evidence = UploadedFile::fake()->image('evidence.jpg');

        $response = $this->actingAs($resident)->post(route('resident.complaints.store'), [
            'category_id' => $category->id,
            'title' => 'Lampu jalan mati',
            'description' => 'Lampu jalan di dekat balai desa tidak menyala.',
            'address' => 'Jalan Melati',
            'latitude' => '-6.2000000',
            'longitude' => '106.8000000',
            'priority' => 'sedang',
            'images' => [$evidence],
        ]);

        $complaint = Complaint::query()->sole();
        $response->assertRedirect(route('resident.complaints.show', $complaint));
        $this->assertDatabaseHas('complaints', [
            'id' => $complaint->id,
            'status' => 'menunggu_verifikasi',
            'user_id' => $resident->id,
            'latitude' => -6.2,
            'longitude' => 106.8,
        ]);
        $complaintImage = ComplaintImage::query()->sole();
        Storage::disk('local')->assertExists($complaintImage->image_path);
        $this->get(route('media.complaint-image', $complaintImage))->assertOk();

        $this->post(route('resident.complaints.comment', $complaint), [
            'comment' => 'Terima kasih atas tindak lanjutnya.',
        ])->assertRedirect();
        $this->assertDatabaseHas('complaint_comments', [
            'complaint_id' => $complaint->id,
            'user_id' => $resident->id,
            'comment' => 'Terima kasih atas tindak lanjutnya.',
        ]);
        $this->get(route('resident.complaints.index'))->assertOk();
        $this->get(route('resident.complaints.show', $complaint))->assertOk();

        $this->actingAs($admin)
            ->patch(route('admin.complaints.verify', $complaint))
            ->assertRedirect();
        $this->assertDatabaseHas('complaints', [
            'id' => $complaint->id,
            'status' => 'diverifikasi',
        ]);

        $this->post(route('admin.complaints.assign', $complaint), [
            'officer_id' => $officer->id,
            'instruction' => 'Periksa sambungan listrik.',
        ])->assertRedirect();
        $assignment = $complaint->assignments()->sole();

        $workPhoto = UploadedFile::fake()->image('before.jpg');
        $this->actingAs($officer)
            ->post(route('officer.tasks.documents.store', $assignment), [
                'document_type' => 'sebelum',
                'file' => $workPhoto,
                'description' => 'Kondisi awal lokasi.',
            ])
            ->assertRedirect();
        $workDocument = WorkDocument::query()->sole();
        Storage::disk('local')->assertExists($workDocument->file_path);
        $this->get(route('media.work-document', $workDocument))->assertOk();

        $this->actingAs($officer)
            ->patch(route('officer.tasks.progress', $assignment), ['status' => 'diterima'])
            ->assertRedirect();
        $this->patch(route('officer.tasks.progress', $assignment), ['status' => 'sedang_dikerjakan'])
            ->assertRedirect();
        $this->patch(route('officer.tasks.progress', $assignment), ['status' => 'menunggu_validasi'])
            ->assertRedirect();
        $this->assertDatabaseHas('complaints', [
            'id' => $complaint->id,
            'status' => 'menunggu_validasi',
        ]);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $admin->id,
            'title' => 'Pekerjaan menunggu validasi',
            'related_complaint_id' => $complaint->id,
        ]);
        $this->assertDatabaseMissing('notifications', [
            'user_id' => $anotherAdmin->id,
            'title' => 'Pekerjaan menunggu validasi',
            'related_complaint_id' => $complaint->id,
        ]);

        $this->actingAs($admin)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Pekerjaan menunggu validasi')
            ->assertSee(route('admin.complaints.show', $complaint), false);

        $this->actingAs($admin)
            ->patch(route('admin.complaints.validate-completion', $complaint))
            ->assertRedirect();
        $this->assertDatabaseHas('complaints', [
            'id' => $complaint->id,
            'status' => 'selesai',
        ]);
        $assignment->refresh();
        $this->actingAs($officer)
            ->patch(route('officer.tasks.progress', $assignment), ['status' => 'sedang_dikerjakan'])
            ->assertForbidden();
        $this->post(route('officer.tasks.documents.store', $assignment), [
            'document_type' => 'sesudah',
            'file' => UploadedFile::fake()->image('completed-task.jpg'),
        ])->assertForbidden();

        $this->actingAs($resident)
            ->put(route('resident.complaints.rate', $complaint), [
                'rating' => 5,
                'review' => 'Sudah diperbaiki.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('complaint_ratings', [
            'complaint_id' => $complaint->id,
            'user_id' => $resident->id,
            'rating' => 5,
        ]);
        $this->assertSame(7, ComplaintStatusHistory::query()->where('complaint_id', $complaint->id)->count());
    }

    private function createWorkflowSchema(): void
    {
        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 150);
            $table->string('email', 150)->nullable()->unique();
            $table->string('phone', 20)->nullable()->unique();
            $table->string('password');
            $table->string('role');
            $table->text('address')->nullable();
            $table->string('photo')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('complaint_categories', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->string('icon', 100)->nullable();
            $table->boolean('is_active')->nullable();
            $table->timestamps();
        });

        Schema::create('complaints', function (Blueprint $table): void {
            $table->id();
            $table->string('ticket_number', 30)->unique();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('category_id');
            $table->string('title', 200);
            $table->text('description');
            $table->text('address');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('priority')->nullable();
            $table->string('status')->nullable();
            $table->boolean('is_anonymous')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('complaint_assignments', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('complaint_id');
            $table->unsignedBigInteger('admin_id');
            $table->unsignedBigInteger('officer_id');
            $table->text('instruction')->nullable();
            $table->date('due_date')->nullable();
            $table->string('status')->nullable();
            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('complaint_images', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('complaint_id');
            $table->string('image_path');
            $table->timestamps();
        });

        Schema::create('complaint_comments', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('complaint_id');
            $table->unsignedBigInteger('user_id');
            $table->text('comment');
            $table->timestamps();
        });

        Schema::create('complaint_status_histories', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('complaint_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('old_status', 50)->nullable();
            $table->string('new_status', 50);
            $table->text('note')->nullable();
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('title', 150);
            $table->text('message');
            $table->string('type', 50)->nullable();
            $table->unsignedBigInteger('related_complaint_id')->nullable();
            $table->boolean('is_read')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('work_documents', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('assignment_id');
            $table->unsignedBigInteger('uploaded_by');
            $table->string('document_type');
            $table->string('file_path');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('complaint_ratings', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('complaint_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedTinyInteger('rating');
            $table->text('review')->nullable();
            $table->timestamps();
        });
    }
}
