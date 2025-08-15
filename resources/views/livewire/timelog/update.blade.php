<?php
use App\Models\TimeLog;
use App\Models\Leave;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;

new class extends Component {
    public TimeLog $timelog;
    public $work_date;
    public $task_desc;
    public $hours;
    public $minutes;

    protected function rules(): array
    {
        return [
            'work_date' => 'required|date|after_or_equal:' . date('Y-m-d'),
            'task_desc' => 'required|string',
            'hours' => 'required|integer|min:0|max:9',
            'minutes' => 'required|integer|min:0|max:59',
        ];
    }
    public function mount(TimeLog $timelog)
    {
        $this->timelog = $timelog;
        $this->work_date = $timelog->work_date;
        $this->task_desc = $timelog->task_desc;
        $this->hours = $timelog->hours;
        $this->minutes = $timelog->minutes;
    }

    public function submit()
    {
        $validated = $this->validate();
        $user_id = Auth::id();
        $leave = Leave::where('user_id', $user_id)->where('start_date', '<=', $this->work_date)->where('end_date', '>=', $this->work_date)->exists();
        if ($leave) {
            return session()->flash('error', 'You are on leave. you can\'t add any task on leave day');
        }
        $finalHours = $this->sumHours($user_id);
        if ($finalHours > 9 || ($finalHours == 9 && $remainingMinutes > 0)) {
            return session()->flash('error', 'You\'ve to reach working time limit!');
        }
        $this->timelog->update($validated);

        $this->reset();
        session()->flash('message', 'Successfully updated your working hours!');
    }

    private function sumHours($user_id)
    {
        $sums = TimeLog::where('user_id', $user_id)->where('work_date', $this->work_date)->selectRaw('SUM(hours) as total_hours, SUM(minutes) as total_minutes')->first();

        // Get sums or zero if no records
        $totalHours = $sums->total_hours ?? 0;
        $totalMinutes = $sums->total_minutes ?? 0;

        // Convert totalMinutes to hours + minutes
        $extraHours = intdiv($totalMinutes, 60);
        $remainingMinutes = $totalMinutes % 60;

        // Total hours including converted minutes
        return $totalHours + $extraHours;
    }
};
?>

<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
        {{ __('Update Time Sheet') }}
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
                @include('livewire.timelog.form')

                <button type="submit"
                    class="w-full bg-blue-500 text-black font-semibold py-2 px-4 rounded hover:bg-blue-600 transition">Update</button>
            </form>

        </div>
    </div>
</div>
