<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\HealthRecord;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class HealthRecordForm extends Component
{
    public $record_date;
    public $weight;
    public $steps;
    public $calories;
    public $memo;
    public $recordId;

    protected $rules = [
        'record_date' => 'required|date',
        'weight' => 'required|numeric|min:20|max:300',
        'steps' => 'required|integer|min:0|max:100000',
        'calories' => 'required|integer|min:0|max:10000',
        'memo' => 'nullable|string|max:1000',
    ];

    public function mount($recordId = null)
    {
        if ($recordId) {
            $record = Auth::user()->healthRecords()->findOrFail($recordId);
            $this->recordId = $record->id;
            $this->record_date = $record->record_date->format('Y-m-d');
            $this->weight = $record->weight;
            $this->steps = $record->steps;
            $this->calories = $record->calories;
            $this->memo = $record->memo;
        } else {
            $this->record_date = Carbon::today()->format('Y-m-d');
        }
    }

    public function save()
    {
        $this->validate();

        if ($this->recordId) {
            $record = Auth::user()->healthRecords()->findOrFail($this->recordId);
            $record->update([
                'record_date' => $this->record_date,
                'weight' => $this->weight,
                'steps' => $this->steps,
                'calories' => $this->calories,
                'memo' => $this->memo,
            ]);
        } else {
            Auth::user()->healthRecords()->create([
                'record_date' => $this->record_date,
                'weight' => $this->weight,
                'steps' => $this->steps,
                'calories' => $this->calories,
                'memo' => $this->memo,
            ]);
        }

        $this->dispatch('health-record-saved');
        $this->reset(['weight', 'steps', 'calories', 'memo']);
        $this->record_date = Carbon::today()->format('Y-m-d');
    }

    public function render()
    {
        return view('livewire.health-record-form');
    }
}
