<?php
use App\Models\TimeLog;
use App\Models\Leave;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;

new class extends Component {
    public $start_date;
    public $end_date;

    protected function rules(): array
    {
        return [
            'start_date' => 'required|date_format:Y-m-d|after_or_equal:' . date('Y-m-d'),
            'end_date' => 'required|date_format:Y-m-d|after_or_equal:start_date',
        ];
    }
    public function submit()
    {
        $validated = $this->validate();
        $user_id = Auth::id();

        $timelog = TimeLog::where('user_id', $user_id)
            ->whereBetween('work_date', [$this->start_date, $this->end_date])
            ->exists();
        if ($timelog) {
            return session()->flash('error', 'You can\'t take leave on these days.');
        }
        Leave::create(array_merge($validated, ['user_id' => $user_id]));
        $this->reset();
        session()->flash('message', 'Your leave has been successfully created');
    }
};
?>

<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
        {{ __('Add Leave') }}
    </h2>
</x-slot>

<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
            <form wire:submit.prevent="submit">
                @if (session()->has('message'))
                    <div class="mb-4 text-green-600 text-center">
                        <h4>{{ session('message') }}</h4>
                    </div>
                @endif

                @if (session()->has('error'))
                    <div class="mb-4 text-red-600 text-center">
                        <h4>{{ session('error') }}</h4>
                    </div>
                @endif

                <!-- Row: Work Date, Hours, Minutes -->
                <div class="flex space-x-4 mb-6">
                    <!-- Start Date -->
                    <div class="flex-1">
                        <label for="start_date" class="block text-gray-700 font-medium mb-1">Start Date</label>
                        <input type="date" id="start_date" wire:model="start_date" min="{{ date('Y-m-d') }}"
                            class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50" />
                        @error('start_date')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- End Date -->
                    <div class="flex-1">
                        <label for="end_date" class="block text-gray-700 font-medium mb-1">End Date</label>
                        <input type="date" id="end_date" wire:model="end_date" min="{{ date('Y-m-d') }}"
                            class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50" />
                        @error('end_date')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <button type="submit"
                    class="w-full bg-blue-500 text-black font-semibold py-2 px-4 rounded hover:bg-blue-600 transition">Submit
                    Leave Request</button>
            </form>



        </div>
    </div>
</div>
