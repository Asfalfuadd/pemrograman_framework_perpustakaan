@props(['loan'])

@php
    $isOverdue = $loan->status === 'dipinjam' && $loan->due_date && $loan->due_date->lt(\Carbon\Carbon::today());

    [$badge, $icon, $label] = match (true) {
        $loan->status === 'dikembalikan' => ['bg-emerald-50 text-emerald-800 ring-emerald-600/20', 'check-circle', 'Dikembalikan'],
        $loan->status === 'terlambat'    => ['bg-red-50 text-red-800 ring-red-600/20', 'warning-circle', 'Terlambat'],
        $isOverdue                       => ['bg-red-50 text-red-800 ring-red-600/20', 'warning-circle', 'Terlambat'],
        default                          => ['bg-amber-50 text-amber-800 ring-amber-600/20', 'clock', 'Dipinjam'],
    };
@endphp

<span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset {{ $badge }}">
    @if ($icon === 'check-circle')
        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
            <path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm45.66,85.66-56,56a8,8,0,0,1-11.32,0l-24-24a8,8,0,0,1,11.32-11.32L112,148.69l50.34-50.35a8,8,0,0,1,11.32,11.32Z"></path>
        </svg>
    @elseif ($icon === 'warning-circle')
        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
            <path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm-8,56a8,8,0,0,1,16,0v56a8,8,0,0,1-16,0Zm8,104a12,12,0,1,1,12-12A12,12,0,0,1,128,184Z"></path>
        </svg>
    @else
        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
            <path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Zm40-88a8,8,0,0,1-8,8H128a8,8,0,0,1-8-8V88a8,8,0,0,1,16,0v32h24A8,8,0,0,1,168,128Z"></path>
        </svg>
    @endif
    {{ $label }}
</span>
