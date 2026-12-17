<?php

namespace Database\Seeders;

use App\Models\EventType;
use App\Models\EventQuestion;
use App\Models\InvitationTemplate;
use Illuminate\Database\Seeder;

class DebutTemplateSeeder extends Seeder
{
    public function run(): void
    {
        // Read the shipped definitions even if a deploy has a stale config cache.
        $definition = require config_path('debut.php');
        $event = EventType::firstOrCreate(['slug' => 'debut'], ['name' => 'Debut', 'is_active' => true]);
        foreach ($definition['fields'] as $key => [$label, $type, $required, $group]) {
            EventQuestion::firstOrCreate(['event_type_id' => $event->id, 'key' => $key], [
                'label' => $label, 'type' => $type, 'is_required' => $required,
                'is_enabled' => true, 'group_key' => match ($group) {
                    'Celebrant', 'Event details' => 'essentials',
                    'Guest information', 'Messages' => 'messages',
                    default => 'people',
                },
                'sort_order' => array_search($key, array_keys($definition['fields']), true) * 10,
            ]);
        }
        InvitationTemplate::firstOrCreate(['slug' => $definition['slug']], [
            'event_type_id' => $event->id, 'name' => 'Maison Bleu · The Eighteenth Chapter',
            'status' => 'published', 'is_premium' => false, 'version' => 1,
            'settings' => [
                'renderer' => 'builtin_debut', 'theme' => 'maison_bleu',
                'description' => 'An elegant old-money debut invitation in midnight navy, brushed gold and ivory, with a stationery opening and refined portrait gallery.',
            ],
        ]);
        InvitationTemplate::firstOrCreate(['slug' => 'fleur-focus-debut'], [
            'event_type_id' => $event->id, 'name' => 'Fleur & Focus · In Full Bloom',
            'status' => 'published', 'is_premium' => false, 'version' => 1,
            'settings' => ['renderer' => 'builtin_debut', 'theme' => 'fleur_focus',
                'description' => 'A pink and maroon floral photography invitation with a camera shutter opening, film strip album and contact-sheet gallery.'],
        ]);
    }
}
