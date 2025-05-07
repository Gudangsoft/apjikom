<!-- Progress Circle -->
<div x-data class="absolute inset-0 items-center justify-center flex z-11 bg-gray-400/40 rounded-lg">
    <div class="relative h-14 w-14"> 
        <!-- Background Circle -->
        <svg class="w-full h-full" viewBox="0 0 36 36">
            <path
            class="text-gray-400/60"
            stroke="currentColor"
            stroke-width="4"
            fill="none"
            d="M18 2a16 16 0 1 1 0 32 16 16 0 1 1 0-32"
            />
            <path
            id="progressPath"
            class="text-white"
            stroke="currentColor"
            stroke-width="4"
            fill="none"
            :stroke-dashoffset="100-{{$upload}}.progress.percent"
            stroke-linecap="round"
            stroke-dasharray="100"
            d="M18 2a16 16 0 1 1 0 32 16 16 0 1 1 0-32"
            />
        </svg>
        
        <!-- Center Text -->
        <div class="absolute inset-0 flex items-center justify-center">
            <button class="hover:cursor-pointer" @click.prevent.stop="{{$upload}}.progress.abortSignal.abort()">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="size-6 text-white font-bold">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                  </svg>                  
            </button>
        </div>
    </div>
</div>