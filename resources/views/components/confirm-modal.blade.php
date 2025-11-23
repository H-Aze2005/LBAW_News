@props([
    'id' => 'confirmModal',
    'title' => '',
    'message' => '',
    'confirmText' => 'Confirm',
    'cancelText' => 'Cancel',
    'confirmClass' => 'bg-yellow-400 hover:bg-orange-500',
    'icon' => null
])

<!-- Confirmation Modal -->
<div id="{{ $id }}" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full mx-4 transform transition-all">
        <div class="p-6">
            <div class="flex items-center gap-4 mb-4">
                <div id="{{ $id }}Icon" class="flex-shrink-0 w-12 h-12 rounded-full flex items-center justify-center">
                    @if($icon)
                        {!! $icon !!}
                    @endif
                </div>
                <h3 id="{{ $id }}Title" class="text-xl font-semibold text-gray-900">{{ $title }}</h3>
            </div>
            <p id="{{ $id }}Message" class="text-gray-600 mb-6">{{ $message }}</p>
            <div class="flex gap-3 justify-end">
                <button id="{{ $id }}Cancel" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                    {{ $cancelText }}
                </button>
                <button id="{{ $id }}Confirm" class="px-4 py-2 text-sm font-medium text-white rounded-lg transition-colors {{ $confirmClass }}">
                    {{ $confirmText }}
                </button>
            </div>
        </div>
    </div>
</div>
