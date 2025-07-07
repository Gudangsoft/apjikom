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

        <!--Dialogs-->
        <div>            
            <!--Create-->
            <template x-teleport="#dialog-content">
                <div x-show="dialogs.content=='uploadAbsensi'"  x-trap.noscroll="dialogs.content=='uploadAbsensi'" class="relative bg-white rounded-lg max-w-xl">
                    
                    <!--Loading-uploadAbsensiAction--> 
                    <div x-cloak x-show="load.uploadAbsensiAction"><x-themes.basic.loading-content/></div>

                    <form x-ref="uploadAbsensiRef" class="min-w-xs sm:min-w-sm">
                        <!--Form-content-->
                        <div>
                            
                            <!--Header-->
                            <div class="form-header flex gap-1 items-center">
                                <div class="p-2 rounded bg-gray-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6 text-gray-600">
                                        <path d="M12 9a3.75 3.75 0 1 0 0 7.5A3.75 3.75 0 0 0 12 9Z" />
                                        <path fill-rule="evenodd" d="M9.344 3.071a49.52 49.52 0 0 1 5.312 0c.967.052 1.83.585 2.332 1.39l.821 1.317c.24.383.645.643 1.11.71.386.054.77.113 1.152.177 1.432.239 2.429 1.493 2.429 2.909V18a3 3 0 0 1-3 3h-15a3 3 0 0 1-3-3V9.574c0-1.416.997-2.67 2.429-2.909.382-.064.766-.123 1.151-.178a1.56 1.56 0 0 0 1.11-.71l.822-1.315a2.942 2.942 0 0 1 2.332-1.39ZM6.75 12.75a5.25 5.25 0 1 1 10.5 0 5.25 5.25 0 0 1-10.5 0Zm12-1.5a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Z" clip-rule="evenodd" />
                                      </svg>
                                      
                                    
                                </div>
                                <div class="max-w-xs">
                                    <h2 class="text-base/7 font-semibold text-gray-600" x-text="__('absensi.title')"></h2>
                                    <p class="leading-4 text-sm/3  text-gray-400" x-text="__('absensi.subtitle')"></p>
                                </div>
                            </div>
                            
                            <!--Form-control-->
                            <div class="form-control my-2 sm:mx-8">
                                <div class="sm:col-span-5" id="image">
                                    <label class="input-label" x-text="__('upload')+'*'"></label>
                                    <input type="file" hidden @change="documentAbsensiAction" x-ref="documentAbsensi">
                                    <div class="max-w-sm">
                                        <img x-cloak x-show="documents" class="object-contain" :src="documentPreview">
                                    </div>
                                    <button x-cloak x-show="!documents" @click.prevent="$refs.documentAbsensi.click()" class="button-primary-indigo">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                            <path fill-rule="evenodd" d="M15.621 4.379a3 3 0 0 0-4.242 0l-7 7a3 3 0 0 0 4.241 4.243h.001l.497-.5a.75.75 0 0 1 1.064 1.057l-.498.501-.002.002a4.5 4.5 0 0 1-6.364-6.364l7-7a4.5 4.5 0 0 1 6.368 6.36l-3.455 3.553A2.625 2.625 0 1 1 9.52 9.52l3.45-3.451a.75.75 0 1 1 1.061 1.06l-3.45 3.451a1.125 1.125 0 0 0 1.587 1.595l3.454-3.553a3 3 0 0 0 0-4.242Z" clip-rule="evenodd" />
                                        </svg>
                                        <p x-text="__('image')"></p>
                                    </button>
                                </div>
                            </div>
                            
                            <!--Alert-->
                            <div x-cloak x-show="forms.errorForm">
                                <x-themes.basic.alert-form/>
                            </div>
                            
                        </div>

                        <!--Navigation-->
                        <div class="form-navigation flex items-center justify-end gap-x-6">
                            <button class="button-optional" @click.prevent="cancelUploadDialog" x-text="__('cancel')"></button>
                            <button  @click.prevent="uploadAbsensiNow" type="submit"  class="button-primary">
                                <p  x-text="__('save')"></p>
                            </button>
                        </div>

                    </form>
                    
                </div>
            </template>
            
        </div>
        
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
                        <div class="flex flex-col divide-y -mx-2 divide-gray-200 gap-2 p-6 border border-gray-200 rounded-md" x-cloak x-show="dataSertifikat?.data">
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

                                        <!--Absensi-->
                                        <div x-cloak x-show="data?.absensi_image" class="px-4 sm:px-10">
                                            <div class="w-32 h-32 border border-gray-300 p-1 rounded-lg  flex items-center justify-center">
                                                <img @click="magnify(data?.absensi_image)" :src="data?.absensi_image" class="max-h-full max-w-full object-contain hover:cursor-zoom-in">
                                            </div>
                                            <div class="flex gap-2 my-1 items-center">
                                                <div class="circle"></div>
                                                <div>
                                                    <span class="font-semibold text-sm text-gray-500" x-text="___(['upload','attendance'])"></span>
                                                    <span class="text-sm text-gray-400" x-text="data?.absent"></span>
                                                </div>

                                            </div>
                                        </div>
                                        
                                    </div>
                                    
                                    <div class="flex justify-end">
                                        <div class="flex items-center justify-center max-w-full gap-2">

                                            <button x-cloak x-show="!data?.absensi_image" :disabled="!data?.sempro?.absensi_manual" @click="showUploadDialog(true,data?.sempro?.id)" class="button-primary-indigo p-1! sm:px-3! sm:py-2.5!">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                                    <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12Zm13.36-1.814a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd" />
                                                </svg>

                                                <p x-text="__('attendance')"></p>
                                            </button>
                                            <button :disabled="!!!data?.sempro?.cetak_sertifikat||load.printSertifikatAction && selectedSempro==data?.sempro_id || ( data?.sempro?.absensi && !data?.absen_at )" @click="printSertifikat(data)" class="button-primary p-1!  sm:px-3! sm:py-2.5!">
                                                <div x-cloak x-show="load.printSertifikatAction && selectedSempro == data?.sempro_id" class="loading loading-spinner loading-sm"></div>
                                                <svg x-cloak x-show="!load.printSertifikatAction || selectedSempro != data?.sempro_id" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                                </svg>
                                                <p class="whitespace-nowrap" x-text="___(['download','certificate'])"></p>                                      
                                            </button>
                                        </div>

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
                "account.sempro-sertifikat":"/api/v1/account/sempro-sertifikat",
                "account.sempro-absen-image":"/api/v1/account/sempro-absen-image"
            },
            initVar(key)
            {
                const actions = {
                    resetUpload:()=>{
                        this.documents=null
                        this.documentPreview=''
                        this.forms.reset()
                        this.$refs.uploadAbsensiRef.reset();
                    }
                }

                Actionable(actions,key)
            },
            init()
            {
                this.$nextTick(()=>{
                    this.initVar();
                })
                this.fetchSertifikat(true)
            },
            searchKey:'',
            search(query)
            {
                this.searchKey = query
                this.fetchSertifikat(true)
            },
            forms:FormRequest(['image']),
            documents:null,
            documentPreview:'',
            dataSertifikat:null,
            selectedSempro:null,
            documentAbsensiAction(el)
            {                
                file = el.target.files[0]

                const schema =z.object({
                    image:savedSchema.imageSchema
                })
                .strict();

                const result = schema.safeParse({image:file})

                const {success,data} =result

                if(!success){
                    
                    return this.forms.checkResponse(result.error.flatten().fieldErrors)
                }
                
                this.forms.error = null;

                this.documentPreview=URL.createObjectURL(file);

                this.documents = file;
            },
            uploadAbsensiNow()
            {
                this.forms.bind(this.$refs.uploadAbsensiRef)

                const schema = z.object({
                    image:savedSchema.imageSchema
                })
                .strict();

                this.forms.field.image = this.documents;

                this.forms.bindSchema(schema);

                this.forms.execute()
                .then(data=>{ 
                    
                    this.load.toggle('uploadAbsensiAction')
                    api.post(`${this.routes['account.sempro-absen-image']}/${this.selectedSempro}`,data,{
                        headers:{
                        'Content-Type': 'multipart/form-data'
                        }
                    })
                    .then(Res.statusCode(201,()=>{
                        this.fetchSertifikat(true)
                        this.cancelUploadDialog()
                    }))
                    .finally(()=>this.load.toggle('uploadAbsensiAction'))  
                })
            },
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
            dialogs:{
                content:'',
            },
            showUploadDialog(show=false,id=null)
            {
                this.selectedSempro = id
                this.dialogs.content=show?'uploadAbsensi':''
                dialog.toggle()
            },
            cancelUploadDialog()
            {
                this.initVar(['resetUpload'])
                this.showUploadDialog()
            },
            printSertifikat(data)
            {
                
                this.selectedSempro = data.sempro_id
                this.load.toggle('printSertifikatAction')
                api.get(`${this.routes['account.sempro-sertifikat']}/${data.sempro_id}`,{
                    responseType:'blob'
                })
                .then(e=>{
                    const status = {
                        200:()=>{
                            const blob = new Blob([e.data])
                            const link = document.createElement('a')
                            link.href=URL.createObjectURL(blob)
                            link.download='sertifikat.pdf'
                            link.click();  
                        },
                        202:()=>{                            
                            notif.alert(__('certificate_not_render'))
                        }
                    }

                    try{
                        status[e.status]()
                    }catch(e){}
                })
                .finally(()=>this.load.toggle('printSertifikatAction'))
            },
            panel:Panels,
            page:Page(['sertifikat']),
            load:Loader(['initial','sertifikatLoading','printSertifikatAction','uploadAbsensiAction']),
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