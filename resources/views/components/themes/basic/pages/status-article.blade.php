<div class="w-fit">
    <p class="text-xs px-1.5 whitespace-nowrap rounded-full border"
    :class="{{$status}}=='PUBLISHED' ? 'border-green-300 text-green-900 bg-green-200' : 
    {{$status}}=='DRAFT' ? 'border-gray-300 text-gray-900 bg-gray-200': 
    {{$status}}=='PENDING' ? 'border-yellow-300 text-yellow-900 bg-yellow-200' : 
    'border-indigo-300 text-indigo-900 bg-indigo-200'"
     x-text="__('article_status.'+{{$status}})"></p>
</div>