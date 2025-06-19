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
@endpush
@endonce
<x-themes.basic.root-page :menu="$menu" :asosiasi="$asosiasi">
    <div x-data="semproController(@js($data))" class=" bg-white z-10 pt-14">
        
        <div class="pt-4"></div>
        
        <div class="relative p-2 sm:p-4 w-full lg:px-8 lg:pr-0">
            <div class="mx-auto max-w-6xl">

                <h2 class="text-xl sm:text-4xl font-extrabold text-gray-800 my-2" x-text="__('sempro')"></h2>
                <!--Detail-->
                <div x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
                    
                    <!--Header-->
                    <div class="detail-header">
                        <!--Title-->
                        <div class="flex flex-col">
                            <!--Group-1-->
                            <div class="flex flex-col">
                                <h2 class="text-lg leading-tight sm:leading-normal sm:text-3xl font-bold text-gray-800" x-text="Str.capitalize(semproEdit?.judul)"></h2>
                                <div class="flex gap-2 my-2">
                                    <p x-text="semproEdit.kode" class="px-2 py-1 bg-gray-900 text-sm font-semibold text-white w-fit"></p>
                                    <p x-text="semproEdit.jenis_label"></p>
                                </div>
                                <div class="flex gap-1 text-gray-600 my-2" :class="semproEdit?.asosiasi_label?.length<100?'items-center':'items-start'">
                                    <x-themes.basic.avatar :image="'semproEdit.asosiasi_logo?semproEdit.asosiasi_logo:app.organisationImage'"/>
                                    <p x-text="Str.capitalize(semproEdit?.asosiasi_label)"></p>
                                </div>
                                <div class="flex mx-2 gap-1 text-gray-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                                    </svg>                              
                                    <span class="flex gap-2 px-2 bg-blue-600 text-white font-semibold">
                                        <p x-text="Str.dateIndo(semproEdit.tgl_buka)"></p>
                                        <p>-</p>
                                        <p x-text="Str.dateIndo(semproEdit.tgl_selesai)"></p>
                                    </span>
                                </div>
                            </div>
                            
                            <!--Group-2-->
                            <div class="my-4 flex flex-col gap-1 lg:max-w-2xl"> 
                                <!--C-1-->
                                <div class="">
                                    <p class="font-semibold text-gray-600" x-text="__('detail')"></p>
                                    <div class="grid mx-2 my-1">
                                        <div class="grid grid-cols-1 md:grid-cols-6 text-gray-500/80">
                                            <p class="font-semibold col-span-1" x-text="__('form.field.kontak')"></p>
                                            <div class="col-span-5" x-cloak x-show="semproEdit?.kontak">
                                                <x-themes.basic.pages.wa :kontak="'semproEdit?.kontak'" />
                                            </div>
                                            <p x-clak x-show="!semproEdit?.kontak">-</p>
                                        </div>
                                        <template x-for="c_one in ['lokasi','narahubung','rekening']">
                                            <div class="grid grid-cols-1 md:grid-cols-6 text-gray-500/80">
                                                <p class="font-semibold col-span-1" x-text="__('form.field.'+c_one)"></p>
                                                <p class="col-span-5 whitespace-pre-line" x-text="Str.capitalize(semproEdit?.[c_one]||'-')"></p>  
                                            </div>
                                        </template>
                                    </div>
                                </div>
                                <!--C-2-->
                                <div class="">
                                    <p class="font-semibold text-gray-600" x-text="__('pricing')"></p>
                                    <div class="grid grid-cols-1 sm:grid-cols-1 gap-1 mx-2 my-1">
                                        <template x-for="c_two in ['member','non_member']">
                                            <div class="grid grid-cols-3 md:grid-cols-6  text-gray-500/80">
                                                <p class="font-semibold col-span-1 sm:col-span-1" x-text="__('form.field.'+c_two)"></p>
                                                <div class="sm:col-span-5 ">
                                                    <p class="w-fit p-1 font-bold text-indigo-950" x-text="Str.currency(semproEdit?.[c_two],true)"></p>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                                <!--C-3-->
                                <div class="">
                                    <p class="font-semibold text-gray-600" x-text="__('guide')"></p>
                                    <div class="grid grid-cols-1 sm:grid-cols-1  gap-1 mx-2 my-1">
                                        <div class="grid grid-cols-1 md:grid-cols-6  text-gray-500/80">
                                            <p class="font-semibold col-span-1" x-text="__('form.field.url_grup_wa')"></p>
                                            <p class="col-span-5" x-text="semproEdit.url_grup_wa||'-'"></p>  
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!--Detail-->
                    <div class="my-2 p-2">
                        <div class="flex items-center justify-center">
                            <img class="w-32" x-cloak x-show="!semproEdit.brosur_preview" :src="app.defaultCamera" alt="" srcset="">
                            <img :src="semproEdit.brosur" alt="" srcset="">
                        </div>
                        
                        <div class="my-4 p-4 sm:p-6">
                            
                            <div x-cloak x-show="semproEdit.deskripsi">
                                <x-themes.basic.markdown-viewer :data="'semproEdit.deskripsi'"/>
                            </div>
                            
                            <!--Empty-list-->
                            <div x-cloak x-show="semproEdit.deskripsi==null">
                                <x-themes.basic.empty-state/>
                            </div>
                            
                        </div>
                    </div>
            
                </div>
            </div>
        </div>
    </div>
</x-themes.basic.root-page>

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
    document.addEventListener('alpine:init',()=>{
        Alpine.data('semproController',(sempro)=>({
            semproEdit:sempro
            
        }))
    })
</script>
