<?php

namespace Tests\Feature;

use App\Mail\VoteLinkMail;
use App\Models\Ballot;
use App\Models\Candidate;
use App\Models\Election;
use App\Models\ElectionVoter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Volt\Volt;
use Tests\TestCase;

class CandidateDisplayTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array{0: ElectionVoter, 1: Candidate}
     */
    protected function makeVoterWithList(string $type = Ballot::TYPE_SINGLE_CHOICE): array
    {
        $election = Election::create([
            'title' => 'Élection test',
            'status' => 'open',
            'created_by' => User::factory()->create()->id,
        ]);

        $ballot = $election->ballots()->create(['title' => 'Thiès', 'type' => $type, 'order' => 1]);
        $candidate = $ballot->candidates()->create(['label' => 'Liste RENOUVEAU', 'photo_path' => 'candidates/photo.png', 'order' => 1]);

        $otherBallot = $election->ballots()->create(['title' => 'Saint-Louis', 'type' => $type, 'order' => 2]);
        $otherBallot->candidates()->create(['label' => 'Liste AUTRE URNE', 'order' => 1]);

        $voter = $election->voters()->create([
            'ballot_id' => $ballot->id, 'name' => 'Électeur Test', 'email' => 'electeur@example.com',
        ]);

        return [$voter, $candidate];
    }

    public function test_le_lien_de_vote_affiche_le_nom_et_la_photo_des_listes_des_louverture(): void
    {
        [$voter, $candidate] = $this->makeVoterWithList();

        $this->get($voter->voteUrl())
            ->assertSee('Liste RENOUVEAU')
            ->assertSee($candidate->photoUrl())
            ->assertDontSee('Liste AUTRE URNE');
    }

    public function test_une_urne_oui_non_affiche_la_liste_concernee(): void
    {
        [$voter, $candidate] = $this->makeVoterWithList(Ballot::TYPE_YESNO);

        Volt::test('public.vote', ['token' => $voter->token])
            ->call('begin')
            ->assertSee('Oui')
            ->assertSee('Liste RENOUVEAU')
            ->assertSee($candidate->photoUrl());
    }

    public function test_lemail_affiche_uniquement_les_listes_de_lurne_de_lelecteur(): void
    {
        [$voter, $candidate] = $this->makeVoterWithList();

        (new VoteLinkMail($voter))
            ->assertSeeInHtml('Liste RENOUVEAU')
            ->assertSeeInHtml('<img src="'.$candidate->photoUrl().'"', false)
            ->assertDontSeeInHtml('Liste AUTRE URNE')
            ->assertSeeInText('Liste RENOUVEAU');
    }

    public function test_la_photo_dune_liste_est_servie_sans_lien_symbolique(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('candidates/photo.png', 'contenu');
        Storage::disk('public')->put('submissions/prive.png', 'contenu');
        [, $candidate] = $this->makeVoterWithList();

        $this->get($candidate->photoUrl())->assertOk()->assertStreamedContent('contenu');
        $this->get('/photos-listes/candidates/absente.png')->assertNotFound();
        $this->get('/photos-listes/submissions/prive.png')->assertNotFound();
    }
}
