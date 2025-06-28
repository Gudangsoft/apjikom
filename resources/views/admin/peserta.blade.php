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

        <!--Loading-initial-->
        <div x-cloak x-show="load.initial"><x-themes.basic.loading-page/></div>

        <!--Content-dashboard-->
        <section x-cloak x-show="!load.initial"  class="content-dashboard content-nonav">

            <!--List-Peserta-->
            <div x-cloak x-show="panel.is('show')" class="ds-show relative" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
                
                <div x-cloak x-show="load.pesertaInitial">
                    <x-themes.basic.loading-content />
                </div>
                
                <div>
                    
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

                                    <div class="flex items-center gap-1">
                                        <div class="bg-gray-200 p-2 shadow-xs rounded text-gray-600">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z" />
                                            </svg>                              
                                        </div>
                                        <div class="w-full sm:w-60">
                                            <select class="input px-2" @change="filterPesertaStatus" x-model="query.data.pesertaStatus">
                                                <option value="" selected x-text="__('all')"></option>
                                                <option value="waiting_payment" x-text="__('peserta_status.waiting_payment')"></option>
                                                <option value="payment_verification" x-text="__('peserta_status.payment_verification')"></option>
                                                <option value="verified" x-text="__('peserta_status.verified')"></option>
                                            </select>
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
                                                        <p class="text-gray-700 text-start leading-tight" x-text="Str.capitalize(peserta?.account?.name)"></p>
                                                        <x-themes.basic.pages.status-peserta :status="'peserta.status'" />
                                                    </div>
                                                </div>
                                                <div class="flex items-start p-2">
                                                    <p class="text-start text-sm text-gray-600" x-text="Str.capitalize(Str.limit(peserta?.sempro?.judul,100))"></p>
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
                                    <button @click="downloadCertificate(detailPeserta)" class="button-primary my-3" x-text="__('certificate')"></button>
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
                                            <button :disabled="load.printCertificateAction" href="#" @click.prevent="downloadCertificate(detailPeserta)" class="border-transparent hover:cursor-pointer disabled:cursor-auto disabled:pointer-events-none text-gray-500 hover:border-gray-300 hover:text-gray-700 group inline-flex items-center border-b-2 py-4 px-1 text-sm font-medium" x-state:on="Current" x-state:off="Default" x-state-description="Current: &quot;border-indigo-500 text-indigo-600&quot;, Default: &quot;border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700&quot;">
                                                <div x-cloak x-show="load.printCertificateAction" class="loading loading-sm loading-spinner"></div>
                                                <svg x-cloak x-show="!load.printCertificateAction" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                                  </svg>
                                                  
                                                <span x-text="__('certificate')"></span>
                                            </button>
                                            
                                        </nav>
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                    </div>
                    
                    <!--Content-area-->
                    <div>

                        <!--Payment-->
                        <div class="max-w-md flex flex-col gap-1" x-cloak x-show="tabs.is('payment')" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
                            <div class="flex border rounded border-gray-300 p-2 gap-2 text-gray-600 font-semibold max-w-xs items-center justify-between">
                                <p x-text="__('amounts')"></p>
                                <p class="text-white bg-green-900 p-1" x-text="Str.currency(detailPeserta?.amount,true)"></p>
                            </div>

                            <!--Payment-detail-->
                            <div class="px-2" x-cloak x-show="detailPeserta?.status!='waiting_payment'"> 
                    
                                <div class="flex gap-2  text-gray-600">
                                    <p class="font-semibold" x-text="__('payment_at')"></p>
                                    <p x-text="dayjs(detailPeserta?.payment_at,'YYYY-MM-DD').format('DD MMMM YYYY')"></p>
                                </div>
                                <div  class="flex gap-2  text-gray-600">
                                    <p class="font-semibold" x-text="__('payment_validate_at')"></p>
                                    <p x-cloak x-show="detailPeserta?.status=='payment_verification'" >-</p>
                                    <p x-cloak x-show="detailPeserta?.status!='payment_verification'" x-text="dayjs(detailPeserta?.payment_validate_at,'YYYY-MM-DD').format('DD MMMM YYYY')"></p>
                                </div>
                                <div class="flex gap-2 text-gray-600" >
                                    <p class="font-semibold" x-text="__('detail')"></p>
                                    <p x-text="detailPeserta?.payment_detail||'-'"></p>
                                </div>
                                <div class="flex flex-col gap-2" x-cloak x-show="detailPeserta?.status=='payment_verification'||detailPeserta?.status=='verified'">
                                    <div>
                                        <p class="font-semibold text-gray-600" x-text="___(['document','image'])"></p>
                                        <p x-cloak x-show="!detailPeserta?.payment_document">-</p>
                                        <div class="w-32 rounded" x-cloak x-show="detailPeserta?.payment_document">
                                            <img @click="magnify(detailPeserta?.payment_document)" class="hover:cursor-pointer rounded shadow" :src="Str.imageUrl(detailPeserta?.payment_document,app.image.preview)||app.cameraDefault" alt="">
                                        </div>
                                    </div>
                                    <div  x-cloak x-show="detailPeserta?.status=='payment_verification'">
                                        <button @click="validasiPeserta(detailPeserta)"  class="button-primary" x-text="__('validate')"></button>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!--Sempro-->
                        <div x-cloak x-show="tabs.is('sempro')" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >

                            <!--Header-->
                            <div class="detail-header">
                                <!--Title-->
                                <div class="flex flex-col">

                                    <!--Group-1-->
                                    <div class="flex flex-col">
                                        <h2 class="text-3xl font-bold text-gray-800" x-text="Str.capitalize(detailPeserta?.sempro.judul)"></h2>
                                        <div class="flex gap-2 my-2">
                                            <p x-text="detailPeserta?.sempro.kode" class="px-2 py-1 bg-gray-900 text-sm font-semibold text-white w-fit"></p>
                                        </div>
                                        <div class="flex mx-2 gap-1 text-gray-600">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                                              </svg>                              
                                            <span class="flex gap-2 px-2 bg-blue-600 text-white font-semibold">
                                                <p x-text="Str.dateIndo(detailPeserta?.sempro.tgl_buka)"></p>
                                                <p>-</p>
                                                <p x-text="Str.dateIndo(detailPeserta?.sempro.tgl_selesai)"></p>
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
                                                    <div class="col-span-5" x-cloak x-show="detailPeserta?.sempro?.kontak">
                                                        <x-themes.basic.pages.wa :kontak="'detailPeserta?.sempro?.kontak'" />
                                                    </div>
                                                    <p x-clak x-show="!detailPeserta?.sempro?.kontak">-</p>
                                                </div>
                                                <template x-for="c_one in ['lokasi','narahubung','rekening']">
                                                    <div class="grid grid-cols-1 md:grid-cols-6 text-gray-500/80">
                                                        <p class="font-semibold col-span-1" x-text="__('form.field.'+c_one)"></p>
                                                        <p class="col-span-5 whitespace-pre-line" x-text="Str.capitalize(detailPeserta?.sempro?.[c_one]||'-')"></p>  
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
                                                            <p class="w-fit p-1 font-bold text-indigo-950" x-text="Str.currency(detailPeserta?.sempro?.[c_two],true)"></p>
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
                                                    <div x-cloak x-show="detailPeserta?.sempro?.url_grup_wa" class="col-span-5">
                                                        <a :href="detailPeserta?.sempro?.url_grup_wa" target="_blank" class="flex gap-1">
                                                            <p class="col-span-5" x-text="detailPeserta?.sempro?.url_grup_wa"></p>  
                                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5 text-blue-700">
                                                                <path fill-rule="evenodd" d="M4.25 5.5a.75.75 0 0 0-.75.75v8.5c0 .414.336.75.75.75h8.5a.75.75 0 0 0 .75-.75v-4a.75.75 0 0 1 1.5 0v4A2.25 2.25 0 0 1 12.75 17h-8.5A2.25 2.25 0 0 1 2 14.75v-8.5A2.25 2.25 0 0 1 4.25 4h5a.75.75 0 0 1 0 1.5h-5Z" clip-rule="evenodd" />
                                                                <path fill-rule="evenodd" d="M6.194 12.753a.75.75 0 0 0 1.06.053L16.5 4.44v2.81a.75.75 0 0 0 1.5 0v-4.5a.75.75 0 0 0-.75-.75h-4.5a.75.75 0 0 0 0 1.5h2.553l-9.056 8.194a.75.75 0 0 0-.053 1.06Z" clip-rule="evenodd" />
                                                            </svg>
                                                        </a>
                                                    </div>
                                                    <div x-cloak x-show="!detailPeserta?.sempro?.url_grup_wa">
                                                        <p>-</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>

                            <!--Detail-->
                            <div class="my-2 p-2">
                                <div class="flex items-center justify-center">
                                    <img class="w-32" x-cloak x-show="!detailPeserta?.sempro?.brosur_preview" :src="app.defaultCamera" alt="" srcset="">
                                    <img class="hover:cursor-pointer" @click="magnify(detailPeserta?.sempro?.brosur)" :src="detailPeserta?.sempro?.brosur_preview" alt="" srcset="">
                                </div>
                                
                                <div class="my-4 p-4 sm:p-6">
                                    
                                    <div x-cloak x-show="detailPeserta?.sempro?.deskripsi">
                                        <x-themes.basic.markdown-viewer :data="'detailPeserta?.sempro?.deskripsi'"/>
                                    </div>
                                    
                                    <!--Empty-list-->
                                    <div x-cloak x-show="detailPeserta?.sempro?.deskripsi==null">
                                        <x-themes.basic.empty-state/>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        
                        <!--Profil-->
                        <div x-cloak x-show="tabs.is('profiles')" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
                            
                            <!--Information-account-->
                            <div class="my-4 flex flex-col gap-1">
                                <div class="flex gap-2 items-center">
                                    <x-themes.basic.pages.avatar-default :image="'detailPeserta?.account?.avatar'" :title="'detailPeserta?.account?.name'" :default="'app.defaultUser'">
                                        @slot('content')
                                        <p  class="text-gray-600 font-semibold text-start leading-none" x-text="Str.capitalize(detailPeserta?.account?.name)"></p>
                                        @endslot
                                    </x-themes.basic.pages.avatar-default>                
                                </div>
                                <div class="text-gray-600 ml-12 flex flex-col sm:flex-row sm:justify-between gap-2">
                                    <div class="w-fit">
                                        <x-themes.basic.pages.email :email="'detailPeserta?.account?.email'" />
                                    </div>
                                    
                                </div>
                            </div>        
                            
                            <div class="flex flex-col md:items-center md:items-start md:flex-row md:justify-between bg-gray-50 border-y lg:px-6 border-gray-200 -m-2 p-4">
                
                                <!--Detail-account-->
                                <div class="order-2 md:order-1">
                                    <template x-for="key in _o.keys(detailPeserta?.account?.detail)">
                                        <div>
                                            <div x-cloak x-show="key=='kontak'" class="lg:flex my-2 items-start">
                                                <p class="font-semibold items-start shrink-0 lg:w-28 text-gray-600/70" x-text="__('form.field.'+[key])"></p>
                                                <x-themes.basic.pages.wa :kontak="'detailPeserta?.account?.detail[key]'"/>
                                            </div>
                                            <div  x-cloak x-show="key!='kontak'" class="lg:flex  items-start">
                                                <p class="font-semibold shrink-0 lg:w-28 text-gray-600/70" x-text="__('form.field.'+[key])"></p>
                                                <p class="text-gray-500/80 pl-2 text-sm sm:text-base" x-text="['email_institusi','url_sinta'].includes(key)?detailPeserta?.account?.detail[key]||'-':Str.capitalize(detailPeserta?.account?.detail[key]||'-')"></p>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                                
                                <div class="h-80 w-64 self-center md:self-start edges mb-2 md:my-0 rounded-lg order-1 lg:order-2 relative">
                                                                      
                                    <div  x-cloak x-show="!detailPeserta?.account?.avatar"  class="flex bg-white rounded-lg edges items-center justify-center h-full">
                                        <img class="object-contain w-20" :src="app.defaultCamera" alt="">
                                    </div>
                                    <img  x-cloak x-show="detailPeserta?.account?.avatar!=null || detailPeserta?.account?.avatar!==''" class="object-contain max-w-full max-h-full rounded-lg" :src="detailPeserta?.account?.avatar" alt="">

                                </div>
                                
                            </div>
                            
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
                "admin.peserta.index":"/api/admin/peserta",
                "admin.peserta-approve":"/api/admin/peserta-approve",
                "admin.peserta-print-sertifikat":"/api/admin/peserta-print-sertifikat"
            },
            init()
            {
                this.panel.to('show')
                this.fetchPeserta(true)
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
            query:Query(['pesertaStatus']),
            showPeserta(data)
            {
                this.detailPeserta = data
                this.panel.to('detail')
                this.tabs.to('payment')                
            },
            page:Page(['peserta']),
            validasiPeserta(peserta)
            {
                prompter.custom(__('validate_payment'),__('validate_payment_label'))
                .then(e=>{

                    if(e)
                    {
                        
                        api.get(`${this.routes['admin.peserta-approve']}/${peserta.sempro_id}/${peserta.account_id}`)
                        .then(Res.statusCode(204,()=>{
                            this.fetchPeserta(true)
                            this.panel.to('show')
                        }))
                        .finally(()=>prompter.close())
                    }
                })
            },
            filterPesertaStatus()
            {
                this.query.set('pesertaStatus',this.query.data.pesertaStatus)      
                this.fetchPeserta(true)   
            },
            fetchPeserta(initial=false)
            {
                
                let params = new URLSearchParams()
                
                if(initial)
                {
                    this.page.init('peserta')
                }

                params.append('page',this.page.value('peserta'))
                
                if(this.searchKeyPeserta)
                {
                    params.append('search',this.searchKeyPeserta)
                }
                
                this.query.valued().forEach(e=>{
                    
                    params.append(e.key,e.value) 
                }) 

                this.load.init(initial,'pesertaInitial')
                api.get(`${this.routes['admin.peserta.index']}?${params}`)
                    .then(e=>{
                        this.dataPeserta = e.data        
                    })
                    .finally(()=>this.load.init(initial,'pesertaInitial'))
            },
            searchKeyPeserta:'',
            searchPeserta(query)
            {
                this.searchKeyPeserta=query
                this.fetchPeserta(true) 
            },
            downloadCertificate(peserta)
            {   

                if(!!!peserta.sempro.cetak_sertifikat || peserta.status!='verified')
                {
                    return notif.warning(__('certificate_notavailable'))
                }
                
                this.load.toggle('printCertificateAction')
                api.get(`${this.routes['admin.peserta-print-sertifikat']}/${peserta.id}`,{
                    responseType:'blob'
                })
                .then(Res.statusCode(200,(e)=>{
                        const blob = new Blob([e.data])
                        const link = document.createElement('a')
                        link.href=URL.createObjectURL(blob)
                        link.download='sertifikat.pdf'
                        link.click();     
                }))
                .finally(()=>this.load.toggle('printCertificateAction'))   
            },
            load:Loader(['pesertaInitial','peserta','printCertificateAction']),
            userNav:{
                prev(){
                    this.page.dec('peserta')
                    this.fetchPeserta()
                },
                next(){
                    this.page.inc('peserta')
                    this.fetchPeserta()   
                }
            },
            
        }))
    })
</script>