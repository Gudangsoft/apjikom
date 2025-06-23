@once
@push('styles')
<link rel="stylesheet" href="{{asset('assets/css/flatpickr.min.css')}}">
@endpush

@push('scripts')
<script src="{{asset('assets/js/flatpickr.min.js')}}"></script>
<script src="{{asset('assets/js/dayjs/dayjs.min.js')}}"></script>
<script src="{{asset('assets/js/dayjs/duration.min.js')}}"></script>
<script src="{{asset('assets/js/dayjs/utc.min.js')}}"></script>
<script src="{{asset('assets/js/dayjs/timezone.min.js')}}"></script>
<script src="{{asset('assets/js/dayjs/relativeTime.min.js')}}"></script>
<script src="{{asset('assets/js/dayjs/customParseFormat.min.js')}}"></script>
<script src="{{asset('assets/js/dayjs/id.min.js')}}"></script>
<script>
    dayjs.extend(window.dayjs_plugin_utc)
    dayjs.extend(window.dayjs_plugin_timezone)
    dayjs.extend(window.dayjs_plugin_customParseFormat)
    dayjs.locale(document.documentElement.lang);
    dayjs.tz.setDefault('Asia/Jakarta')
    const df = ()=>dayjs().tz()
    window.df = df
    flatpickr("#tgl_buka",{dateFormat:"d-m-Y",minDate:'today',defaultDate:'today'})
    flatpickr("#tgl_selesai",{dateFormat:"d-m-Y",minDate:'today',defaultDate:'today'})
</script>
@endpush
@endonce
<div x-data="semproController({{$semproData}})" class="grid grid-cols-1 p-2 md:grid-cols-2 gap-4">
    <template x-for="data in semproData">
        <div class="bg-white rounded-lg! p-1 col-span-1 md:col-span-1 card flex flex-col ">
            <!--brosur-->
            <div :class="data.brosur_preview?'bg-cover bg-center':'items-center'" :style="`background-image:url(${data.brosur_preview?data.brosur_preview:''})`" class="h-56 relative rounded-xl lg:h-80 flex justify-center">
                <img x-cloak x-show="!data.brosur_preview" :src="app.defaultCamera" class="w-16" alt="">
                
                <div class="bottom-0 w-full shadow absolute">
                    
                    <div
                    :class="[
                    data?.schedule === 'upcoming' ? 'text-indigo-950 bg-indigo-100' :
                    data?.schedule === 'ongoing' ? 'text-green-900 bg-green-100' :
                    'text-red-900 bg-red-100'
                    ]"
                    class="flex items-center justify-end gap-1 p-3">
                    <svg
                    :class="[
                    data?.schedule === 'upcoming' ? 'text-indigo-400/60' :
                    data?.schedule === 'ongoing' ? 'text-green-400/60' :
                    'text-red-400/60'
                    ]" 
                    class="w-3 h-3 fill-current"
                    viewBox="0 0 8 8"
                    xmlns="http://www.w3.org/2000/svg"
                    >
                    <circle cx="4" cy="4" r="4" />
                </svg>
                <p class="text-sm "  x-text="__(data?.schedule)" ></p>
            </div>
        </div>
        
            </div>
            <!--label-->
            <div class="relative p-2">
                <p class="bg-white rounded-r-full text-gray-600 shadow  font-semibold absolute left-0 -top-6 p-2 px-6" x-text="data.jenis_label"></p>
            </div>
            <!--Detail-->
            <div class="p-2 flex flex-col gap-2">
                
                <!--Judul-->
                <div>
                    <a :class="data?.kunci_sempro&&'text-red-700!'" class="font-semibold flex gap-1 text-gray-600 hover:underline" :href="data.url" >
                        <div>
                            <div x-cloak x-show="data?.kunci_sempro" class="text-white bg-red-600 p-1">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4">
                                    <path fill-rule="evenodd" d="M8 1a3.5 3.5 0 0 0-3.5 3.5V7A1.5 1.5 0 0 0 3 8.5v5A1.5 1.5 0 0 0 4.5 15h7a1.5 1.5 0 0 0 1.5-1.5v-5A1.5 1.5 0 0 0 11.5 7V4.5A3.5 3.5 0 0 0 8 1Zm2 6V4.5a2 2 0 1 0-4 0V7h4Z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </div>
                        <p x-text="Str.capitalize(Str.limit(data.judul,100))"></p>
                    </a>
                    
                    <div class="flex gap-1 items-center justify-end border-b  border-gray-200 py-1">
                        
                        <div >
                            <p :class="data.status_label=='active'?' text-indigo-500 bg-indigo-100 p-1 px-3':' text-red-500 bg-red-100 p-1 px-3'" class="text-sm" x-text="__(data?.status_label)"></p>
                        </div>
                        
                        <div x-cloak x-show="data?.kouta" class="flex gap-1 items-center p-1 text-gray-600">
                            <p class="text-sm font-semibold" x-text="data?.kouta"></p>
                            <p class="text-sm" x-text="__('participant')"></p>
                        </div>
                        
                    </div>
                    
                </div>
                
                
                <div class="flex flex-col gap-1 text-gray-500">
                    
                    <!--vendor-->
                    <div class="flex gap-1" :class="data?.asosiasi_label.length<100?'items-center':'items-start'">
                        <x-themes.basic.avatar :image="'data.asosiasi_logo?data.asosiasi_logo:app.organisationImage'"/>
                        <p x-text="Str.capitalize(data?.asosiasi_label)"></p>
                    </div>
                    
                    <!--Resume-->
                    <div class="flex flex-col  gap-1 mx-10">
                        
                        <div class="flex gap-1 items-center">
                            <span class="text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                                </svg>
                            </span>
                            <div class="text-sm font-semibold flex items-center gap-2 py-1.5">
                                <p x-text="dayjs(data.tgl_buka,'DD-MM-YYYY').format('DD MMMM YYYY')"></p>
                                <span>-</span>
                                <p x-text="dayjs(data.tgl_selesai,'DD-MM-YYYY').format('DD MMMM YYYY')"></p>
                            </div>
                        </div>
                        
                        <div class="flex gap-1 items-start">
                            <span class="text-gray-400 ">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                                </svg>
                            </span>
                            <div class="text-sm">
                                
                                <p class="font-semibold" x-text="__('pricing')"></p>
                                <div class="flex flex-col gap-1">
                                    <div class="grid grid-cols-2 gap-1">
                                        <p x-text="__('form.field.member')"></p>
                                        <p class="p-1 font-bold text-indigo-950" x-text="Str.currency(data?.member,true)"></p>
                                    </div>
                                    <div class="grid grid-cols-2 gap-1">
                                        <p x-text="__('form.field.non_member')"></p>
                                        <p class="p-1 font-bold text-indigo-950" x-text="Str.currency(data?.non_member,true)"></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
            <!--Card-navigation-->
            <div class="flex-grow flex place-items-end ">
                <div class="card-navigation w-full gap-1 flex justify-end">
                    <div>
                        
                        <a class="button-primary" :href="data.url">
                            <span  x-text="__('pages.more_info')"></span>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                            </svg>
                            
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </template>

</div>
<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('semproController',(semproData)=>({
            semproData
        }))
    })
</script>