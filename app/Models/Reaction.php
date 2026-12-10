<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reaction extends Model
{
    protected $table = 'announcement_reactions';

    protected $fillable = ['user_id', 'announcement_id', 'type'];

    public const TYPES = [
        'like' => ['icon' => 'thumbs-up', 'label' => 'Like'],
        'love' => ['icon' => 'heart', 'label' => 'Love'],
        'celebrate' => ['icon' => 'party-popper', 'label' => 'Celebrate'],
    ];

    /** Counts per reaction type, plus which ones the given user already picked. */
    public static function summary(int $announcementId, int $userId): array
    {
        $counts = static::where('announcement_id', $announcementId)
            ->selectRaw('type, count(*) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        $mine = static::where('announcement_id', $announcementId)
            ->where('user_id', $userId)
            ->pluck('type')
            ->all();

        $out = [];
        foreach (self::TYPES as $type => $meta) {
            $out[] = [
                'type' => $type,
                'icon' => $meta['icon'],
                'label' => $meta['label'],
                'count' => (int) ($counts[$type] ?? 0),
                'mine' => in_array($type, $mine, true),
            ];
        }

        return $out;
    }
}
