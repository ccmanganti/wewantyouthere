<svg class="mb-icon {{ $iconClass ?? '' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
@switch($icon)
@case('calendar')
<rect x="3" y="5.5" width="18" height="15" rx="1.5"/><path d="M7 3v5m10-5v5M3 10h18m-13 5h2m4 0h2m-8 3h2"/><circle cx="15.5" cy="17.5" r="1.8"/>
@break
@case('clock')
<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="6.7" stroke-width=".6"/><path d="M12 6.5v5.5l3.5 2M12 3v1.5m0 15V21M3 12h1.5m15 0H21"/>
@break
@case('toast')
<path d="M4 3h6l-1 7a3 3 0 0 1-4 0L4 3Zm3 9v8m-3 0h6M14 3h6l-1 7a3 3 0 0 1-4 0l-1-7Zm3 9v8m-3 0h6M4.6 7.5h4.8m5.2 0h4.8M12 2v2"/>
@break
@case('venue')
<path d="M2.5 9 12 3l9.5 6H2.5ZM4 11h16M3 20h18M2 22h20M6 11v9m4-9v9m4-9v9m4-9v9"/><circle cx="12" cy="7" r=".9"/>
@break
@case('pin')
<path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z"/><circle cx="12" cy="10" r="2.4"/>
@break
@case('attire')
<path d="M10 3H7l-4 4 3 4 2-2v12h8V9l2 2 3-4-4-4h-3l-2 3-2-3Zm-2 5 4 5 4-5m-4 5v8"/><path d="M14 15h1m-1 3h1"/>
@break
@case('palette')
<path d="M4 20 3 6a2 2 0 0 1 2-2h4v15m0 0 6-14a2 2 0 0 1 2.7-1L21 6l-7 14H6a2 2 0 0 1-2-2Z"/><circle cx="7" cy="17" r=".9"/><path d="M12 14h7l2 6H12"/>
@break
@case('envelope')
<rect x="2.5" y="5" width="19" height="14" rx="1"/><path d="m3 6 9 7 9-7M3 18l6-6m12 6-6-6"/><circle cx="12" cy="13" r="1.6" fill="currentColor" stroke="none"/>
@break
@case('gift')
<path d="M3 10h18v4H3zm2 4v7h14v-7M12 10v11m-1-11C3 10 5 3 9 5c2 1 3 5 3 5Zm2 0c8 0 6-7 2-5-2 1-3 5-3 5Z"/>
@break
@case('expand')
<path d="M13 3h8v8m0-8-7 7M11 21H3v-8m0 8 7-7"/>
@break
@case('down')
<path d="M12 3v17m-5-5 5 5 5-5"/>
@break
@case('left')
<path d="m14 5-7 7 7 7m-7-7h14"/>
@break
@case('right')
<path d="m10 5 7 7-7 7m7-7H3"/>
@break
@case('close')
<path d="m6 6 12 12M18 6 6 18"/>
@break
@case('flourish')
<path d="M12 7c0 3 2 5 5 5-3 0-5 2-5 5 0-3-2-5-5-5 3 0 5-2 5-5Z" fill="currentColor" stroke="none"/><path d="M3 12h2m14 0h2"/>
@break
@case('botanical')
<path d="M6 22C8 15 13 8 19 2M8 17C2 15 3 10 5 8c4 2 6 5 3 9Zm3-5c-5-2-3-7-1-9 3 3 4 6 1 9Zm4-5c0-4 3-6 6-6 0 4-2 6-6 6ZM10 16c3-5 8-5 11-2-3 4-8 5-11 2Zm4-6c2-4 5-5 9-3-2 4-5 5-9 3Z"/>
@break
@endswitch
</svg>
