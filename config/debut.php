<?php

return [
    'slug' => 'maison-bleu-debut',
    'fields' => [
        'debutante_name' => ['Full name', 'text', true, 'Celebrant'],
        'event_title' => ['Event title', 'text', true, 'Celebrant'],
        'parent_name' => ['Parent / guardian', 'text', false, 'Celebrant'],
        'event_date' => ['Event date', 'date', true, 'Event details'],
        'call_time' => ['Guest arrival / call time', 'time', false, 'Event details'],
        'event_time' => ['Program start', 'time', true, 'Event details'],
        'venue_name' => ['Venue name', 'text', true, 'Event details'],
        'venue_address' => ['Venue address', 'textarea', true, 'Event details'],
        'dress_code' => ['Dress code', 'textarea', false, 'Guest information'],
        'color_motif' => ['Event color motif', 'text', false, 'Guest information'],
        'rsvp_contact' => ['RSVP email', 'email', false, 'Guest information'],
        'gift_message' => ['Gift note', 'textarea', false, 'Guest information'],
        'host_message' => ['Invitation message', 'textarea', false, 'Messages'],
        'godparents' => ['Godparents (if applicable)', 'textarea', false, 'Optional traditions'],
        'eighteen_roses' => ['18 Roses', 'textarea', false, 'Optional traditions'],
        'eighteen_candles' => ['18 Candles', 'textarea', false, 'Optional traditions'],
        'eighteen_treasures' => ['18 Treasures', 'textarea', false, 'Optional traditions'],
    ],
    // Fictional showcase only: never fill a real invitation with sample answers.
    'sample' => [
        'debutante_name' => 'Isabel Grace',
        'event_title' => 'An evening of eighteen',
        'event_date' => '2027-06-19',
        'call_time' => '16:30',
        'event_time' => '17:00',
        'venue_name' => 'The Grand Hall',
        'venue_address' => 'Illustrative venue, Philippines',
        'dress_code' => 'Semi-formal (light blue, cream, beige, black)',
        'color_motif' => 'Navy blue, silver and white',
        'host_message' => 'A new chapter, a beautiful evening, and the people who make life meaningful. Join me as I celebrate eighteen.',
        'gift_message' => 'Your presence is the most wonderful gift.',
    ],
];
