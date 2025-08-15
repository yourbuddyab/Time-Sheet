<?php
use App\Models\Leave;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;

new class extends Component {
    public $filter_date;
    public $leaves = [];

    public function updatedFilterDate()
    {
        $this->filterLogs();
    }

    public function mount()
    {
        $this->filterLogs();
    }

    public function filterLogs()
    {
        $this->leaves = Leave::where('user_id', Auth::id())->get();
    }
};
?>

<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
        {{ __('List of Time Sheet') }}
    </h2>
</x-slot>

<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
            <div class="mb-4 flex flex-row space-x-4">
                <div>
                    <label class="block text-white font-medium mb-1">Filter Date</label>
                    <input type="date" wire:model.lazy="filter_date"
                        class="px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50" />
                </div>
                <button type="button" wire:click="filterLogs"
                    class="mt-5 bg-blue-500 text-black px-4 py-2 rounded hover:bg-blue-600 transition">Filter</button>
                <button type="button" wire:click="$set('filter_date', null); filterLogs();"
                    class="mt-5 bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">Clear</button>
            </div>

            <table class="min-w-full bg-white rounded shadow-lg">
                <thead>
                    <tr>
                        <th class="px-3 py-2 border">Start Date</th>
                        <th class="px-3 py-2 border">End Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($leaves as $leave)
                        <tr>
                            <td class="px-3 py-2 border">{{ $leave->start_date }}</td>
                            <td class="px-3 py-2 border">{{ $leave->end_date }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
