@props([
    'id' => 'toast',
    'message' => '',
    'type' => 'success',
    'position' => 'top-4 right-4'
])

<!-- Toast Notification -->
<div id="{{ $id }}" class="hidden fixed {{ $position }} z-50 transform transition-all">
    <div class="bg-white rounded-lg shadow-lg p-4 max-w-md">
        <div class="flex items-center gap-3">
            <div id="{{ $id }}Icon" class="flex-shrink-0"></div>
            <div>
                <p id="{{ $id }}Message" class="text-sm font-medium text-gray-900">{{ $message }}</p>
            </div>
        </div>
    </div>
</div>
