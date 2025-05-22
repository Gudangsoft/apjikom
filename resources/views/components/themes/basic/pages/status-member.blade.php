<div class="w-fit">
    <p class="text-xs px-1.5 whitespace-nowrap rounded-full border border-green-300 text-green-900 bg-green-200" :class="{{$status}}||'border-yellow-300 text-yellow-900 bg-yellow-200'" x-text="{{$status}} ?__('member') : __('pending')"></p>
</div>