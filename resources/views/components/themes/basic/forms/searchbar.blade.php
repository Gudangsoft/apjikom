<div x-data="{search:''}" class="flex gap-3">
    <input type="text" x-model="search" class="input">
    <button x-show="search" @click="search='',$dispatch('search','')" class="button-optional" x-text="__('form.clear')"></button>
    <button :disabled="search==''" @click.prevent="$dispatch('search',search)" class="button-primary gap-x-2">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4 text-gray-600">
            <path fill-rule="evenodd" d="M9.965 11.026a5 5 0 1 1 1.06-1.06l2.755 2.754a.75.75 0 1 1-1.06 1.06l-2.755-2.754ZM10.5 7a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" clip-rule="evenodd" />
        </svg>
        <p  x-text="__('form.search')"></p>
    </button>
</div>