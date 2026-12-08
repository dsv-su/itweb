<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class SettingsVice extends Model
{
    use HasFactory;

    protected $casts = [
        'monthly_stats_recipients' => 'array',
        'grant_notification_recipients' => 'array',
        'sent_notification_recipients' => 'array',
        'unit_head_ids' => 'array',
    ];

    public static function unitHeadIds(?self $settings): array
    {
        return $settings?->unit_head_ids ?? User::query()
            ->whereIn('id', DB::table('group_user')->select('user_id')->where('group_id', 'enhetschef'))
            ->whereNotNull('unit')
            ->pluck('id')
            ->all();
    }
}
