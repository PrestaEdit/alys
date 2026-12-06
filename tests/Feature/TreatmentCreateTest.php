<?php

use App\Livewire\TreatmentCreate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

it('démarre à l\'étape 1', function () {
    Livewire::test(TreatmentCreate::class)
        ->assertSet('step', 1);
});

it('nextStep valide le nom avant d\'avancer', function () {
    Livewire::test(TreatmentCreate::class)
        ->call('nextStep')
        ->assertHasErrors(['name']);
});

it('nextStep avance à l\'étape 2 si étape 1 valide', function () {
    Livewire::test(TreatmentCreate::class)
        ->set('name', 'Méthotrexate')
        ->set('type', 'daily')
        ->set('color', '#3b82f6')
        ->call('nextStep')
        ->assertSet('step', 2);
});

it('applicableSteps exclut posologie si acte médical', function () {
    $component = Livewire::test(TreatmentCreate::class)
        ->set('isMedicalAct', true);

    expect($component->instance()->applicableSteps())->not->toContain(3);
});

it('applicableSteps exclut récurrence si type non cyclique', function () {
    $component = Livewire::test(TreatmentCreate::class)
        ->set('type', 'daily');

    expect($component->instance()->applicableSteps())->not->toContain(4);
});

it('applicableSteps inclut toutes les étapes si cyclique non-médical', function () {
    $component = Livewire::test(TreatmentCreate::class)
        ->set('type', 'cyclic')
        ->set('isMedicalAct', false);

    expect($component->instance()->applicableSteps())->toBe([1, 2, 3, 4, 6, 5]);
});

it('nextStep saute l\'étape 3 si acte médical', function () {
    Livewire::test(TreatmentCreate::class)
        ->set('name', 'Acte test')
        ->set('type', 'daily')
        ->set('color', '#3b82f6')
        ->set('isMedicalAct', true)
        ->call('nextStep') // 1 → 2
        ->assertSet('step', 2)
        ->call('nextStep') // 2 → 6 (3 et 4 skippés, 6 = notifications)
        ->assertSet('step', 6);
});

it('prevStep revient en arrière', function () {
    Livewire::test(TreatmentCreate::class)
        ->set('name', 'Test')
        ->set('type', 'daily')
        ->set('color', '#3b82f6')
        ->call('nextStep')
        ->assertSet('step', 2)
        ->call('prevStep')
        ->assertSet('step', 1);
});

it('stepLabel retourne le bon titre', function () {
    $component = Livewire::test(TreatmentCreate::class);
    expect($component->instance()->stepLabel())->toBe('Informations de base');
});

it('updatedIsMedicalAct resets step when current step becomes inapplicable', function () {
    Livewire::test(TreatmentCreate::class)
        ->set('name', 'Test')
        ->set('type', 'daily')
        ->set('color', '#3b82f6')
        ->call('nextStep') // → 2
        ->call('nextStep') // → 3
        ->assertSet('step', 3)
        ->set('isMedicalAct', true) // step 3 no longer applicable
        ->assertSet('step', 1);
});

it('updatedType resets step when cyclic step becomes inapplicable', function () {
    Livewire::test(TreatmentCreate::class)
        ->set('name', 'Test')
        ->set('type', 'cyclic')
        ->set('color', '#3b82f6')
        ->call('nextStep') // → 2
        ->call('nextStep') // → 3
        ->call('nextStep') // → 4
        ->assertSet('step', 4)
        ->set('type', 'daily') // step 4 no longer applicable
        ->assertSet('step', 1);
});

it('pré-remplit le formulaire depuis le traitement à dupliquer', function () {
    $this->seed(\Database\Seeders\DatabaseSeeder::class);
    $vcr = \App\Models\Treatment::where('name', 'VCR')->first();

    Livewire::withQueryParams(['from' => $vcr->id])
        ->test(TreatmentCreate::class)
        ->assertSet('duplicateFromId', $vcr->id)
        ->assertSet('name', 'VCR')
        ->assertSet('type', $vcr->type)
        ->assertSet('frequencyWeeks', $vcr->frequency_weeks)
        ->assertSet('archiveSource', true);
});

it('archive l\'original et rattache ses traitements liés à la copie', function () {
    $this->seed(\Database\Seeders\DatabaseSeeder::class);
    $vcr  = \App\Models\Treatment::where('name', 'VCR')->first();
    $dexa = \App\Models\Treatment::where('name', 'Dexaméthasone')->first();

    Livewire::withQueryParams(['from' => $vcr->id])
        ->test(TreatmentCreate::class)
        ->set('recurrenceStart', now()->addDays(3)->toDateString())
        ->call('save');

    $copy = \App\Models\Treatment::where('name', 'VCR')->whereNull('archived_at')->first();

    expect($vcr->fresh()->archived_at)->not->toBeNull();
    expect($copy)->not->toBeNull();
    expect($copy->id)->not->toBe($vcr->id);
    expect($dexa->fresh()->parent_treatment_id)->toBe($copy->id);
});
