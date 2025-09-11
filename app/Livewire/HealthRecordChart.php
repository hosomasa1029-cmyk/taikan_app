<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class HealthRecordChart extends Component
{
    public $period = 'week';
    public $chartData = [];

    protected $listeners = ['health-record-saved' => 'loadChartData'];

    public function mount()
    {
        $this->loadChartData();
    }

    public function loadChartData()
    {
        $endDate = Carbon::today();
        $startDate = match ($this->period) {
            'week' => $endDate->copy()->subDays(6),
            'month' => $endDate->copy()->subDays(29),
            default => $endDate->copy()->subDays(6),
        };

        $records = Auth::user()
            ->healthRecords()
            ->whereBetween('record_date', [$startDate, $endDate])
            ->orderBy('record_date')
            ->get();

        $dates = [];
        $weights = [];
        $steps = [];
        $calories = [];

        $currentDate = $startDate->copy();
        while ($currentDate <= $endDate) {
            $dateStr = $currentDate->format('Y-m-d');
            $record = $records->firstWhere('record_date', $dateStr);

            $dates[] = $currentDate->format('m/d');
            $weights[] = $record ? $record->weight : null;
            $steps[] = $record ? $record->steps : null;
            $calories[] = $record ? $record->calories : null;

            $currentDate->addDay();
        }

        $this->chartData = [
            'labels' => $dates,
            'datasets' => [
                [
                    'label' => '体重 (kg)',
                    'data' => $weights,
                    'borderColor' => '#3b82f6',
                    'backgroundColor' => '#3b82f6',
                    'yAxisID' => 'y-weight',
                ],
                [
                    'label' => '歩数',
                    'data' => $steps,
                    'borderColor' => '#f97316',
                    'backgroundColor' => '#f97316',
                    'yAxisID' => 'y-steps',
                ],
                [
                    'label' => 'カロリー (kcal)',
                    'data' => $calories,
                    'borderColor' => '#ef4444',
                    'backgroundColor' => '#ef4444',
                    'yAxisID' => 'y-calories',
                ],
            ],
        ];
    }

    public function setPeriod($period)
    {
        $this->period = $period;
        $this->loadChartData();
    }

    public function render()
    {
        return view('livewire.health-record-chart');
    }
}
