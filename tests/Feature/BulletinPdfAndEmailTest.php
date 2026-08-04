<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Classe;
use App\Models\Niveau;
use App\Models\Cours;
use App\Models\Lecon;
use App\Models\Apprenant;
use App\Models\Inscription;
use App\Models\Note;
use App\Models\TypeEvaluation;
use App\Models\CalculMontant;
use App\Models\Bulletin;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Event;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class BulletinPdfAndEmailTest extends TestCase
{
    use DatabaseTransactions;

    public function test_bulletin_consignation_and_pdf_email_access_checks()
    {
        Mail::fake();

        // 1. Authenticate an admin user
        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            $this->markTestSkipped('No admin user found to run the test.');
        }
        $this->actingAs($admin);

        // Get class, niveau, type_evaluation
        $classe = Classe::first();
        $typeEvaluation = TypeEvaluation::first();
        if (!$classe || !$typeEvaluation) {
            $this->markTestSkipped('Required class or evaluation type not found.');
        }

        // Create course & lesson
        $cours = Cours::create([
            'libellecours' => 'Physics Test ' . uniqid(),
        ]);
        $lecon = Lecon::create([
            'id_niveau' => $classe->IdNiveau,
            'idcours' => $cours->idcours,
            'coef' => 2,
        ]);

        // Create learner & inscription
        $learner = Apprenant::create([
            'NomApprenant' => 'TESTBULLETIN',
            'PrenomApprenant' => 'PUPIL',
            'SexeApprenant' => 'M',
            'DateNaisApprenant' => '2015-05-10',
            'ecole_id' => $admin->ecole_id,
        ]);
        $inscription = Inscription::create([
            'IdApprenant' => $learner->IdApprenant,
            'IdClasse' => $classe->IdClasse,
            'AnneeScolaire' => 1,
            'DateInscription' => date('Y-m-d'),
            'ecole_id' => $admin->ecole_id,
        ]);

        // Check note entry and subsequent bulletin consignation
        $response = $this->post(route('notes.store'), [
            'classe' => $classe->IdClasse,
            'type_evaluation' => $typeEvaluation->id_type_evaluation,
            'lecon' => $lecon->id_lecon,
            'note' => [
                $inscription->IdInscription => 15.5
            ]
        ]);

        $response->assertSessionHasNoErrors();

        // Assert that the bulletin record was successfully saved/consigned in the database
        $this->assertDatabaseHas('bulletin', [
            'id_inscription' => $inscription->IdInscription,
            'id_evaluation' => $typeEvaluation->id_type_evaluation,
            'moyenne_generale' => 15.5,
        ]);

        // Mock payment check to see if download/email is blocked when tuition is not paid (reste_total > 0)
        CalculMontant::updateOrCreate(
            ['IdInscription' => $inscription->IdInscription],
            [
                'reste_total' => 5000.00,
                'reste_tranche' => 0.00,
                'frais_paye' => 0.00,
                'total_frais' => 5000.00,
                'ecole_id' => $admin->ecole_id,
            ]
        );

        // Admin can download even when tuition is not paid
        $dlResponse = $this->get(route('notes.bulletin.download', $inscription->IdInscription));
        $dlResponse->assertStatus(200);
        $dlResponse->assertHeader('content-type', 'application/pdf');

        // Email to parent is blocked when tuition is not paid
        $emailResponse = $this->post(route('notes.bulletin.email', $inscription->IdInscription));
        $emailResponse->assertSessionHas('error');

        // Now set reste_total to 0 (meaning tuition is fully paid)
        CalculMontant::updateOrCreate(
            ['IdInscription' => $inscription->IdInscription],
            [
                'reste_total' => 0.00,
                'reste_tranche' => 0.00,
                'frais_paye' => 5000.00,
                'total_frais' => 5000.00,
                'ecole_id' => $admin->ecole_id,
            ]
        );

        // Create parent and link to learner to check email sending
        $parent = \App\Models\ParentModel::create([
            'NomParent' => 'TESTPARENT',
            'PrenomParent' => 'FATHER',
            'SexeParent' => 'M',
            'TelephoneParent' => '99999999',
            'EmailParent' => 'parent_test_email@example.com',
            'ecole_id' => $admin->ecole_id,
        ]);
        DB::table('famille')->insert([
            'IdApprenant' => $learner->IdApprenant,
            'IdParent' => $parent->IdParent,
        ]);

        // Sending Email should succeed now
        $emailResponsePaid = $this->post(route('notes.bulletin.email', $inscription->IdInscription));
        $emailResponsePaid->assertSessionHas('success');

        // Assert that the email was actually sent to the parent's email address
        Mail::assertSent(\App\Mail\BulletinMail::class, function ($mail) use ($parent) {
            return $mail->hasTo($parent->EmailParent);
        });
    }
}
