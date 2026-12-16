<?php

namespace Tests\Feature;

use App\Models\ClassificationLetter;
use App\Models\Letter;
use App\Models\LetterType;
use App\Models\Signatory;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use Tests\TestCase;

class LetterConfidentialityTest extends TestCase
{
    use DatabaseTransactions;

    private function createUser(string $role, array $overrides = []): User
    {
        $suffix = Str::lower(Str::random(8));

        return User::create(array_merge([
            'name' => ucfirst($role) . ' ' . $suffix,
            'email' => "{$role}_{$suffix}@example.com",
            'username' => "{$role}_{$suffix}",
            'password' => bcrypt('password'),
            'role' => $role,
            'is_active' => true,
            'can_access_letters' => true,
            'can_access_archives' => true,
            'can_access_certificates' => true,
            'can_access_letter_studio' => true,
        ], $overrides));
    }

    private function createMasterData(): array
    {
        $suffix = Str::upper(Str::random(5));

        $signatory = Signatory::create([
            'code' => 'SIG-' . $suffix,
            'name' => 'Penandatangan ' . $suffix,
            'position' => 'Dekan',
            'nip' => '198001012005011' . random_int(100, 999),
            'is_active' => true,
        ]);

        $classification = ClassificationLetter::create([
            'code' => 'CLS-' . $suffix,
            'name' => 'Klasifikasi ' . $suffix,
            'is_active' => true,
        ]);

        $letterType = LetterType::create([
            'code' => 'T-' . $suffix,
            'name' => 'Jenis ' . $suffix,
            'is_active' => true,
            'requires_purpose' => false,
            'requires_drive_archive' => true,
            'is_certificate' => true,
            'supports_letter_studio' => true,
        ]);

        return compact('signatory', 'classification', 'letterType');
    }

    private function createLetterRecord(User $creator, array $master, array $overrides = []): Letter
    {
        return Letter::create(array_merge([
            'running_number' => 1,
            'year' => (int) date('Y'),
            'signatory_id' => $master['signatory']->id,
            'classification_id' => $master['classification']->id,
            'security_classification' => 'B',
            'letter_target' => 'internal',
            'letter_type_id' => $master['letterType']->id,
            'letter_date' => now()->toDateString(),
            'subject' => 'Perihal ' . Str::random(8),
            'recipient' => 'Tujuan ' . Str::random(6),
            'status' => 'final',
            'is_active' => true,
            'created_by' => $creator->id,
        ], $overrides));
    }

    public function test_confidential_letters_are_hidden_from_other_non_admin_operators_across_lists_archives_and_dashboard(): void
    {
        $creator = $this->createUser('operator');
        $otherOperator = $this->createUser('operator');
        $admin = $this->createUser('admin');
        $master = $this->createMasterData();

        $publicLetter = $this->createLetterRecord($creator, $master, [
            'running_number' => 1,
            'security_classification' => 'B',
            'subject' => 'PUB-SUBJ-' . Str::random(6),
        ]);
        $limitedLetter = $this->createLetterRecord($creator, $master, [
            'running_number' => 2,
            'security_classification' => 'T',
            'subject' => 'TRB-SUBJ-' . Str::random(6),
        ]);
        $secretLetter = $this->createLetterRecord($creator, $master, [
            'running_number' => 3,
            'security_classification' => 'R',
            'subject' => 'RHS-SUBJ-' . Str::random(6),
        ]);
        $topSecretLetter = $this->createLetterRecord($creator, $master, [
            'running_number' => 4,
            'security_classification' => 'SR',
            'subject' => 'SRH-SUBJ-' . Str::random(6),
        ]);

        // Creator sees all 4 letters in Letters Index
        $this->actingAs($creator)->get(route('letters.index'))
            ->assertOk()
            ->assertSee($publicLetter->letter_number)
            ->assertSee($limitedLetter->letter_number)
            ->assertSee($secretLetter->letter_number)
            ->assertSee($topSecretLetter->letter_number);

        // Other operator only sees Biasa (B) & Terbatas (T), never Rahasia (R) or Sangat Rahasia (SR)
        $this->actingAs($otherOperator)->get(route('letters.index'))
            ->assertOk()
            ->assertSee($publicLetter->letter_number)
            ->assertSee($limitedLetter->letter_number)
            ->assertDontSee($secretLetter->letter_number)
            ->assertDontSee($topSecretLetter->letter_number)
            ->assertDontSee($secretLetter->subject)
            ->assertDontSee($topSecretLetter->subject);

        // Archives (year & letter_type drill-down) hides R & SR from other operators
        $archiveParams = [
            'year' => date('Y'),
            'letter_type_id' => $master['letterType']->id,
            'archive_status' => 'all',
        ];
        $this->actingAs($otherOperator)->get(route('letter-archives.index', $archiveParams))
            ->assertOk()
            ->assertSee($publicLetter->letter_number)
            ->assertDontSee($secretLetter->letter_number)
            ->assertDontSee($topSecretLetter->letter_number);

        // Dashboard Recent Letters hides R & SR from other operators
        $this->actingAs($otherOperator)->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee($secretLetter->letter_number)
            ->assertDontSee($topSecretLetter->letter_number)
            ->assertDontSee($secretLetter->subject)
            ->assertDontSee($topSecretLetter->subject);

        // Admin sees all 4 letters
        $this->actingAs($admin)->get(route('letters.index'))
            ->assertOk()
            ->assertSee($publicLetter->letter_number)
            ->assertSee($limitedLetter->letter_number)
            ->assertSee($secretLetter->letter_number)
            ->assertSee($topSecretLetter->letter_number);
    }

    public function test_direct_url_idor_access_to_confidential_letter_is_blocked_with_403_for_other_operators(): void
    {
        $creator = $this->createUser('operator');
        $intruder = $this->createUser('operator');
        $admin = $this->createUser('admin');
        $master = $this->createMasterData();

        $topSecret = $this->createLetterRecord($creator, $master, [
            'running_number' => 1,
            'security_classification' => 'SR',
            'subject' => 'Top Secret Data ' . Str::random(6),
        ]);

        // Creator can access detail & edit
        $this->actingAs($creator)->get(route('letters.show', $topSecret))->assertOk();
        $this->actingAs($creator)->get(route('letters.edit', $topSecret))->assertOk();

        // Admin can access detail & edit & studio
        $this->actingAs($admin)->get(route('letters.show', $topSecret))->assertOk();
        $this->actingAs($admin)->get(route('letters.edit', $topSecret))->assertOk();
        $this->actingAs($admin)->get(route('letters.certificate-studio', $topSecret))->assertOk();

        // Intruder is blocked on EVERY direct endpoint
        $this->actingAs($intruder)->get(route('letters.show', $topSecret))->assertForbidden();
        $this->actingAs($intruder)->get(route('letters.edit', $topSecret))->assertForbidden();
        $this->actingAs($intruder)->put(route('letters.update', $topSecret), [
            'letter_date' => now()->toDateString(),
            'subject' => 'Tampered Subject',
            'recipient' => 'Tampered',
            'letter_target' => 'internal',
            'classification_id' => $master['classification']->id,
            'signatory_id' => $master['signatory']->id,
            'security_classification' => 'B',
        ])->assertForbidden();

        $this->actingAs($intruder)->delete(route('letters.destroy', $topSecret))->assertForbidden();
        $this->actingAs($intruder)->post(route('letters.update-archive-link', $topSecret), [
            'drive_url' => 'https://drive.google.com/file/d/fake/view',
        ])->assertForbidden();
        $this->actingAs($intruder)->postJson(route('letters.update-archive-link', $topSecret), [
            'drive_url' => 'https://drive.google.com/file/d/fake/view',
        ])->assertStatus(403);
        $this->actingAs($intruder)->get(route('letters.certificate-studio', $topSecret))->assertForbidden();
        $this->actingAs($intruder)->postJson(route('letters.certificate-studio.log-export', $topSecret), [
            'format' => 'pdf',
        ])->assertStatus(403);

        // Verify confidential letter remained intact and active
        $this->assertDatabaseHas('letters', [
            'id' => $topSecret->id,
            'security_classification' => 'SR',
            'is_active' => 1,
        ]);
    }

    public function test_running_number_continues_sequentially_even_when_previous_letter_is_hidden_confidential(): void
    {
        $creator = $this->createUser('operator');
        $otherOperator = $this->createUser('operator');
        $master = $this->createMasterData();
        $today = now()->toDateString();

        // 1. Operator A creates a Rahasia (R) letter -> gets running_number = 1
        $this->actingAs($creator)->post(route('letters.store'), [
            'signatory_id' => $master['signatory']->id,
            'classification_id' => $master['classification']->id,
            'security_classification' => 'R',
            'letter_target' => 'internal',
            'letter_type_id' => $master['letterType']->id,
            'letter_date' => $today,
            'quantity' => 1,
            'multiple_mode' => 'same',
            'subject' => 'Surat Rahasia Pertama',
            'recipient' => 'Rektor',
        ])->assertRedirect();

        $firstLetter = Letter::where('letter_type_id', $master['letterType']->id)
            ->where('running_number', 1)
            ->first();
        $this->assertNotNull($firstLetter);
        $this->assertSame('R', $firstLetter->security_classification);

        // 2. Operator B (cannot see the R letter in lists) creates a Biasa (B) letter of the SAME type & year
        $this->actingAs($otherOperator)->post(route('letters.store'), [
            'signatory_id' => $master['signatory']->id,
            'classification_id' => $master['classification']->id,
            'security_classification' => 'B',
            'letter_target' => 'internal',
            'letter_type_id' => $master['letterType']->id,
            'letter_date' => $today,
            'quantity' => 1,
            'multiple_mode' => 'same',
            'subject' => 'Surat Biasa Kedua',
            'recipient' => 'Mahasiswa',
        ])->assertRedirect();

        // Must receive running_number = 2 (no collision with the hidden R letter #1)
        $secondLetter = Letter::where('letter_type_id', $master['letterType']->id)
            ->where('created_by', $otherOperator->id)
            ->first();

        $this->assertNotNull($secondLetter);
        $this->assertSame(2, $secondLetter->running_number);
        $this->assertStringStartsWith('B/002/', $secondLetter->letter_number);
    }
}
