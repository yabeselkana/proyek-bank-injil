<?php

namespace Tests\Feature;

use App\Filament\Resources\ParticipantGroupResource\Pages\ManageParticipantGroup;
use App\Filament\Resources\UserResource\Pages\ManageUser;
use App\Models\Course;
use App\Models\ParticipantGroup;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ParticipantGroupsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_assign_each_category_without_granting_admin_access(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $member = User::factory()->create(['is_admin' => false]);

        foreach (['peserta', 'instruktur', 'fasilitator', 'tutor', 'mentor'] as $category) {
            Livewire::test(ManageUser::class)->callAction(TestAction::make('edit')->table($member), data: [
                'participant_category' => $category,
            ])->assertHasNoActionErrors();

            $this->assertSame($category, $member->fresh()->participant_category);
            $this->assertFalse($member->fresh()->canAccessPanel(Filament::getPanel('admin')));
        }
    }

    public function test_admin_cannot_assign_unknown_category(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $member = User::factory()->create();

        Livewire::test(ManageUser::class)->callAction(TestAction::make('edit')->table($member), data: [
            'participant_category' => 'super-admin',
        ])->assertHasActionErrors(['participant_category']);
    }

    public function test_admin_can_create_member_with_multiple_groups_and_repeated_assignment_does_not_duplicate_membership(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $groups = ParticipantGroup::factory()->count(2)->create();
        Livewire::test(ManageUser::class)->callAction('create', data: [
            'name' => 'Anggota Baru', 'email' => 'anggota-baru@example.test', 'password' => 'kata-sandi-pengujian',
            'participant_category' => 'fasilitator', 'participantGroups' => $groups->modelKeys(), 'is_admin' => false,
        ])->assertHasNoActionErrors();
        $member = User::where('email', 'anggota-baru@example.test')->firstOrFail();
        $password = $member->password;
        $this->assertSame('fasilitator', $member->participant_category);
        $this->assertCount(2, $member->participantGroups);

        Livewire::test(ManageUser::class)->callAction(TestAction::make('edit')->table($member), data: [
            'participantGroups' => $groups->modelKeys(),
        ])->assertHasNoActionErrors();
        $this->assertCount(2, $member->fresh()->participantGroups);
        $this->assertSame($password, $member->fresh()->password);
    }

    public function test_admin_can_create_group_and_assign_multiple_members_in_every_category(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        Livewire::test(ManageParticipantGroup::class)->callAction('create', data: [
            'name' => 'Kelompok Berea', 'description' => 'Bertumbuh bersama dalam Injil.',
        ])->assertHasNoActionErrors();
        $group = ParticipantGroup::where('name', 'Kelompok Berea')->firstOrFail();

        foreach (['peserta', 'instruktur', 'fasilitator', 'tutor', 'mentor'] as $category) {
            User::factory()->count(2)->hasAttached($group, [], 'participantGroups')->create(['participant_category' => $category]);
        }

        $this->assertCount(10, $group->members);
        Livewire::test(ManageUser::class)->filterTable('participantGroups', $group->id)
            ->assertCanSeeTableRecords($group->members);
        Livewire::test(ManageUser::class)->filterTable('participant_category', 'mentor')
            ->assertCanSeeTableRecords($group->members->where('participant_category', 'mentor'))
            ->assertCanNotSeeTableRecords($group->members->where('participant_category', 'peserta'));
    }

    public function test_admin_can_move_members_individually_or_together_without_changing_categories_or_classes(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $oldGroup = ParticipantGroup::factory()->create();
        $newGroup = ParticipantGroup::factory()->create();
        $member = User::factory()->hasAttached($oldGroup, [], 'participantGroups')->create(['participant_category' => 'mentor']);
        $other = User::factory()->hasAttached($oldGroup, [], 'participantGroups')->create();
        $untouched = User::factory()->hasAttached($oldGroup, [], 'participantGroups')->create();
        $course = Course::create(['title' => 'KPBI Kelompok', 'slug' => 'kpbi-kelompok', 'is_published' => true]);
        $member->courses()->attach($course);

        Livewire::test(ManageUser::class)->callAction(TestAction::make('edit')->table($member), data: [
            'participantGroups' => [$oldGroup->id, $newGroup->id],
        ])->assertHasNoActionErrors();
        $this->assertTrue($oldGroup->members()->whereKey($member->id)->exists());
        $this->assertTrue($newGroup->members()->whereKey($member->id)->exists());

        Livewire::test(ManageUser::class)->selectTableRecords([$member->id, $other->id])
            ->callAction(TestAction::make('assignGroups')->table()->bulk(), data: ['participant_group_ids' => [$newGroup->id]])
            ->assertHasNoActionErrors();
        $this->assertEquals([$newGroup->id], $other->fresh()->participantGroups->modelKeys());
        $this->assertEquals([$oldGroup->id], $untouched->fresh()->participantGroups->modelKeys());
        $this->assertFalse($oldGroup->members()->whereKey($member->id)->exists());
        $this->assertSame('mentor', $member->fresh()->participant_category);
        $this->assertTrue($member->fresh()->courses()->whereKey($course->id)->exists());

        Livewire::test(ManageUser::class)->callAction(TestAction::make('edit')->table($member), data: [
            'participantGroups' => [],
        ])->assertHasNoActionErrors();
        $this->assertEmpty($member->fresh()->participantGroups);
    }

    public function test_invalid_group_is_rejected_and_group_removal_preserves_member_accounts(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $group = ParticipantGroup::factory()->create();
        $remainingGroup = ParticipantGroup::factory()->create();
        $member = User::factory()->hasAttached([$group, $remainingGroup], [], 'participantGroups')->create();
        Livewire::test(ManageUser::class)->callAction(TestAction::make('edit')->table($member), data: [
            'participantGroups' => [999999],
        ])->assertHasActionErrors(['participantGroups']);
        $group->delete();
        $this->assertEquals([$remainingGroup->id], $member->fresh()->participantGroups->modelKeys());
        $this->assertDatabaseHas('users', ['id' => $member->id]);
    }

    public function test_bulk_assignment_rejects_missing_groups_and_can_clear_memberships(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $group = ParticipantGroup::factory()->create();
        $member = User::factory()->hasAttached($group, [], 'participantGroups')->create();

        Livewire::test(ManageUser::class)->selectTableRecords([$member->id])
            ->callAction(TestAction::make('assignGroups')->table()->bulk(), data: ['participant_group_ids' => [999999]])
            ->assertHasActionErrors(['participant_group_ids']);
        $this->assertEquals([$group->id], $member->fresh()->participantGroups->modelKeys());
        Livewire::test(ManageUser::class)->selectTableRecords([$member->id])
            ->callAction(TestAction::make('assignGroups')->table()->bulk(), data: ['participant_group_ids' => []])
            ->assertHasNoActionErrors();
        $this->assertEmpty($member->fresh()->participantGroups);
    }

    public function test_portal_shows_only_own_group_roster_and_members_cannot_manage_groups(): void
    {
        $group = ParticipantGroup::factory()->create(['name' => 'Kelompok Berea']);
        $otherGroup = ParticipantGroup::factory()->create(['name' => 'Kelompok Korintus']);
        $secondGroup = ParticipantGroup::factory()->create(['name' => 'Kelompok Efesus']);
        $member = User::factory()->hasAttached([$group, $secondGroup], [], 'participantGroups')->create();
        $mentor = User::factory()->hasAttached($group, [], 'participantGroups')->create(['name' => 'Mentor Berea', 'participant_category' => 'mentor', 'phone' => '082134567891']);
        User::factory()->hasAttached($otherGroup, [], 'participantGroups')->create(['name' => 'Anggota Kelompok Lain']);

        $this->get('/peserta')->assertRedirect('/masuk');
        $this->actingAs($member)->get('/peserta')->assertOk()->assertSee('Kelompok Berea')->assertSee('Mentor Berea')
            ->assertSee('Mentor')->assertSee('Kelompok Efesus')->assertDontSee('Kelompok Korintus')->assertDontSee('Anggota Kelompok Lain')
            ->assertDontSee($mentor->email)->assertDontSee($mentor->phone);
        $this->get('/admin/users')->assertForbidden();
        $this->get('/admin/participant-groups')->assertForbidden();
        $this->patch('/peserta', ['participantGroups' => [$otherGroup->id], 'participant_category' => 'instruktur'])->assertStatus(405);
        $this->assertEqualsCanonicalizing([$group->id, $secondGroup->id], $member->fresh()->participantGroups->modelKeys());
        $this->assertSame('peserta', $member->fresh()->participant_category);
    }

    public function test_member_without_group_sees_assignment_message(): void
    {
        $this->actingAs(User::factory()->create())->get('/peserta')->assertOk()
            ->assertSee('Belum ada kelompok')->assertSee('Admin akan menentukan kelompokmu.');
    }
}
