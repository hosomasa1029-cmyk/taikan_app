<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class HealthRecordList extends Component
{
    use WithPagination;

    protected $listeners = ['health-record-saved' => '$refresh'];

    public function deleteRecord($id)
    {
        $record = Auth::user()->healthRecords()->findOrFail($id);
        $record->delete();
    }

    public function render()
    {
        $records = Auth::user()
            ->healthRecords()
            ->orderBy('record_date', 'desc')
            ->paginate(10);

        return view('livewire.health-record-list', [
            'records' => $records,
        ]);
    }
}
