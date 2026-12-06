<span class="mb-engraved-corners" aria-hidden="true">
@foreach(['tl','tr','bl','br'] as $corner)
<svg class="mb-corner mb-corner-{{ $corner }}" viewBox="0 0 80 80" fill="none" stroke="currentColor" stroke-width=".95" stroke-linecap="round" stroke-linejoin="round" focusable="false">
<path d="M4 75V4h71M9 58V9h49M4 22c10 0 18-8 18-18M9 34c14 0 25-11 25-25"/>
<path d="M14 55c0-20 10-31 27-39M17 43c-5-8-3-14 2-19 5 7 5 14-2 19ZM24 31c-1-9 4-15 12-18 1 8-4 15-12 18ZM18 46c6-9 13-10 21-7-4 7-12 9-21 7ZM30 24c7-8 14-9 23-5-6 6-14 8-23 5Z"/>
<path d="M5 65c9-3 9-8 5-10M65 5c-3 9-8 9-10 5"/><circle cx="14" cy="14" r="2"/>
</svg>
@endforeach
</span>
