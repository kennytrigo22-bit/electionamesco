<x-mail::message>
# Bonjour {{ $voter->displayName() }},

Vous êtes invité(e) à voter pour l'élection **{{ $voter->election->title }}** organisée par l'amicale.

@foreach ($voter->accessibleBallots() as $ballot)
@if ($ballot->candidates->isNotEmpty())
## {{ $ballot->title }}

<table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="margin-bottom: 24px;">
@foreach ($ballot->candidates as $candidate)
<tr>
@if ($candidate->photoUrl())
<td width="76" style="padding: 8px 12px 8px 0;"><img src="{{ $candidate->photoUrl() }}" alt="{{ $candidate->label }}" width="64" height="64" style="display: block; width: 64px; height: 64px; border-radius: 8px; object-fit: cover;"></td>
<td style="padding: 8px 0;"><strong>{{ $candidate->label }}</strong></td>
@else
<td colspan="2" style="padding: 8px 0;"><strong>{{ $candidate->label }}</strong></td>
@endif
</tr>
@endforeach
</table>

@endif
@endforeach
Ce lien est personnel et à usage unique : il ne peut servir qu'une seule fois.

<x-mail::button :url="$voter->voteUrl()">
Accéder au vote
</x-mail::button>

Si vous n'êtes pas à l'origine de cette inscription, vous pouvez ignorer cet email.

Merci,<br>
L'équipe de la Commission Électorale Indépendante (CEI)
</x-mail::message>
