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
    <div x-data="semproController(@js($asosiasi))" class="bg-white relative z-10 pt-14">
        
        <div class="pt-4"></div>
        
        <div class="relative p-2 sm:p-4 w-full  lg:px-8 lg:pr-0">
            <div class="mx-auto max-w-6xl">
                
                <!--Loading-initial-->
                <div x-cloak x-show="load.initial"><x-themes.basic.loading-page/></div>

                <!--List Sempro-->
                <div x-cloak x-show="!load.initial" class="flex relative flex-col gap-2" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >

                    <!--Loading-index-->
                    <div x-cloak x-show="load['sempro.index']"><x-themes.basic.loading-content/></div>
                    
                    <!--Title-->
                    <div @title_action="resetPage">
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
                        
                        <!--Filter-button-dialog-->
                        <div class="flex gap-1 items-center">
                            
                            <div class="bg-gray-200 p-2 shadow-xs rounded text-gray-600">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z" />
                                </svg>                              
                            </div>
                            
                            <div class="w-full sm:w-60">
                                <select class="input px-2" @change="filterSemproStatus" x-model="query.data.status">
                                    <option value="" selected x-text="__('all')"></option>
                                    <option value="ongoing" x-text="__('ongoing')"></option>
                                    <option value="upcoming" x-text="__('upcoming')"></option>
                                    <option value="expired" x-text="__('expired')"></option>
                                </select>
                            </div>
                        </div>
                        
                        <!--Filter-page-->
                        <div @refresh="fetchSempro">
                            <x-themes.basic.forms.filter-view :query="'query'"/>
                        </div>
                        
                    </div>
                
                    <!--Content-->
                    <div x-cloak x-show="semproData?.data?.data?.length" class="rounded-lg col-span-2 md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4 ">
                        
                        <template x-for="data in semproData?.data?.data">
                            
                            <div class="col-span-1 md:col-span-1 card flex flex-col ">
                                
                                <!--brosur-->
                                <div  :class="data.brosur_preview?'bg-cover bg-center':'items-center'" :style="`background-image:url(${data.brosur_preview?data.brosur_preview:''})`" class="h-56 relative lg:h-80 flex justify-center">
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

                    <!--Empty list-->
                    <div x-cloak x-show="!load['sempro.index'] && !semproData?.data?.data?.length">
                        <x-themes.basic.empty-state/>
                    </div>

                    <!--Pagination-->
                    <div x-cloak x-show="semproData?.data?.data?.length"  class="border-t border-gray-300 my-2">
                        <x-themes.basic.pagination :data="'semproData?.data'" :nav="'userNav'"/>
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
        Alpine.data('semproController',(asosiasi)=>({
            routes:{
                "public.seminar-webinar.index":"/api/v1/public/seminar-webinar"
            },
            asosiasi,
            load:Loader(['initial','sempro.index']),
            init()
            {
                this.$nextTick(()=>{
                    this.fetchSempro();                    
                })
            },
            semproData:null,
            page:Page(['sempro','sempro.index']),
            searchKey:'',
            query:Query(['status']),
            resetPage(){
                this.query.reset()
                this.page.init('sempro')
                this.fetchSempro(true)
            },
            search(query){
                this.page.init('sempro')
                this.searchKey=query
                this.fetchSempro()
            },
            filterSemproStatus()
            {
                if(this.query.data.status==''){
                    
                    this.query.remove('status')
                }else{
                    
                    this.query.set('status',this.query.data.status,true)
                } 
                
                this.fetchSempro(true)
            },
            fetchSempro(initial=false)
            {
                if(this.asosiasi!==null)
                {                    
                    let params = new URLSearchParams()
                    
                    params.append('page',this.page.value('sempro'))
                    
                    if(this.searchKey!='')
                    {
                        params.append('search',this.searchKey)
                    }
                    
                    this.query.valued().forEach(e=>{
                        params.append(e.key,e.value) 
                    }) 
                    
                    this.load.init(initial,'sempro.index')
                    api.get(`${this.routes['public.seminar-webinar.index']}/${this.asosiasi.id}?${params}`)
                    .then(Res.statusCode(200,e=>{this.semproData = e                                     
                    }))
                    .finally(()=>this.load.init(initial,'sempro.index'))
                }
            },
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