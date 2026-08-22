@switch($name)
    @case('home')
        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 11.5 12 4l9 7.5"/><path d="M5 10.5V21h5v-6h4v6h5V10.5"/></svg>
        @break
    @case('scale')
        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v18"/><path d="M5 7h14"/><path d="M6 7l-3 6h6L6 7Z"/><path d="M18 7l-3 6h6l-3-6Z"/><path d="M8 21h8"/></svg>
        @break
    @case('shield')
        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 20 6v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3Z"/><path d="M12 8v7"/><path d="M8.5 11.5h7"/></svg>
        @break
    @case('utensils')
        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 3v8"/><path d="M8 3v8"/><path d="M3 3v8c0 2 1.5 3 3.5 3V21"/><path d="M14 3v18"/><path d="M20 3c-2.5 1.5-4 4.5-4 8h4V3Z"/></svg>
        @break
    @case('users')
        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/><path d="M4 21v-2a5 5 0 0 1 5-5h6a5 5 0 0 1 5 5v2"/><path d="M4 10a3 3 0 0 0 3 3"/><path d="M20 10a3 3 0 0 1-3 3"/></svg>
        @break
    @case('book')
        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h10a4 4 0 0 1 4 4v12H8a3 3 0 0 1-3-3V4Z"/><path d="M8 4v13a3 3 0 0 0 3 3"/><path d="M9 8h6"/><path d="M9 12h6"/></svg>
        @break
    @case('sun')
        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v3"/><path d="M12 19v3"/><path d="m4.9 4.9 2.1 2.1"/><path d="m17 17 2.1 2.1"/><path d="M2 12h3"/><path d="M19 12h3"/><path d="m4.9 19.1 2.1-2.1"/><path d="m17 7 2.1-2.1"/></svg>
        @break
    @case('car')
        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 13 6 7h12l2 6"/><path d="M3 13h18v6h-3v-2H6v2H3v-6Z"/><path d="M7 16h.01"/><path d="M17 16h.01"/></svg>
        @break
    @default
        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 5h5v5H5z"/><path d="M14 5h5v5h-5z"/><path d="M5 14h5v5H5z"/><path d="M14 14h5v5h-5z"/></svg>
@endswitch
