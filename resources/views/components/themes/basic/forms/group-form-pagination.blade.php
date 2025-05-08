<div class="flex items-center gap-2 justify-center">
    <template x-for="(page,index) in Array.from({length:{{$groups}}.last_page})">
        <div>
            <p x-cloak x-show="!{{$groups}}.page<={{$groups}}.last_page"  :class="{{$groups}}.current==index+1 || 'bg-gray-300'" class="border-2 bg-gray-100 border-gray-400 text-gray-600 font-bold rounded-full p-2 px-4" x-text="index+1"></p>
        </div>
    </template>
</div>
