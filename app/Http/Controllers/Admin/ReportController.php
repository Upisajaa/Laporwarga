<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\ComplaintAssignment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    private const PERIOD_OPTIONS = [
        'today' => 'Hari ini',
        'last_7_days' => '7 hari terakhir',
        'this_month' => 'Bulan ini',
        'last_6_months' => '6 bulan terakhir',
        'this_year' => 'Tahun ini',
        'custom' => 'Rentang tanggal khusus',
    ];

    private const PROCESSING_STATUSES = [
        'diverifikasi',
        'ditugaskan',
        'sedang_diproses',
        'menunggu_validasi',
        'perlu_revisi',
    ];

    private const PRIORITY_OPTIONS = [
        'rendah' => ['label' => 'Rendah', 'color' => '#22C55E'],
        'sedang' => ['label' => 'Sedang', 'color' => '#EAB308'],
        'tinggi' => ['label' => 'Tinggi', 'color' => '#F97316'],
        'darurat' => ['label' => 'Darurat', 'color' => '#EF4444'],
    ];

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'period' => ['nullable', Rule::in(array_keys(self::PERIOD_OPTIONS))],
            'date_from' => ['required_if:period,custom', 'nullable', 'date', 'before_or_equal:today'],
            'date_to' => ['required_if:period,custom', 'nullable', 'date', 'after_or_equal:date_from', 'before_or_equal:today'],
        ]);

        $period = $validated['period'] ?? 'last_6_months';
        $selectedPeriod = $validated['period'] ?? $request->old('period');
        if (! is_string($selectedPeriod) || ! array_key_exists($selectedPeriod, self::PERIOD_OPTIONS)) {
            $selectedPeriod = $period;
        }
        $now = now();
        [$startDate, $endDate] = $this->resolveDateRange($period, $validated, $now);
        $periodLabel = $period === 'custom'
            ? $startDate->locale('id')->translatedFormat('d M Y').' – '.$endDate->locale('id')->translatedFormat('d M Y')
            : self::PERIOD_OPTIONS[$period];

        $complaints = Complaint::query()->whereBetween('complaints.created_at', [$startDate, $endDate]);
        $statusCounts = (clone $complaints)
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status')
            ->map(fn ($count): int => (int) $count);

        $counts = [
            'total' => (int) (clone $complaints)->count(),
            'resolved' => (int) $statusCounts->get('selesai', 0),
            'processing' => (int) $statusCounts->only(self::PROCESSING_STATUSES)->sum(),
            'waiting' => (int) $statusCounts->get('menunggu_verifikasi', 0),
            'rejected' => (int) $statusCounts->get('ditolak', 0),
        ];

        $statusItems = [
            ['label' => 'Selesai', 'count' => $counts['resolved'], 'color' => '#16A34A'],
            ['label' => 'Sedang Diproses', 'count' => $counts['processing'], 'color' => '#EAB308'],
            ['label' => 'Menunggu Verifikasi', 'count' => $counts['waiting'], 'color' => '#60A5FA'],
            ['label' => 'Ditolak', 'count' => $counts['rejected'], 'color' => '#EF4444'],
            ['label' => 'Dibatalkan', 'count' => (int) $statusCounts->get('dibatalkan', 0), 'color' => '#64748B'],
        ];
        $otherStatusCount = max(0, $counts['total'] - array_sum(array_column($statusItems, 'count')));

        if ($otherStatusCount > 0) {
            $statusItems[] = ['label' => 'Status lainnya', 'count' => $otherStatusCount, 'color' => '#8B5CF6'];
        }

        $statusItems = array_values(array_filter($statusItems, fn (array $item): bool => $item['count'] > 0));
        $statusChart = $this->makeDonutChart($statusItems, $counts['total']);

        $priorityCounts = (clone $complaints)
            ->selectRaw('priority, COUNT(*) as aggregate')
            ->groupBy('priority')
            ->pluck('aggregate', 'priority')
            ->map(fn ($count): int => (int) $count)
            ->all();
        $priorityCounts = array_replace(
            array_fill_keys(array_keys(self::PRIORITY_OPTIONS), 0),
            array_intersect_key($priorityCounts, self::PRIORITY_OPTIONS),
        );
        $priorityItems = [];

        foreach (self::PRIORITY_OPTIONS as $priority => $option) {
            $priorityItems[] = [
                'label' => $option['label'],
                'count' => $priorityCounts[$priority] ?? 0,
                'color' => $option['color'],
            ];
        }

        $unassignedPriorityCount = (clone $complaints)->whereNull('priority')->count();

        if ($unassignedPriorityCount > 0) {
            $priorityCounts['belum_diatur'] = (int) $unassignedPriorityCount;
            $priorityItems[] = [
                'label' => 'Belum diatur',
                'count' => (int) $unassignedPriorityCount,
                'color' => '#64748B',
            ];
        }

        $priorityChart = $this->makeDonutChart($priorityItems, $counts['total']);

        $categoryCounts = (clone $complaints)
            ->join('complaint_categories', 'complaints.category_id', '=', 'complaint_categories.id')
            ->select('complaint_categories.id', 'complaint_categories.name')
            ->selectRaw('COUNT(complaints.id) as aggregate')
            ->groupBy('complaint_categories.id', 'complaint_categories.name')
            ->orderByDesc('aggregate')
            ->orderBy('complaint_categories.name')
            ->get();

        $dateGranularity = $startDate->copy()->startOfDay()->diffInDays($endDate->copy()->startOfDay()) <= 31
            ? 'day'
            : 'month';
        $dateExpression = match ([DB::connection()->getDriverName(), $dateGranularity]) {
            ['sqlite', 'day'] => 'DATE(complaints.created_at)',
            ['sqlite', 'month'] => "strftime('%Y-%m', complaints.created_at)",
            default => $dateGranularity === 'day' ? 'DATE(complaints.created_at)' : "DATE_FORMAT(complaints.created_at, '%Y-%m')",
        };
        $groupedTrendCounts = (clone $complaints)
            ->selectRaw($dateExpression.' as period_key, COUNT(*) as aggregate')
            ->groupBy('period_key')
            ->orderBy('period_key')
            ->pluck('aggregate', 'period_key');
        $trendCounts = $this->buildTrendCounts($groupedTrendCounts, $startDate, $endDate, $dateGranularity);

        $officerStats = $this->officerStatistics($startDate, $endDate);
        $mappedComplaints = (clone $complaints)
            ->with('category')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->latest()
            ->limit(100)
            ->get();

        return view('admin.reports.index', [
            'counts' => $counts,
            'statusChart' => $statusChart,
            'priorityCounts' => $priorityCounts,
            'priorityChart' => $priorityChart,
            'categoryCounts' => $categoryCounts,
            'categoryMaximum' => max(1, (int) $categoryCounts->max('aggregate')),
            'trendCounts' => $trendCounts,
            'trendGranularity' => $dateGranularity,
            'officerStats' => $officerStats,
            'periodOptions' => self::PERIOD_OPTIONS,
            'selectedPeriod' => $selectedPeriod,
            'dateFrom' => $validated['date_from'] ?? '',
            'dateTo' => $validated['date_to'] ?? '',
            'periodLabel' => $periodLabel,
            'mappedComplaints' => $mappedComplaints,
        ]);
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array{Carbon, Carbon}
     */
    private function resolveDateRange(string $period, array $validated, Carbon $now): array
    {
        return match ($period) {
            'today' => [$now->copy()->startOfDay(), $now->copy()],
            'last_7_days' => [$now->copy()->subDays(6)->startOfDay(), $now->copy()],
            'this_month' => [$now->copy()->startOfMonth(), $now->copy()],
            'this_year' => [$now->copy()->startOfYear(), $now->copy()],
            'custom' => [
                Carbon::parse($validated['date_from'])->startOfDay(),
                Carbon::parse($validated['date_to'])->endOfDay(),
            ],
            default => [$now->copy()->subMonths(5)->startOfMonth(), $now->copy()],
        };
    }

    /**
     * @param  Collection<string, int|string>  $groupedCounts
     * @return \Illuminate\Support\Collection<int, object{label: string, period: string, aggregate: int}>
     */
    private function buildTrendCounts(Collection $groupedCounts, Carbon $startDate, Carbon $endDate, string $granularity): Collection
    {
        $cursor = $granularity === 'day' ? $startDate->copy()->startOfDay() : $startDate->copy()->startOfMonth();
        $lastPeriod = $granularity === 'day' ? $endDate->copy()->startOfDay() : $endDate->copy()->startOfMonth();
        $trendCounts = collect();

        while ($cursor->lessThanOrEqualTo($lastPeriod)) {
            $period = $granularity === 'day' ? $cursor->format('Y-m-d') : $cursor->format('Y-m');
            $trendCounts->push((object) [
                'period' => $period,
                'label' => $cursor->locale('id')->translatedFormat($granularity === 'day' ? 'd M' : 'M Y'),
                'aggregate' => (int) $groupedCounts->get($period, 0),
            ]);
            if ($granularity === 'day') {
                $cursor->addDay();
            } else {
                $cursor->addMonth();
            }
        }

        return $trendCounts;
    }

    /**
     * @param  array<int, array{label: string, count: int, color: string}>  $items
     * @return array{items: array<int, array{label: string, count: int, color: string, percentage: float}>, gradient: string}
     */
    private function makeDonutChart(array $items, int $total): array
    {
        $denominator = max(1, $total);
        $offset = 0.0;
        $segments = [];

        foreach ($items as &$item) {
            $item['percentage'] = round($item['count'] / $denominator * 100, 1);
            $end = $offset + ($item['count'] / $denominator * 100);

            if ($item['count'] > 0) {
                $segments[] = $item['color'].' '.$offset.'% '.$end.'%';
            }

            $offset = $end;
        }

        return [
            'items' => $items,
            'gradient' => implode(', ', $segments),
        ];
    }

    private function officerStatistics(Carbon $startDate, Carbon $endDate): Collection
    {
        return ComplaintAssignment::query()
            ->join('users', 'users.id', '=', 'complaint_assignments.officer_id')
            ->join('complaints', 'complaints.id', '=', 'complaint_assignments.complaint_id')
            ->where('users.role', 'petugas')
            ->where(function ($query) use ($startDate, $endDate): void {
                $query->whereBetween('complaint_assignments.assigned_at', [$startDate, $endDate])
                    ->orWhere(function ($query) use ($startDate, $endDate): void {
                        $query->whereNull('complaint_assignments.assigned_at')
                            ->whereBetween('complaint_assignments.created_at', [$startDate, $endDate]);
                    });
            })
            ->select('users.id', 'users.name')
            ->selectRaw('COUNT(complaint_assignments.id) as total_assignments')
            ->selectRaw("SUM(CASE WHEN complaint_assignments.status IN ('diterima', 'sedang_dikerjakan') THEN 1 ELSE 0 END) as in_progress")
            ->selectRaw("SUM(CASE WHEN complaint_assignments.status = 'selesai' THEN 1 ELSE 0 END) as completed")
            ->selectRaw("SUM(CASE WHEN complaint_assignments.status = 'dikembalikan' AND complaints.status = 'perlu_revisi' AND complaint_assignments.id = (SELECT MAX(latest_assignment.id) FROM complaint_assignments AS latest_assignment WHERE latest_assignment.complaint_id = complaint_assignments.complaint_id) THEN 1 ELSE 0 END) as needs_revision")
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('total_assignments')
            ->orderBy('users.name')
            ->get();
    }
}
