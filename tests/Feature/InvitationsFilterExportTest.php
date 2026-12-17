<?php

namespace Tests\Feature;

use App\Models\Election;
use App\Models\Form;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Volt\Volt;
use Tests\TestCase;

class InvitationsFilterExportTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected Election $election;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'super_admin']);

        $form = Form::create([
            'title' => 'Recensement', 'slug' => 'recensement', 'status' => 'open', 'created_by' => $this->admin->id,
        ]);
        $section = $form->sections()->create(['title' => 'Section 1', 'order' => 1]);
        $nameField = $form->fields()->create(['form_section_id' => $section->id, 'type' => 'text', 'label' => 'Nom', 'is_identity_name' => true, 'order' => 1]);
        $cityField = $form->fields()->create(['form_section_id' => $section->id, 'type' => 'text', 'label' => 'Ville', 'order' => 2]);
        $form->fields()->create(['form_section_id' => $section->id, 'type' => 'file', 'label' => 'Pièce jointe', 'order' => 3]);

        $this->election = Election::create(['title' => 'Élection close', 'status' => 'closed', 'created_by' => $this->admin->id]);

        foreach ([['Awa Diop', 'Thiès', now()], ['Moussa Sow', 'Dakar', null]] as [$name, $city, $usedAt]) {
            $submission = $form->submissions()->create(['status' => 'validated', 'submitted_at' => now()]);
            $submission->values()->create(['form_field_id' => $nameField->id, 'value' => $name]);
            $submission->values()->create(['form_field_id' => $cityField->id, 'value' => $city]);

            $this->election->voters()->create([
                'form_submission_id' => $submission->id, 'name' => $name, 'email' => str($name)->slug().'@example.com', 'used_at' => $usedAt,
            ]);
        }
    }

    public function test_le_filtre_de_participation_restreint_la_liste_et_lexport(): void
    {
        $component = Volt::actingAs($this->admin)
            ->test('admin.votes.invitations', ['election' => $this->election])
            ->set('voteFilter', 'not_voted')
            ->assertSee('Moussa Sow')
            ->assertDontSee('Awa Diop');

        $export = $this->streamedContent($component->call('exportExcel'));

        $this->assertStringContainsString('Moussa Sow', $export);
        $this->assertStringNotContainsString('Awa Diop', $export);
    }

    public function test_les_champs_du_formulaire_choisis_sont_affiches_et_exportes(): void
    {
        $component = Volt::actingAs($this->admin)
            ->test('admin.votes.invitations', ['election' => $this->election])
            ->assertViewHas('availableColumns', fn ($columns) => $columns->all() === ['Ville'])
            ->set('voteFilter', 'voted')
            ->set('extraColumns', ['Ville'])
            ->assertSee('Thiès');

        $export = $this->streamedContent($component->call('exportExcel'));

        $this->assertStringContainsString('<th>Ville</th>', $export);
        $this->assertStringContainsString('<td>Thiès</td>', $export);
        $this->assertStringNotContainsString('Dakar', $export);
    }

    protected function streamedContent($component): string
    {
        $download = $component->effects['download'];

        return base64_decode($download['content']);
    }
}
