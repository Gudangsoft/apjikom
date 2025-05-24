<div class="w-fit">
    <p class="text-xs px-1.5 whitespace-nowrap rounded-full border"
    :class="{{$status}}=='active' ? 'border-green-300 text-green-900 bg-green-200' : 
    {{$status}}=='pending' ? 'border-yellow-300 text-yellow-900 bg-yellow-200': 
    {{$status}}=='expired' ? 'border-red-300 text-red-900 bg-red-200' : 
    'border-indigo-300 text-indigo-900 bg-indigo-200'"
     x-text="__('member.'+{{$status}})"></p>
</div>