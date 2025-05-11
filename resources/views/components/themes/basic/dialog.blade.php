<div x-cloak x-data x-show="$store.dialog.show" class="relative z-10" aria-labelledby="modal-title" x-ref="dialog" aria-modal="true">
    
    <div x-show="$store.dialog.show" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" x-description="Background backdrop, show/hide based on modal state." class="fixed inset-0 bg-gray-500/75 transition-opacity" aria-hidden="true"></div>
    
    <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
        <div class="flex min-h-full items-center p-2 justify-center text-center sm:items-center sm:p-0">
            
            <div x-show="$store.dialog.show" id="dialog-content" class="my-32 w-full transform overflow-hidden text-left flex justify-center transition-all"  x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-description="Modal panel, show/hide based on modal state." >
            </div>
            
        </div>
    </div>
    
</div> 
