@props(['candidate', 'photoClass' => 'size-10'])
<span {{ $attributes->merge(['class' => 'flex items-center gap-3 text-left']) }}>
    @if ($candidate->photoUrl())
        <img src="{{ $candidate->photoUrl() }}" alt="{{ $candidate->label }}" class="{{ $photoClass }} shrink-0 rounded-full object-cover">
    @else
        <x-person-avatar :name="$candidate->label" :class="$photoClass.' shrink-0'" />
    @endif
    <span>
        <span class="block font-medium">{{ $candidate->label }}</span>
        @if ($candidate->description)<span class="block text-xs text-muted-foreground">{{ $candidate->description }}</span>@endif
        @if (! empty($candidate->members))
            <span class="mt-1 block space-y-0.5 text-xs text-muted-foreground">
                @foreach ($candidate->members as $member)
                    <span class="block">{{ $member['role'] }} : {{ $member['name'] }}</span>
                @endforeach
            </span>
        @endif
    </span>
</span>
