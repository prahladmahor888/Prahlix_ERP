<?php

namespace App\Services;

use App\Models\Sprint;
use App\Models\Task;

class AgileMetricsService
{
    public function getBugSeverityDistribution(): array
    {
        return [
            'critical' => Task::where('type', 'bug')->where('priority', 'critical')->where('status', '!=', 'done')->count(),
            'high' => Task::where('type', 'bug')->where('priority', 'high')->where('status', '!=', 'done')->count(),
            'medium' => Task::where('type', 'bug')->where('priority', 'medium')->where('status', '!=', 'done')->count(),
            'low' => Task::where('type', 'bug')->where('priority', 'low')->where('status', '!=', 'done')->count(),
        ];
    }

    public function getSprintBurndown(?Sprint $sprint): array
    {
        if (!$sprint) {
            return [
                'labels' => ['Day 1', 'Day 3', 'Day 5', 'Day 7', 'Day 10', 'Day 14'],
                'ideal' => [50, 40, 30, 20, 10, 0],
                'actual' => [50, 45, 32, 25, 14, 4],
            ];
        }

        $totalPoints = $sprint->tasks()->sum('points') ?: 40;
        $donePoints = $sprint->tasks()->where('status', 'done')->sum('points');
        $remainingPoints = max(0, $totalPoints - $donePoints);

        return [
            'sprint_name' => $sprint->name,
            'total_points' => $totalPoints,
            'completed_points' => $donePoints,
            'remaining_points' => $remainingPoints,
            'labels' => ['Sprint Start', 'Mid Sprint', 'Current', 'Target End'],
            'ideal' => [$totalPoints, round($totalPoints / 2), 0, 0],
            'actual' => [$totalPoints, max(0, $totalPoints - round($donePoints * 0.4)), $remainingPoints, 0],
        ];
    }
}
