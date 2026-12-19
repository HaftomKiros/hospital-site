<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageVisit extends Model
{
    protected $fillable = ['page', 'ip', 'session_id', 'user_agent', 'referer'];

    // ── Stat helpers ──────────────────────────────────────

    /** Total all-time visits */
    public static function totalVisits(): int
    {
        return static::count();
    }

    /** Unique visitors (by session) all-time */
    public static function uniqueVisitors(): int
    {
        return static::distinct('session_id')->count('session_id');
    }

    /** Visits today */
    public static function todayVisits(): int
    {
        return static::whereDate('created_at', today())->count();
    }

    /** Unique visitors today */
    public static function todayUnique(): int
    {
        return static::whereDate('created_at', today())
                     ->distinct('session_id')->count('session_id');
    }

    /** Visits this week */
    public static function weekVisits(): int
    {
        return static::where('created_at', '>=', now()->startOfWeek())->count();
    }

    /** Visits this month */
    public static function monthVisits(): int
    {
        return static::where('created_at', '>=', now()->startOfMonth())->count();
    }

    /** Last 7 days chart data [ ['date'=>'Mon', 'visits'=>12], ... ] */
    public static function last7Days(): array
    {
        $days = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $days[] = [
                'date'   => $date->format('D'),
                'full'   => $date->format('M d'),
                'visits' => static::whereDate('created_at', $date->toDateString())->count(),
                'unique' => static::whereDate('created_at', $date->toDateString())
                                  ->distinct('session_id')->count('session_id'),
            ];
        }
        return $days;
    }

    /** Top pages */
    public static function topPages(int $limit = 5): \Illuminate\Support\Collection
    {
        return static::selectRaw('page, count(*) as visits')
                     ->groupBy('page')
                     ->orderByDesc('visits')
                     ->limit($limit)
                     ->get();
    }
}
