<div class="w-fit">
    <p class="text-xs px-1.5 whitespace-nowrap rounded-full border"
    :class="{{$status}}=='verified' ? 'border-green-300 text-green-900 bg-green-200' : 
    {{$status}}=='waiting_payment' ? 'border-yellow-300 text-yellow-900 bg-yellow-200': 
    {{$status}}=='payment_verification' ? 'border-blue-300 text-blue-900 bg-blue-200' : 
    'border-indigo-300 text-indigo-900 bg-indigo-200'"
     x-text="__('peserta_status.'+{{$status}})"></p>
</div>