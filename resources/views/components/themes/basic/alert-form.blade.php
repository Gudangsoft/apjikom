<div class="my-2 bg-red-50 p-2 py-3 rounded">
    <div class="flex text-sm items-center gap-x-1 text-red-900 mb-2">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4 text-red-600">
            <path fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14Zm2.78-4.22a.75.75 0 0 1-1.06 0L8 9.06l-1.72 1.72a.75.75 0 1 1-1.06-1.06L6.94 8 5.22 6.28a.75.75 0 0 1 1.06-1.06L8 6.94l1.72-1.72a.75.75 0 1 1 1.06 1.06L9.06 8l1.72 1.72a.75.75 0 0 1 0 1.06Z" clip-rule="evenodd" />
        </svg>
        
        <p class="text-sm font-semibold" x-text="__('validation_error')"></p>
        
    </div>
    <ul class="px-4">
        <template x-for="(v,k) in {{$form??'forms.errorForm'}}" :key="k">
            <li class="text-xs text-red-800 my-2 list-disc" >
                <p class="text-red-600" x-text="k"></p>
                <p x-text="v[0]"></p>
            </li>
        </template>
    </ul>
</div>