<div>
    @if($show)
    <div class="fixed top-4 left-4 right-4 sm:left-auto sm:right-4 z-50 max-w-sm mx-auto sm:mx-0 animate-slide-in-right" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => { show = false; $wire.hideToast(); }, 4000)">
        <style>
        @keyframes slide-in-right {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes progress {
            from {
                width: 100%;
            }
            to {
                width: 0%;
            }
        }
        
        .animate-slide-in-right {
            animation: slide-in-right 0.4s ease-out;
        }
        
        .animate-progress {
            animation: progress 4s linear;
        }
        </style>
        <div class="bg-white rounded-lg shadow-2xl border border-gray-100 overflow-hidden transform transition-all duration-500 hover:scale-105">
            <div class="p-4">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center animate-bounce" style="background-color: #156373;">
                            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-3 flex-1">
                        <p class="text-sm font-semibold text-gray-900">Message Sent!</p>
                        <p class="mt-1 text-sm text-gray-600">{{ $message }}</p>
                    </div>
                    <div class="ml-3 flex-shrink-0">
                        <button wire:click="hideToast" class="rounded-lg p-1 text-gray-400 hover:text-gray-600 hover:bg-gray-100 focus:outline-none transition-colors duration-200">
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            <div class="h-1 bg-gray-100">
                <div class="h-full animate-progress" style="background-color: #156373;"></div>
            </div>
        </div>
    </div>
    @endif
</div>