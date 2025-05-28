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
<div x-data="semproAccount" class="main-area">

    <!--Loading-initial-->
    <div x-cloak x-show="load.initial"><x-themes.basic.loading-page/></div>

    <!--Content-dashboard-->
    <section x-cloak x-show="!load.initial" class="content-dashboard content-nonav">

        <!--List-asosiasi-->
        <div  x-cloak x-show="panel.is('show')" class="ds-show relative" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >

            <!--Loading-index-->
            <div x-cloak x-show="load['sempro.index']"><x-themes.basic.loading-content/></div>

            <!--Title-->
            <div @title_action="fetchSempro()" class="col-span-2">
                <x-themes.basic.pages.title title="___(['list','sempro'])" />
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

            <!--Empty-list-->
            <div x-cloak x-show="!semproData?.data?.data?.length">
                <x-themes.basic.empty-state/>
            </div>

            <!--Content-->
            <div x-cloak x-show="semproData?.data?.data?.length" class="rounded-lg col-span-2 md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">

                <template x-for="data in semproData?.data?.data">

                    <div class="col-span-1 md:col-span-1 card flex flex-col ">
                        
                        <!--brosur-->
                        <div  @click.prevent="detailSempro(data)" :class="data.brosur_preview?'bg-cover bg-center':'items-center'" :style="`background-image:url(${data.brosur_preview?data.brosur_preview:''})`" class="h-56 relative lg:h-80 hover:cursor-pointer flex justify-center">
                            <img x-cloak x-show="!data.brosur_preview" :src="app.defaultCamera" class="w-16" alt="">

                            <div x-data="{status:data.schedule}" class="bottom-0 w-full shadow absolute">

                                <div
                                    :class="[
                                    status === 'upcoming' ? 'text-indigo-950 bg-indigo-100' :
                                    status === 'ongoing' ? 'text-green-900 bg-green-100' :
                                    'text-red-900 bg-red-100'
                                    ]"
                                    class="flex items-center justify-end gap-1 p-3">
                                        <svg
                                            :class="[
                                            status === 'upcoming' ? 'text-indigo-400/60' :
                                            status === 'ongoing' ? 'text-green-400/60' :
                                            'text-red-400/60'
                                            ]" 
                                            class="w-3 h-3 fill-current"
                                            viewBox="0 0 8 8"
                                            xmlns="http://www.w3.org/2000/svg"
                                        >
                                        <circle cx="4" cy="4" r="4" />
                                        </svg>
                                    <p class="text-sm "  x-text="__(status)" ></p>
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
                                <a class="font-semibold text-gray-600 hover:underline" href="#" @click.prevent="detailSempro(data)" x-text="Str.capitalize(Str.limit(data.judul,100))"></a>

                                <div class="flex gap-1 items-center justify-end border-b  border-gray-200 py-1">

                                    <div x-cloak x-show="data?.kouta" class="flex gap-1 items-center p-1 border font-semibold bg-gray-500 text-white">
                                        <p x-text="__('only_participant',{'total':data?.kouta})"></p>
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

                                    <div class="flex gap-1 items-center">
                                        <span class="text-gray-400">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                            </svg>
                                            
                                        </span>
                                        <div class="text-sm font-semibold">
                                            0 orang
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
                                                    <p class="border border-indigo-600 bg-indigo-200 rounded p-1 font-bold text-indigo-950" x-text="Str.currency(data?.member)"></p>
                                                </div>
                                                <div class="grid grid-cols-2 gap-1">
                                                    <p x-text="__('form.field.non_member')"></p>
                                                    <p class="border border-indigo-600 bg-indigo-200 rounded p-1 font-bold text-indigo-950" x-text="Str.currency(data?.non_member)"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        
                        <!--Card-navigation-->
                        <div x-cloak x-show="data?.schedule=='ongoing'" class="flex-grow flex place-items-end ">
                            <div class="card-navigation w-full gap-1 flex justify-end">
                                <div >
                                    <button class="button-primary-indigo" @click="joinNow(data)">
                                        <span  x-text="___(['join','now'])"></span>
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                            <path fill-rule="evenodd" d="M8.22 5.22a.75.75 0 0 1 1.06 0l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L11.94 10 8.22 6.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                </template>

            </div>

            <!--Pagination-->
            <div x-cloak x-show="semproData?.data?.data?.length"  class="border-t border-gray-300 my-2">
                <x-themes.basic.pagination :data="'semproData.data'" :nav="'userNav'"/>
            </div>

        </div>

        <!--Detail-->
        <div x-cloak x-show="panel.is('detail') && _o.keys(semproDetail).length" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >

            <!--Back-->
            <button @click="panel.to('show')" class="back-button-content">
                <x-themes.basic.forms.back-button/>
            </button>

            <!--Header-->
            <div class="detail-header">
                <!--Title-->
                <div class="flex flex-col">
                    <!--Group-1-->
                    <div class="flex flex-col">
                        <h2 class="text-3xl font-bold text-gray-800" x-text="Str.capitalize(semproDetail?.judul)"></h2>
                        <div class="flex gap-2 my-2">
                            <p x-text="semproDetail.kode" class="px-2 py-1 bg-gray-900 text-sm font-semibold text-white w-fit"></p>
                            <p x-text="semproDetail.jenis_label"></p>
                        </div>
                        <div class="flex gap-1 text-gray-600 my-2" :class="semproDetail?.asosiasi_label?.length<100?'items-center':'items-start'">
                            <x-themes.basic.avatar :image="'semproDetail.asosiasi_logo?semproDetail.asosiasi_logo:app.organisationImage'"/>
                            <p x-text="Str.capitalize(semproDetail?.asosiasi_label)"></p>
                        </div>
                        <div class="flex mx-2 gap-1 text-gray-600">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                              </svg>                              
                            <span class="flex gap-2 px-2 bg-blue-600 text-white font-semibold">
                                <p x-text="Str.dateIndo(semproDetail.tgl_buka)"></p>
                                <p>-</p>
                                <p x-text="Str.dateIndo(semproDetail.tgl_selesai)"></p>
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
                                    <div class="col-span-5" x-cloak x-show="semproDetail?.kontak">
                                        <x-themes.basic.pages.wa :kontak="'semproDetail?.kontak'" />
                                    </div>
                                    <p x-clak x-show="!semproDetail?.kontak">-</p>
                                </div>
                                <template x-for="c_one in ['lokasi','narahubung','rekening']">
                                    <div class="grid grid-cols-1 md:grid-cols-6 text-gray-500/80">
                                        <p class="font-semibold col-span-1" x-text="__('form.field.'+c_one)"></p>
                                        <p class="col-span-5 whitespace-pre-line" x-text="Str.capitalize(semproDetail?.[c_one]||'-')"></p>  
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
                                            <p class="w-fit border border-indigo-600 bg-indigo-200 rounded p-1 font-bold text-indigo-950" x-text="Str.currency(semproDetail?.[c_two])"></p>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                        <!--C-3-->
                        <div x-cloak x-show="semproDetail?.url_grup_wa">
                            <p class="font-semibold text-gray-600" x-text="__('guide')"></p>
                            <div class="grid grid-cols-1 sm:grid-cols-1  gap-1 mx-2 my-1">
                                <div class="grid grid-cols-1 md:grid-cols-6  text-gray-500/80">
                                    <p class="font-semibold col-span-1" x-text="__('form.field.url_grup_wa')"></p>
                                    <p class="col-span-5" x-text="semproDetail.url_grup_wa||'-'"></p>  
                                </div>
                            </div>
                        </div>
                    </div>

                    <!--Joins-->
                    <div class="flex justify-end">
                        <button class="button-primary-indigo" @click="joinNow(semproDetail)">
                            <span  x-text="___(['join','now'])"></span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                <path fill-rule="evenodd" d="M8.22 5.22a.75.75 0 0 1 1.06 0l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L11.94 10 8.22 6.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            
            <!--Detail-->
            <div class="my-2 p-2">
                <div class="flex items-center justify-center">
                    <img class="w-32" x-cloak x-show="!semproDetail.brosur_preview" :src="app.defaultCamera" alt="" srcset="">
                    <img class="hover:cursor-pointer" @click="magnify(semproDetail.brosur)" :src="semproDetail.brosur_preview" alt="" srcset="">
                </div>

                <div class="my-4 p-4 sm:p-6">

                    <div x-cloak x-show="semproDetail.deskripsi">
                        <x-themes.basic.markdown-viewer :data="'semproDetail.deskripsi'"/>
                    </div>
    
                    <!--Empty-list-->
                    <div x-cloak x-show="semproDetail.deskripsi==null">
                        <x-themes.basic.empty-state/>
                    </div>
    
                </div>
            </div>

            <div class="back-button-nav">
                <!--Back-->
                <button class="back-button-content" @click="panel.to('show')">
                    <x-themes.basic.forms.back-button/>
                </button>            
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
    const df = ()=>dayjs().tz()
    window.df = df
    document.addEventListener('alpine:init',()=>{
        Alpine.data('semproAccount',()=>({
            routes:{
                "account.sempro.index":"/api/v1/sempro"
            },
            init(){
                this.fetchSempro(true)  
            },
            load:Loader(['initial','sempro.index']),
            semproData:null,
            semproDetail:null,
            search(){

            },
            page:Page(['sempro']),
            searchKey:'',
            detailSempro(sempro)
            {
                this.panel.to('detail')
                this.semproDetail = sempro;
            },
            fetchSempro(initial=false)
            {
                let params = new URLSearchParams()

                params.append('page',this.page.value('sempro'))

                if(this.searchKey!='')
                {
                    params.append('search',this.searchKey)
                }

                 this.load.init(initial,'sempro.index')
                 api.get(`${this.routes['account.sempro.index']}?${params}`)
                 .then(Res.statusCode(200,e=>{this.semproData = e             
                 }))
                .finally(()=>this.load.init(initial,'sempro.index'))
            },
            panel:Panels,
            userNav:{
                prev(){
                    this.page.dec('sempro')
                    this.fetchSempro()
                },
                next(){
                    this.page.inc('sempro')
                    this.fetchSempro()   

                }
            },
        }))
    })
</script>