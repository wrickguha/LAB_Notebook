<?php

namespace Tests\Feature;

use App\Mail\NotebookCreatedMail;
use App\Mail\NotebookSignedMail;
use App\Mail\PasswordChangedMail;
use App\Mail\PasswordResetMail;
use App\Mail\ProjectAccessGrantedMail;
use App\Mail\ProjectAccessRevokedMail;
use App\Mail\ProjectArchivedMail;
use App\Mail\ProjectCreatedMail;
use App\Mail\ProjectUpdatedMail;
use App\Mail\ResourceSharedMail;
use App\Mail\SecurityAlertMail;
use App\Mail\WelcomeMail;
use App\Models\NotebookEntry;
use App\Models\NotebookFolder;
use App\Models\Project;
use App\Models\ResearchProjectAccess;
use App\Models\User;
use App\Services\EmailDispatchService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class EmailSystemTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Config::set('mail.from.address', 'resources@inveniqlab.com');
        Config::set('mail.from.name', 'Inveniqlab');
        Config::set('app.url', 'https://inveniqlab.com');
    }

    public function test_all_mailables_render_html_and_plain_text_with_branding_and_dynamic_data(): void
    {
        $owner = $this->makeUser('Dr. Elena Vance', 'elena@inveniqlab.com');
        $collaborator = $this->makeUser('Dr. Marcus Chen', 'marcus@inveniqlab.com');

        $project = Project::create([
            'user_id' => $owner->id,
            'name' => 'CRISPR Off-Target Assay',
            'code' => 'CRISP-402',
            'description' => 'Mapping off-target nuclease cleavage across primary human T cells.',
            'research_area' => 'Gene Editing',
            'status' => 'Active',
            'progress' => 45,
        ]);

        $folder = NotebookFolder::create([
            'user_id' => $owner->id,
            'name' => 'Assay Logs',
        ]);

        $entry = NotebookEntry::create([
            'user_id' => $owner->id,
            'folder_id' => (string) $folder->id,
            'project_id' => $project->id,
            'title' => 'Passage 4 Cas9 Electroporation',
            'status' => 'Signed',
            'author' => $owner->name,
            'date' => '2026-12-01',
            'signed_by' => $owner->id,
            'signed_at' => now(),
            'signature_hash' => str_repeat('a', 64),
        ]);

        $mailables = [
            [
                'mailable' => new WelcomeMail($owner, 'https://inveniqlab.com/dashboard'),
                'subject' => 'Welcome to Inveniqlab — Your Research Workspace is Ready',
                'htmlContains' => [$owner->name, $owner->email, 'Open Your Dashboard'],
                'textContains' => [$owner->name, 'https://inveniqlab.com/dashboard'],
                'optional' => false,
            ],
            [
                'mailable' => new PasswordResetMail($owner, 'AB12CD', 'https://inveniqlab.com/auth?reset=1'),
                'subject' => 'Inveniqlab — Password Reset Verification Code',
                'htmlContains' => [$owner->name, 'AB12CD', 'expires in 60 minutes'],
                'textContains' => ['AB12CD', 'https://inveniqlab.com/auth?reset=1'],
                'optional' => false,
            ],
            [
                'mailable' => new PasswordChangedMail($owner, 'Dec 1, 2026 12:00 PM', '203.0.113.10'),
                'subject' => 'Inveniqlab Security Notice — Password Updated',
                'htmlContains' => [$owner->name, '203.0.113.10', 'Password Change Confirmed'],
                'textContains' => [$owner->email, '203.0.113.10'],
                'optional' => false,
            ],
            [
                'mailable' => new SecurityAlertMail(
                    $owner,
                    'Account Email Address Updated',
                    'Your account email address changed.',
                    'Email Change Details',
                    ['Previous Email' => 'old@inveniqlab.com', 'Updated Email' => $owner->email]
                ),
                'subject' => 'Inveniqlab Security Alert — Account Email Address Updated',
                'htmlContains' => [$owner->name, 'old@inveniqlab.com', $owner->email],
                'textContains' => ['old@inveniqlab.com', $owner->email],
                'optional' => false,
            ],
            [
                'mailable' => new ProjectCreatedMail($owner, $project, 'https://inveniqlab.com/dashboard'),
                'subject' => 'Inveniqlab — Research Project Created: CRISPR Off-Target Assay',
                'htmlContains' => [$owner->name, 'CRISP-402', 'CRISPR Off-Target Assay'],
                'textContains' => ['CRISP-402', 'CRISPR Off-Target Assay'],
                'optional' => false,
            ],
            [
                'mailable' => new ProjectAccessGrantedMail($collaborator, $owner, $project, 'Editor', 'https://inveniqlab.com/dashboard'),
                'subject' => 'Inveniqlab — Project Access Granted: CRISPR Off-Target Assay',
                'htmlContains' => [$collaborator->name, $owner->name, 'Editor', 'CRISP-402'],
                'textContains' => [$collaborator->name, 'Editor', 'CRISP-402'],
                'optional' => false,
            ],
            [
                'mailable' => new ProjectAccessRevokedMail($collaborator, $owner, $project),
                'subject' => 'Inveniqlab — Project Access Removed: CRISPR Off-Target Assay',
                'htmlContains' => [$collaborator->name, $owner->name, 'Removed'],
                'textContains' => [$collaborator->name, 'Access Status: Removed'],
                'optional' => false,
            ],
            [
                'mailable' => new ProjectUpdatedMail($collaborator, $owner, $project, 'Milestones updated.'),
                'subject' => 'Inveniqlab — Project Updated: CRISPR Off-Target Assay',
                'htmlContains' => [$collaborator->name, 'Milestones updated.', '45%'],
                'textContains' => ['Milestones updated.', '45%'],
                'optional' => true,
            ],
            [
                'mailable' => new ProjectArchivedMail($collaborator, $owner, $project),
                'subject' => 'Inveniqlab — Project Archived: CRISPR Off-Target Assay',
                'htmlContains' => [$collaborator->name, 'Archived', 'CRISP-402'],
                'textContains' => ['Status: Archived', 'CRISP-402'],
                'optional' => true,
            ],
            [
                'mailable' => new NotebookCreatedMail($owner, $entry, $project),
                'subject' => 'Inveniqlab — Lab Notebook Created: Passage 4 Cas9 Electroporation',
                'htmlContains' => [$owner->name, 'Passage 4 Cas9 Electroporation', $project->name],
                'textContains' => ['Passage 4 Cas9 Electroporation', $project->name],
                'optional' => false,
            ],
            [
                'mailable' => new NotebookSignedMail($collaborator, $owner, $entry, $project),
                'subject' => 'Inveniqlab — Notebook Entry Signed: Passage 4 Cas9 Electroporation',
                'htmlContains' => [$collaborator->name, $owner->name, 'aaaaaaaaaaaaaaaa...'],
                'textContains' => [$owner->name, 'aaaaaaaaaaaaaaaa...'],
                'optional' => false,
            ],
            [
                'mailable' => new ResourceSharedMail(
                    $collaborator->name,
                    'Flow Cytometry Gating SOP',
                    'Protocol SOP',
                    $owner->name,
                    'Editor',
                    '2026-12-01'
                ),
                'subject' => 'Inveniqlab — Resource Shared With You: Flow Cytometry Gating SOP',
                'htmlContains' => [$collaborator->name, 'Flow Cytometry Gating SOP', 'Protocol SOP', 'Editor'],
                'textContains' => ['Flow Cytometry Gating SOP', 'Protocol SOP', 'Editor'],
                'optional' => true,
            ],
        ];

        foreach ($mailables as $case) {
            $mailable = $case['mailable'];
            $mailable->assertFrom('resources@inveniqlab.com', 'Inveniqlab');
            $mailable->assertHasSubject($case['subject']);

            $html = $mailable->render();
            $this->assertStringNotContainsString('<script', strtolower($html));
            $this->assertStringContainsString('Discover. Research. Share. Innovate.', $html);
            $this->assertStringContainsString('resources@inveniqlab.com', $html);
            $this->assertStringContainsString('https://inveniqlab.com', $html);

            if ($case['optional']) {
                $mailable->assertSeeInHtml('Manage workspace preferences');
                $mailable->assertSeeInText('Manage preferences in Settings');
            } else {
                $mailable->assertDontSeeInHtml('Manage workspace preferences');
                $mailable->assertDontSeeInText('Manage preferences in Settings');
            }

            foreach ($case['htmlContains'] as $needle) {
                $mailable->assertSeeInHtml($needle);
            }
            foreach ($case['textContains'] as $needle) {
                $mailable->assertSeeInText($needle);
            }
        }
    }

    public function test_signup_password_reset_and_email_update_send_expected_emails(): void
    {
        Mail::fake();

        // 1. Signup queues WelcomeMail
        $this->postJson('/api/auth/signup', [
            'full_name' => 'Dr. Maya Patel',
            'email' => 'maya@inveniqlab.com',
            'password' => 'StrongPass123!',
            'role' => 'Senior Scientist',
            'institution' => 'Broad Institute',
            'lab' => 'Genomics',
        ])->assertCreated();

        Mail::assertQueued(WelcomeMail::class, function (WelcomeMail $mail) {
            return $mail->hasTo('maya@inveniqlab.com')
                && $mail->user->name === 'Dr. Maya Patel'
                && !str_contains($mail->render(), 'StrongPass123!');
        });

        // 2. Forgot password sends PasswordResetMail immediately
        $this->postJson('/api/auth/forgot-password', [
            'email' => 'maya@inveniqlab.com',
        ])->assertOk();

        $capturedCode = null;
        Mail::assertSent(PasswordResetMail::class, function (PasswordResetMail $mail) use (&$capturedCode) {
            $capturedCode = $mail->resetCode;
            return $mail->hasTo('maya@inveniqlab.com') && strlen($mail->resetCode) === 6;
        });

        // Unknown email returns generic 200 without sending email
        $this->postJson('/api/auth/forgot-password', [
            'email' => 'nobody@inveniqlab.com',
        ])->assertOk();
        Mail::assertSentTimes(PasswordResetMail::class, 1);

        // 3. Reset password sends PasswordChangedMail
        $this->postJson('/api/auth/reset-password', [
            'email' => 'maya@inveniqlab.com',
            'code' => $capturedCode,
            'password' => 'NewSecurePass456!',
            'password_confirmation' => 'NewSecurePass456!',
        ])->assertOk();

        Mail::assertSent(PasswordChangedMail::class, function (PasswordChangedMail $mail) {
            return $mail->hasTo('maya@inveniqlab.com')
                && !str_contains($mail->render(), 'NewSecurePass456!');
        });

        // 4. Changing account email sends SecurityAlertMail to previous address
        $user = User::where('email', 'maya@inveniqlab.com')->firstOrFail();
        $this->actingAs($user)->putJson('/api/users/me', [
            'email' => 'maya.patel@inveniqlab.com',
        ])->assertOk();

        Mail::assertSent(SecurityAlertMail::class, function (SecurityAlertMail $mail) {
            return $mail->hasTo('maya@inveniqlab.com');
        });
    }

    public function test_project_lifecycle_and_archive_prevent_duplicate_update_emails(): void
    {
        Mail::fake();

        $owner = $this->makeUser('Project Owner', 'owner@inveniqlab.com');
        $collaborator = $this->makeUser('Collaborator One', 'collab1@inveniqlab.com');

        // 1. Project created
        $createRes = $this->actingAs($owner)->postJson('/api/projects', [
            'name' => 'Single-Cell RNA Atlas',
            'code' => 'SCRNA-101',
            'description' => 'Profiling immune cell lineages.',
            'status' => 'Active',
        ])->assertCreated();

        $projectId = $createRes->json('id');

        Mail::assertQueued(ProjectCreatedMail::class, function (ProjectCreatedMail $mail) use ($owner) {
            return $mail->hasTo($owner->email) && $mail->project->code === 'SCRNA-101';
        });

        // 2. Project shared
        $this->actingAs($owner)->postJson("/api/projects/{$projectId}/share", [
            'email' => $collaborator->email,
            'access_level' => ResearchProjectAccess::LEVEL_EDIT,
        ])->assertOk();

        Mail::assertQueued(ProjectAccessGrantedMail::class, function (ProjectAccessGrantedMail $mail) use ($collaborator) {
            return $mail->hasTo($collaborator->email) && $mail->levelName === 'Editor';
        });

        // 3. Project archived -> sends ProjectArchivedMail ONLY (no duplicate ProjectUpdatedMail)
        $this->actingAs($owner)->putJson("/api/projects/{$projectId}", [
            'status' => 'Archived',
        ])->assertOk();

        Mail::assertQueued(ProjectArchivedMail::class, function (ProjectArchivedMail $mail) use ($collaborator) {
            return $mail->hasTo($collaborator->email);
        });
        Mail::assertNotQueued(ProjectUpdatedMail::class);

        // 4. Access revoked -> sends ProjectAccessRevokedMail
        $this->actingAs($owner)->deleteJson("/api/projects/{$projectId}/share/{$collaborator->id}")
            ->assertOk();

        Mail::assertQueued(ProjectAccessRevokedMail::class, function (ProjectAccessRevokedMail $mail) use ($collaborator) {
            return $mail->hasTo($collaborator->email);
        });
    }

    public function test_notebook_and_resource_sharing_emails_and_deduplication(): void
    {
        Mail::fake();

        $owner = $this->makeUser('Lab Lead', 'lead@inveniqlab.com');
        $collaborator = $this->makeUser('Peer Scientist', 'peer@inveniqlab.com');

        $project = Project::create([
            'user_id' => $owner->id,
            'name' => 'Proteomics Screen',
            'code' => 'PROT-09',
            'status' => 'Active',
        ]);
        ResearchProjectAccess::create([
            'project_id' => $project->id,
            'user_id' => $collaborator->id,
            'access_level' => ResearchProjectAccess::LEVEL_EDIT,
        ]);

        $folder = NotebookFolder::create([
            'user_id' => $owner->id,
            'name' => 'Mass Spec',
        ]);

        // 1. Notebook created
        $entryRes = $this->actingAs($owner)->postJson('/api/notebook/entries', [
            'folderId' => (string) $folder->id,
            'projectId' => (string) $project->id,
            'title' => 'TMT Labeling Protocol',
        ])->assertCreated();

        $entryId = $entryRes->json('id');

        Mail::assertQueued(NotebookCreatedMail::class, function (NotebookCreatedMail $mail) use ($owner) {
            return $mail->hasTo($owner->email) && $mail->entry->title === 'TMT Labeling Protocol';
        });

        // 2. Notebook signed -> queues once for owner and once for collaborator
        $this->actingAs($owner)->postJson("/api/notebook/entries/{$entryId}/sign")->assertOk();

        Mail::assertQueued(NotebookSignedMail::class, 2);
        Mail::assertQueued(NotebookSignedMail::class, fn (NotebookSignedMail $mail) => $mail->hasTo($owner->email));
        Mail::assertQueued(NotebookSignedMail::class, fn (NotebookSignedMail $mail) => $mail->hasTo($collaborator->email));

        // 3. Resource sharing sends email only when collaborator matches registered user email
        $this->actingAs($owner)->postJson('/api/resources', [
            'name' => 'Lysis Buffer SOP',
            'type' => 'Protocol',
            'sharedWith' => [
                "{$collaborator->email} (Editor)",
                'External Label Only (Viewer)',
            ],
        ])->assertOk();

        Mail::assertQueued(ResourceSharedMail::class, 1);
        Mail::assertQueued(ResourceSharedMail::class, function (ResourceSharedMail $mail) use ($collaborator) {
            return $mail->hasTo($collaborator->email)
                && $mail->resourceTitle === 'Lysis Buffer SOP'
                && $mail->permissionLevel === 'Editor';
        });
    }

    public function test_queue_infrastructure_duplicate_suppression_and_rollback_safety(): void
    {
        $user = $this->makeUser('Queue Researcher', 'queue@inveniqlab.com');

        // 1. Queued mailables implement ShouldQueue and push onto queue when Queue is faked
        $this->assertInstanceOf(ShouldQueue::class, new WelcomeMail($user));
        $this->assertNotInstanceOf(ShouldQueue::class, new PasswordResetMail($user, '123456', 'https://inveniqlab.com/auth'));

        Queue::fake();
        EmailDispatchService::send($user->email, new WelcomeMail($user), 'queue-test-1', 60);
        Queue::assertPushed(\Illuminate\Mail\SendQueuedMailable::class, 1);

        // 2. Duplicate suppression blocks identical event dispatch within dedup window
        Mail::fake();
        $first = EmailDispatchService::send($user->email, new WelcomeMail($user), 'dedup-event-42', 120);
        $second = EmailDispatchService::send($user->email, new WelcomeMail($user), 'dedup-event-42', 120);

        $this->assertTrue($first);
        $this->assertFalse($second);
        Mail::assertQueued(WelcomeMail::class, 1);

        // 3. Rolled-back transaction never sends email
        try {
            DB::transaction(function () use ($user) {
                EmailDispatchService::send($user->email, new WelcomeMail($user), 'rollback-test-1', 60);
                throw new \RuntimeException('Simulated failure');
            });
        } catch (\RuntimeException) {
            // Expected rollback
        }

        Mail::assertQueued(WelcomeMail::class, 1);
    }

    private function makeUser(string $name, string $email): User
    {
        return User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make('Password123!'),
            'role' => 'Principal Investigator',
            'institution' => 'Inveniqlab Research',
            'lab' => 'Molecular Biology',
        ]);
    }
}
