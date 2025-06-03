@once
@push('scripts')
<script src="{{asset('assets/js/dayjs/dayjs.min.js')}}"></script>
<script src="{{asset('assets/js/dayjs/duration.min.js')}}"></script>
<script src="{{asset('assets/js/dayjs/utc.min.js')}}"></script>
<script src="{{asset('assets/js/dayjs/timezone.min.js')}}"></script>
<script src="{{asset('assets/js/dayjs/relativeTime.min.js')}}"></script>
<script src="{{asset('assets/js/dayjs/customParseFormat.min.js')}}"></script>
@endpush
@endonce
<x-themes.basic.dashboard :menu="$menu">
    <div x-data="accountSertifikat" class="main-area">
        
        <!--Loading-initial-->
        <div x-cloak x-show="load.initial"><x-themes.basic.loading-page/></div>
        
        <!--Content-dashboard-->
        <section x-cloak x-show="!load.initial"  class="content-dashboard content-nonav">
            <!--List-Peserta-->
            <div x-cloak x-show="panel.is('show')" class="ds-show relative" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
                
                <div x-cloak x-show="load.sertifikatLoading">
                    <x-themes.basic.loading-content />
                </div>
                
                <div>
                    
                    <!--Title-->
                    <div  class="col-span-2">
                        <div class="flex items-center gap-1">
                            <div class="text-gray-600">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 0 0 7.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 0 0 2.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 0 1 2.916.52 6.003 6.003 0 0 1-5.395 4.972m0 0a6.726 6.726 0 0 1-2.749 1.35m0 0a6.772 6.772 0 0 1-3.044 0" />
                                </svg>                                                          
                            </div>
                            <h2 class="text-xl font-semibold my-2 text-gray-600" x-text="__('my_certificate')"></h2>
                        </div>
                    </div>
                    
                    <!--Navigation-->
                    <div  class="flex flex-col gap-2 my-2">
                        
                        <!--Search-->
                        <div class="flex gap-3 bg-gray-100 p-2 rounded-lg">
                            <div class="lg:w-96" @search="search($event.detail)">
                                <x-themes.basic.forms.searchbar/>
                            </div>
                        </div>
                        
                    </div>
                    
                    <!--Sertifikat-->
                    <div class="my-2 flex flex-col gap-2">
                        
                        <!--List-->
                        <div class="flex flex-col divide-y -mx-2 divide-gray-200 gap-2" x-cloak x-show="dataSertifikat?.data">
                            <template x-for="data in dataSertifikat?.data">
                                <div class="p-2">
                                    <p class="leading-tight text-gray-700 sm:text-xl lg:text-2xl font-semibold" x-text="data?.sempro?.judul "></p>
                                    
                                    <div class="flex flex-col gap-2 py-4">    
                                        
                                        <!--Asosiasi-->
                                        <div class="flex">
                                            <x-themes.basic.pages.avatar-default :image="'data?.asosiasi?.logo'" :title="'data?.asosiasi?.nama'" :default="'app.organisationImage'">
                                                @slot('content')
                                                <div class="flex flex-col gap-2">
                                                    <p  class="text-gray-600 text-sm sm:text-base text-start leading-none" x-text="Str.capitalize(data?.asosiasi?.nama)"></p>
                                                    
                                                    <!--Dates-->
                                                    <div class="flex gap-1 items-start">
                                                        <div class="text-sm bg-blue-500 text-white p-1 font-semibold flex items-center gap-2 py-1.5">
                                                            <p x-text="dayjs(data.sempro?.tgl_buka,'DD-MM-YYYY').format('DD MMMM YYYY')"></p>
                                                            <span>-</span>
                                                            <p x-text="dayjs(data.sempro?.tgl_selesai,'DD-MM-YYYY').format('DD MMMM YYYY')"></p>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                @endslot
                                            </x-themes.basic.pages.avatar-default>
                                        </div>
                                        
                                        
                                        
                                    </div>
                                    
                                    <div class="flex items-center justify-center my-2 h-96">
                                        <img class="object-contain h-full w-full" :src="Str.imageUrl(data?.sempro?.brosur,app.image.preview)" alt="">
                                    </div>
                                    
                                    <div class="flex justify-end">
                                        <button :disabled="!!!data?.sempro?.cetak_sertifikat||load.printSertifikatAction" @click="printSertifikat(data)" class="button-primary">
                                            <div x-cloak x-show="load.printSertifikatAction" class="loading loading-spinner loading-sm"></div>
                                            <svg x-cloak x-show="!load.printSertifikatAction" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                            </svg>
                                            <p x-text="___(['download','certificate'])"></p>                                      
                                        </button>
                                    </div>
                                    
                                </div>
                            </template>
                        </div>
                        
                        <!--Empty-state-->
                        <div x-cloak x-show="!dataSertifikat?.data?.length">
                            <x-themes.basic.empty-state />
                        </div>
                        
                        <!--Pagination-->
                        <div x-cloak x-show="dataSertifikat?.data.length">
                            <!--Pagination-->
                            <x-themes.basic.pagination :data="'dataSertifikat'" :nav="'userNav'"/>
                        </div>
                    </div>
                    
                </div>
                
            </div>
        </section>
        
    </div>
</x-themes.basic.dashboard>
<script>
    dayjs.extend(window.dayjs_plugin_utc)
    dayjs.extend(window.dayjs_plugin_timezone)
    dayjs.extend(window.dayjs_plugin_customParseFormat)
    dayjs.tz.setDefault('Asia/Jakarta')
    document.addEventListener('alpine:init',()=>{
        Alpine.data('accountSertifikat',()=>({
            routes:{
                "account.sertifikat.index":"/api/v1/account/sertifikat",
                "account.sempro-sertifikat":"/api/v1/account/sempro-sertifikat"
                // "account.sertifikat.index":"/api/sample"
            },
            init()
            {
                this.fetchSertifikat(true)
            },
            searchKey:'',
            search(query)
            {
                this.searchKey = query
                this.fetchSertifikat(true)
            },
            dataSertifikat:null,
            fetchSertifikat(initial=false)
            {
                let params = new URLSearchParams()
                
                if(initial)
                {
                    this.page.init('sertifikat')
                }
                
                if(this.searchKey!='')
                {
                    params.append('search',this.searchKey)
                }
                
                this.load.init(initial,'sertifikatLoading')
                params.append('page',this.page.value('sertifikat'))
                api.get(`${this.routes['account.sertifikat.index']}?${params}`)
                .then(e=>this.dataSertifikat=e.data)
                .finally(()=>this.load.init(initial,'sertifikatLoading'))
            },
            printSertifikat(data)
            {
                this.load.toggle('printSertifikatAction')
                api.get(`${this.routes['account.sempro-sertifikat']}/${data.sempro_id}`,{
                    responseType:'blob'
                })
                .then(Res.statusCode(200,(e)=>{
                    const blob = new Blob([e.data])
                    const link = document.createElement('a')
                    link.href=URL.createObjectURL(blob)
                    link.download='sertifikat.pdf'
                    link.click();     
                }))
                .finally(()=>this.load.toggle('printSertifikatAction'))
            },
            panel:Panels,
            page:Page(['sertifikat']),
            load:Loader(['initial','sertifikatLoading','printSertifikatAction']),
            userNav:{
                prev(){
                    this.page.dec('sertifikat')
                    this.fetchSertifikat()
                },
                next(){
                    this.page.inc('sertifikat')
                    this.fetchSertifikat()   
                }
            },
        }))
    })
</script>