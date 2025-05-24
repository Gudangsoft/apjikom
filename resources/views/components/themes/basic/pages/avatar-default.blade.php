<div x-data class="flex gap-1">
    <div class="w-10 h-10 shrink-0 border border-gray-200 shadow rounded-full"> 
        <img class="w-10 h-10 p-1 bg-white rounded-full object-cover" :src="{{$image}}||{{$default}}" alt="">
    </div>
    <div class="flex" :class="{{$title}}.length<100?'items-center':'items-start'">

        @if(isset($content))
            {{$content}}
        @else
        <p  class="text-gray-600 text-sm sm:text-base text-start leading-none" x-text="Str.capitalize({{$title}})"></p>
        @endif
        
    </div>
</div>