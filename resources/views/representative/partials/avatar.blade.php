{{-- Farmer photo, or their initials. Needs $farmer; $class adds e.g. "lg". --}}
@if ($farmer->photo())
<img src="{{ asset($farmer->photo()) }}" alt="{{ $farmer->name }}" class="rp-avatar {{ $class ?? '' }}">
@else
<span class="rp-avatar {{ $class ?? '' }}">{{ collect(preg_split('/\s+/', trim($farmer->name)))->filter()->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('') }}</span>
@endif
