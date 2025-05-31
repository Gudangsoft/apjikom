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
@endpush
@endonce
<x-themes.basic.dashboard :menu="$menu">
    <div x-data="pesertaController" class="main-area">

        <!--Content-dashboard-->
        <section class="content-dashboard content-nonav">

            <!--List-Peserta-->
            <div x-cloak x-show="panel.is('show')" class="ds-show relative" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
                
                <div x-cloak x-show="load.pesertaInitial">
                    <x-themes.basic.loading-page />
                </div>
                
                <div x-cloak x-show="!load.pesertaInitial">
                    
                    <!--Title-->
                    <div  class="col-span-2">
                        <div class="flex items-center gap-1">
                            <div class="text-gray-600">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                                </svg>                             
                            </div>
                            <h2 class="text-xl font-semibold my-2 text-gray-600" x-text="___(['list','participant'])"></h2>
                        </div>
                    </div>
                    
                    <!--Sempro-->
                    <div class="my-2 flex flex-col gap-2">
                        
                        
                        <div class="flex flex-col gap-2" x-cloak x-show="dataPeserta?.data">
                            
                            <div class="flex flex-col gap-2">
                                
                                <!--Title-->
                                <div class="flex justify-between">
                                    <h2 class="my-2 text-gray-600 font-semibold" x-text="__('participant')"></h2>
                                    <button @click.prevent="fetchPeserta(true)" class="refresh-button">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                            <path fill-rule="evenodd" d="M4.755 10.059a7.5 7.5 0 0 1 12.548-3.364l1.903 1.903h-3.183a.75.75 0 1 0 0 1.5h4.992a.75.75 0 0 0 .75-.75V4.356a.75.75 0 0 0-1.5 0v3.18l-1.9-1.9A9 9 0 0 0 3.306 9.67a.75.75 0 1 0 1.45.388Zm15.408 3.352a.75.75 0 0 0-.919.53 7.5 7.5 0 0 1-12.548 3.364l-1.902-1.903h3.183a.75.75 0 0 0 0-1.5H2.984a.75.75 0 0 0-.75.75v4.992a.75.75 0 0 0 1.5 0v-3.18l1.9 1.9a9 9 0 0 0 15.059-4.035.75.75 0 0 0-.53-.918Z" clip-rule="evenodd" />
                                        </svg>                                  
                                    </button>
                                </div>
                                
                                <!--Filter-->
                                <div class="flex flex-col gap-2">
                                    <div class="bg-gray-100 p-2 rounded-lg">
                                        <div class="sm:w-96" @search="searchPeserta($event.detail)">
                                            <x-themes.basic.forms.searchbar/>
                                        </div>
                                    </div>
                                </div>
                                
                                <!--List-peserta-->
                                <div class="relative">
                                    <div x-cloak x-show="load.peserta">
                                        <x-themes.basic.loading-content />
                                    </div>
                                    <div class="flex flex-col gap-2 lg:grid lg:grid-cols-2 xl:grid-cols-3">
                                        <template x-for="peserta in dataPeserta?.data">
                                            <button @click="showPeserta(peserta)" class="py-2 flex flex-col items-start gap-1 hover:cursor-pointer hover:shadow-sm shadow-xs border border-gray-200 px-2 rounded-lg">
                                                <div class="flex gap-2 items-center">
                                                    <x-themes.basic.avatar :image="'peserta?.avatar||app.defaultUser'" />
                                                    <div class="flex flex-col items-start">
                                                        <p class="text-gray-700" x-text="Str.capitalize(peserta?.account?.name)"></p>
                                                        <x-themes.basic.pages.status-peserta :status="'peserta.status'" />
                                                    </div>
                                                </div>
                                                <div class="flex items-start">
                                                    <p class="text-start text-sm text-gray-600" x-text="Str.limit(peserta?.sempro?.judul,100)"></p>
                                                </div>
                                            </button>
                                        </template>
                                    </div>
                                </div>
                                
                                <!--Pagination-->
                                <div x-cloak x-show="dataPeserta?.data.length">
                                    <!--Pagination-->
                                    <x-themes.basic.pagination :data="'dataPeserta'" :nav="'userNav'"/>
                                </div>
                                
                            </div>
                            
                            <!--Empty-state-->
                            <div x-cloak x-show="!dataPeserta?.data.length">
                                <x-themes.basic.empty-state />
                            </div>
                            
                        </div>
                        
                    </div>
                </div>
                
            </div>

            <!--Detail-peserta-->
            <div x-cloak x-show="panel.is('detail')" class="ds-show relative" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >

            <!--Back-->
            <button @click="panel.to('show')" class="back-button-content">
                <x-themes.basic.forms.back-button/>
            </button>

            <!--Content-->
            <div>

                <!--Tabs-->
                <div class="bg-white px-4 py-6 sm:px-6 lg:px-8">
                    <div class="mx-auto max-w-7xl">
                        
                        <div>

                            <!--Mobile-->
                            <div class="grid grid-cols-1 sm:hidden">
                                <select aria-label="Select a tab" x-model="tabs.show" class="col-start-1 row-start-1 w-full appearance-none rounded-md bg-white py-2 pr-8 pl-3 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600">

                                    <option value="payment" x-text="__('payment')"></option>
                                    <option value="sempro" x-text="__('sempro')"></option>
                                    <option value="profiles" x-text="__('profiles')"></option>

                                </select>
                            </div>

                            <!--Desktop-->
                            <div class="hidden sm:block">
                                <div class="border-b border-gray-200">
                                    <nav class="-mb-px flex space-x-8" aria-label="Tabs">
                                        <a href="#" @click.prevent="tabs.to('payment')" :class="tabs.is('payment')&&'font-semibold!'" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 group inline-flex items-center border-b-2 py-4 px-1 text-sm font-medium" x-state-description="undefined: &quot;border-indigo-500 text-indigo-600&quot;, undefined: &quot;border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700&quot;">
                                            <svg class="text-gray-400 group-hover:text-gray-500 -ml-0.5 mr-2 size-5" x-state-description="undefined: &quot;text-indigo-500&quot;, undefined: &quot;text-gray-400 group-hover:text-gray-500&quot;" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" data-slot="icon">
                                                <path fill-rule="evenodd" d="M2.5 4A1.5 1.5 0 0 0 1 5.5V6h18v-.5A1.5 1.5 0 0 0 17.5 4h-15ZM19 8.5H1v6A1.5 1.5 0 0 0 2.5 16h15a1.5 1.5 0 0 0 1.5-1.5v-6ZM3 13.25a.75.75 0 0 1 .75-.75h1.5a.75.75 0 0 1 0 1.5h-1.5a.75.75 0 0 1-.75-.75Zm4.75-.75a.75.75 0 0 0 0 1.5h3.5a.75.75 0 0 0 0-1.5h-3.5Z" clip-rule="evenodd"></path>
                                            </svg>
                                            <span x-text="__('payment')"></span>
                                        </a>
                                        <a href="#" @click.prevent="tabs.to('sempro')" :class="tabs.is('sempro')&&'font-semibold!'" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 group inline-flex items-center border-b-2 py-4 px-1 text-sm font-medium" x-state:on="Current" x-state:off="Default" x-state-description="Current: &quot;border-indigo-500 text-indigo-600&quot;, Default: &quot;border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700&quot;">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0-1 3m8.5-3 1 3m0 0 .5 1.5m-.5-1.5h-9.5m0 0-.5 1.5m.75-9 3-3 2.148 2.148A12.061 12.061 0 0 1 16.5 7.605" />
                                              </svg>                                              
                                            <span x-text="__('sempro')"></span>
                                        </a>
                                        <a href="#" @click.prevent="tabs.to('profiles')" :class="tabs.is('profiles')&&'font-semibold!'" class="border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 group inline-flex items-center border-b-2 py-4 px-1 text-sm font-medium" x-state:on="Current" x-state:off="Default" x-state-description="Current: &quot;border-indigo-500 text-indigo-600&quot;, Default: &quot;border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700&quot;">
                                            <svg class="text-gray-400 group-hover:text-gray-500 -ml-0.5 mr-2 size-5" x-state:on="Current" x-state:off="Default" x-state-description="Current: &quot;text-indigo-500&quot;, Default: &quot;text-gray-400 group-hover:text-gray-500&quot;" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true" data-slot="icon">
                                                <path d="M10 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM3.465 14.493a1.23 1.23 0 0 0 .41 1.412A9.957 9.957 0 0 0 10 18c2.31 0 4.438-.784 6.131-2.1.43-.333.604-.903.408-1.41a7.002 7.002 0 0 0-13.074.003Z"></path>
                                            </svg>
                                            <span x-text="__('profiles')"></span>
                                        </a>
                                        
                                    </nav>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>

                <!--Content-area-->
                <div>
                    <div x-cloak x-show="tabs.is('payment')">
                        <p>pembayaran</p>
                        <p x-text="Str.currency(detailPeserta?.amount,true)"></p>
                        <div>
                            <p>Payment at</p>
                            <p x-text="dayjs(detailPeserta?.payment_at,'YYYY-MM-DD').format('DD MMMM YYYY')"></p>
                        </div>
                        <div>
                            <p>Validate at</p>
                            <p x-text="dayjs(detailPeserta?.payment_validate_at,'YYYY-MM-DD').format('DD MMMM YYYY')"></p>
                        </div>
                        <div>
                            <p>Keterangan</p>
                            <p x-text="detailPeserta?.payment_detail"></p>
                        </div>
                        <div x-cloak x-show="detailPeserta?.status=='payment_verification'||detailPeserta?.status=='verified'">
                            <div class="w-32">
                                <img :src="Str.imageUrl(detailPeserta?.payment_document,app.image.preview)||app.cameraDefault" alt="">
                            </div>
                            <div  x-cloak x-show="detailPeserta?.status=='payment_verification'">
                                <button  class="button-primary">Validasi</button>
                            </div>
                        </div>
                    </div>
                    <div x-cloak x-show="tabs.is('sempro')">
                        <p x-text="detailPeserta?.sempro?.judul"></p>
                    </div>
                    <div x-cloak x-show="tabs.is('profiles')">
                        <p>Profil</p>
                        <p x-text="detailPeserta?.account?.name"></p>
                        <p x-text="detailPeserta?.account?.detail?.alamat"></p>
                    </div>
                </div>

            </div>

            <!--Back-->
            <button @click="panel.to('show')" class="back-button-content w-full flex justify-end!">
                <x-themes.basic.forms.back-button/>
            </button>

            </div>

        </section>
        
    </div>
</x-themes.basic.dashboard>
<script>
    dayjs.extend(window.dayjs_plugin_utc)
    dayjs.extend(window.dayjs_plugin_timezone)
    dayjs.extend(window.dayjs_plugin_customParseFormat)
    dayjs.tz.setDefault('Asia/Jakarta')
    const df = ()=>dayjs().tz()
    window.df = df
    document.addEventListener('alpine:init',()=>{
        Alpine.data('pesertaController',()=>({
            routes:{
                "admin.peserta.index":"/api/admin/peserta"
            },
            init()
            {
                this.panel.to('show')
                this.fetchPeserta()
            },
            defaultAsosiasi()
            {
                this.load.toggle('memberInitial')
                
                Alpine.store('adminConfiguration')
                    .getConfig('default_asosiasi') //first fetch
                    .then(e=>{
                        if(e.data['message'])
                        {   
                            api.get(`${this.routes['admin.asosiasi.show']}/${e.data['message']}`)
                                .then(f=>{ //second fetch
                                    if(f.status==200 && _o.keys(f.data).length)
                                    {
                                        
                                        this.selectedAsosiasi = e.data['message']

                                        this.isInitial = true

                                        this.comboData.valued(f.data.id,f.data.nama)   
                                        
                                        const member = this.fetchMembers(true)    //third fetch       
                                    }
                                })
                            }                        
                    }).finally(()=>this.load.toggle('memberInitial'))
            },
            dataPeserta:null,
            detailPeserta:null,
            panel:Panels,
            tabs:{
                show:'payment',
                to(show)
                {
                    this.show=show
                },
                is(show)
                {
                    return this.show==show
                }
            },
            showPeserta(data)
            {
                this.detailPeserta = data
                this.panel.to('detail')
                this.tabs.to('payment')
                console.log(data);
                
            },
            fetchPeserta(initial=false)
            {
                
                api.get(`${this.routes['admin.peserta.index']}`)
                    .then(e=>{
                        this.dataPeserta = e.data        
                        this.showPeserta(e.data.data[1])                
                        this.panel.to('detail')
                    })
            },
            searchPeserta()
            {

            },
            load:Loader(['pesertaInitial','peserta'])
            
        }))
    })
</script>