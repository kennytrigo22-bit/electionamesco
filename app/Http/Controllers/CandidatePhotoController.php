<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CandidatePhotoController extends Controller
{
    /**
     * Sert la photo d'une liste depuis le disque public sans dépendre du lien
     * symbolique public/storage, absent de Git et souvent manquant en hébergement mutualisé.
     */
    public function __invoke(string $path): StreamedResponse
    {
        $disk = Storage::disk('public');

        abort_unless($disk->exists($path), 404);

        return $disk->response($path, headers: ['Cache-Control' => 'public, max-age=604800']);
    }
}
