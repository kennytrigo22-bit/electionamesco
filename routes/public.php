<?php

use App\Http\Controllers\CandidatePhotoController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Volt::route('/', 'public.index')->name('home');

Volt::route('formulaires/{form:slug}', 'public.form-fill')->name('forms.show');

Volt::route('acces-vote', 'public.vote-access')->name('vote.access');

Volt::route('elections/{election}/candidature', 'public.candidacy-apply')->name('candidacy.apply');

Volt::route('vote/{token}', 'public.vote')->name('vote.show');

// Sans le groupe "web" : ni session ni en-têtes anti-cache pour de simples images.
Route::get('photos-listes/{path}', CandidatePhotoController::class)
    ->where('path', '(candidates|candidacies)/[A-Za-z0-9_-]+\.[A-Za-z0-9]+')
    ->withoutMiddleware('web')
    ->name('candidates.photo');
