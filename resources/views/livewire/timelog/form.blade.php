<div class="flex space-x-4 mb-6">
    <!-- Work Date -->
    <div class="flex-1">
        <label class="block text-white font-medium mb-1">Work Date</label>
        <input type="date" wire:model="work_date" min="{{ date('Y-m-d') }}"
            class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50" />
        @error('work_date')
            <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
    </div>

    <!-- Hours -->
    <div class="w-24">
        <label class="block text-white font-medium mb-1">Hours</label>
        <input type="number" wire:model="hours" min="0"
            class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50" />
        @error('hours')
            <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
    </div>

    <!-- Minutes -->
    <div class="w-24">
        <label class="block text-white font-medium mb-1">Minutes</label>
        <input type="number" wire:model="minutes" min="0" max="59"
            class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50" />
        @error('minutes')
            <span class="text-red-500 text-sm">{{ $message }}</span>
        @enderror
    </div>
</div>

<!-- Task Description (new row) -->
<div class="mb-6">
    <label class="block text-white font-medium mb-1">Task Description</label>
    <textarea wire:model="task_desc" rows="3"
        class="w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500 bg-gray-50"></textarea>
    @error('task_desc')
        <span class="text-red-500 text-sm">{{ $message }}</span>
    @enderror
</div>
