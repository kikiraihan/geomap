<x-filament-panels::page>
    <div class="space-y-4">
        <div class="flex justify-between items-center">
            <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">
                Laravel Log ({{ count($this->logLines) }} baris terakhir)
            </h3>
        </div>

        @if (!empty($this->logLines))
            <div class="bg-gray-900 rounded-xl p-4 text-sm font-mono text-gray-200 whitespace-pre-wrap overflow-y-auto max-h-[70vh]">
@foreach ($this->logLines as $line)
{{ $line }}
@endforeach
            </div>
        @else
            <div class="bg-yellow-50 dark:bg-yellow-900/20 text-yellow-800 dark:text-yellow-200 p-4 rounded-xl">
                Log file tidak ditemukan atau kosong.
            </div>
        @endif
    </div>
</x-filament-panels::page>
