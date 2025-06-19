<div class="flex gap-1">
    <div class="w-10 h-10 shrink-0 border-gray-200 shadow rounded-full"> 
        <img class="w-10 h-10 p-1 bg-white rounded-full object-cover" src="{{$user->avatar??asset('assets/user.png')}}" alt="">
    </div>
    <div class="flex {{strlen($user->name)<100?'items-center':'items-start'}}">

        @if(isset($content))
        {{$content}}
        @else
        <p  class="text-gray-600 text-sm sm:text-base text-start leading-none" x-text="Str.capitalize('{{$user->name}}')"></p>
        @endif
    </div>
</div>