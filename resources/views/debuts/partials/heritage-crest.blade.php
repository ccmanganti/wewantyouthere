<span class="mb-heritage-crest {{ $crestClass ?? '' }}" aria-hidden="true">
    <svg viewBox="0 0 140 132" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" focusable="false">
        <ellipse cx="70" cy="63" rx="37" ry="43"/><ellipse cx="70" cy="63" rx="33" ry="39" stroke-width=".6"/><ellipse cx="70" cy="63" rx="40" ry="46" stroke-dasharray=".6 3.2" stroke-width="1.15"/>
        @foreach([false,true] as $mirror)
        <g @if($mirror) transform="translate(140 0) scale(-1 1)" @endif>
            <path d="M68 117C41 111 19 92 17 63C16 47 21 32 30 20"/>
            <path d="M24 91C10 89 5 80 4 73C14 74 22 80 24 91ZM19 78C6 72 3 63 6 55C15 59 20 67 19 78ZM17 63C7 55 8 44 13 37C20 45 21 54 17 63ZM20 48C14 39 17 29 24 23C28 32 26 41 20 48ZM27 33C25 23 32 17 39 13C40 23 35 30 27 33Z"/>
            <path d="M28 97C26 83 31 77 37 73C40 83 36 91 28 97ZM20 81C22 69 29 64 35 63C36 73 29 79 20 81ZM18 64C22 55 28 51 35 51C33 60 27 64 18 64ZM22 47C27 40 32 37 39 38C35 46 29 49 22 47ZM38 108C28 110 17 106 13 98C24 96 32 100 38 108Z"/>
        </g>
        @endforeach
        <path d="M70 113c-9 4-16 11-23 11 6-7 13-12 23-11Zm0 0c9 4 16 11 23 11-6-7-13-12-23-11ZM70 5v10m-4-5h8"/>
        <path d="M70 91l2 3-2 3-2-3 2-3Z" fill="currentColor" stroke="none"/>
    </svg>
    <span class="mb-crest-initials">{{ $initials ?: 'XVIII' }}</span>
</span>
