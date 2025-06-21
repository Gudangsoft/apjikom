<x-themes.basic.dashboard :menu="$menu">
<div x-data="websiteConfiguration" class="main-area">
    <section class="content-dashboard content-nonav">

        <div class="ds-show">
              
            <!--Navigation-->
            <div>
                <!--Mobile-->
                <div class="relative my-4 sm:hidden">
                    <button @click="menuOpen=!menuOpen" @click.outside="menuOpen=false" class="p-2 border border-gray-100 w-full shadow-xs rounded bg-gray-50 flex gap-1 items-center justify-between">
                        <p class="text-gray-600" x-model="activeMenu" x-text="__(availableMenu[activeMenu])"></p>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5 text-gray-600">
                            <path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                        </svg>
                    </button>
                    <div x-cloak x-show="menuOpen" class="absolute z-10 bg-white w-full my-1 rounded-lg shadow border border-gray-100" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
                        <div class="flex flex-col items-start">
                            <template x-for="menu in _o.keys(availableMenu)">
                                <button class="w-full p-2 hover:cursor-pointer hover:bg-gray-200" @click="selectMenu(menu)">
                                    <p class="text-start text-sm" x-text="__(availableMenu[menu])"></p>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>

                <!--Desktop-->
                <div class="hidden sm:flex my-6 divide-x divide-gray-400">
                    <div class="px-2">
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                <path fill-rule="evenodd" d="M9.638 1.093a.75.75 0 0 1 .724 0l2 1.104a.75.75 0 1 1-.724 1.313L10 2.607l-1.638.903a.75.75 0 1 1-.724-1.313l2-1.104ZM5.403 4.287a.75.75 0 0 1-.295 1.019l-.805.444.805.444a.75.75 0 0 1-.724 1.314L3.5 7.02v.73a.75.75 0 0 1-1.5 0v-2a.75.75 0 0 1 .388-.657l1.996-1.1a.75.75 0 0 1 1.019.294Zm9.194 0a.75.75 0 0 1 1.02-.295l1.995 1.101A.75.75 0 0 1 18 5.75v2a.75.75 0 0 1-1.5 0v-.73l-.884.488a.75.75 0 1 1-.724-1.314l.806-.444-.806-.444a.75.75 0 0 1-.295-1.02ZM7.343 8.284a.75.75 0 0 1 1.02-.294L10 8.893l1.638-.903a.75.75 0 1 1 .724 1.313l-1.612.89v1.557a.75.75 0 0 1-1.5 0v-1.557l-1.612-.89a.75.75 0 0 1-.295-1.019ZM2.75 11.5a.75.75 0 0 1 .75.75v1.557l1.608.887a.75.75 0 0 1-.724 1.314l-1.996-1.101A.75.75 0 0 1 2 14.25v-2a.75.75 0 0 1 .75-.75Zm14.5 0a.75.75 0 0 1 .75.75v2a.75.75 0 0 1-.388.657l-1.996 1.1a.75.75 0 1 1-.724-1.313l1.608-.887V12.25a.75.75 0 0 1 .75-.75Zm-7.25 4a.75.75 0 0 1 .75.75v.73l.888-.49a.75.75 0 0 1 .724 1.313l-2 1.104a.75.75 0 0 1-.724 0l-2-1.104a.75.75 0 1 1 .724-1.313l.888.49v-.73a.75.75 0 0 1 .75-.75Z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                      
                    <template x-for="menu in _o.keys(availableMenu)">
                        <button @click="selectMenu(menu)">
                            <p :class="activeMenu==menu&&'font-semibold border-b-2 mx-2 border-gray-400'" class="px-2 hover:cursor-pointer hover:text-gray-900 text-gray-600" x-text="__(availableMenu[menu])"></p>
                        </button>
                    </template>
                </div>
                
            </div>
            
            <!--content-->
            <div class="md:m-8">
                
                <!--Profile-->
                <div x-cloak x-show="panel.is('profile')" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
                    <h2 class="text-xl text-gray-700 md:text-3xl font-semibold" x-text="__('pages.web_profile')"></h2>
                </div>
                
                <!--Banner-->
                <div x-cloak x-show="panel.is('banner')" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >

                    <!--Title-navigation-->
                    <div>
                        <h2 class="text-xl hidden sm:inline text-gray-700 md:text-3xl font-semibold" x-text="__('pages.banner')"></h2>
                        <div class="my-4" x-cloak x-show="actionBanner==''">
                            <button class="button-primary" @click="actionBanner='add'" x-text="___(['add','banner'])"></button>
                        </div>
                    </div>

                    <!--Loading-banner-->
                    <div x-cloak x-show="load['banner.index']">
                        <x-themes.basic.loading-page/>
                    </div>

                    <!--Create|update-->
                    <div x-cloak x-show="!load['banner.index'] && actionBanner" class="my-4" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
                        <!--Form-->
                        <form x-ref="bannerFormRef" class="main-form relative w-full md:w-3xl">

                            <!--Loading-banner-upload-->
                            <div x-cloak x-show="load['banner.upload']">
                                <x-themes.basic.forms.upload-progress :upload="'uploaderBanner'"/>
                            </div>

                            <!--Loadin-banner-update-->
                            <div x-cloak x-show="load['banner.update']">
                                <x-themes.basic.loading-content/>
                            </div>

                            
                            <!--Form-content-->
                            <div class="pb-4">
                                
                                <!--Header-->
                                <div class="form-header flex items-center gap-2">
                                    <div class="bg-gray-100 p-2 rounded-lg text-gray-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                            <path fill-rule="evenodd" d="M1 2.75A.75.75 0 0 1 1.75 2h16.5a.75.75 0 0 1 0 1.5H18v8.75A2.75 2.75 0 0 1 15.25 15h-1.072l.798 3.06a.75.75 0 0 1-1.452.38L13.41 18H6.59l-.114.44a.75.75 0 0 1-1.452-.38L5.823 15H4.75A2.75 2.75 0 0 1 2 12.25V3.5h-.25A.75.75 0 0 1 1 2.75ZM7.373 15l-.391 1.5h6.037l-.392-1.5H7.373Zm7.49-8.931a.75.75 0 0 1-.175 1.046 19.326 19.326 0 0 0-3.398 3.098.75.75 0 0 1-1.097.04L8.5 8.561l-2.22 2.22A.75.75 0 1 1 5.22 9.72l2.75-2.75a.75.75 0 0 1 1.06 0l1.664 1.663a20.786 20.786 0 0 1 3.122-2.74.75.75 0 0 1 1.046.176Z" clip-rule="evenodd" />
                                        </svg>                              
                                    </div>
                                    <div class="flex flex-col">
                                        <h2 class="font-semibold text-base/7 text-gray-600" x-text="___([actionBanner,'pages.banner'])"></h2>
                                    </div>
                                    
                                </div>
                                
                                <!--Form-control-->
                                <div class="form-control">
                                    
                                    <!--Group-1-->
                                    <div class="form-group">
                                        
                                        <!--image-add-->
                                        <div x-cloak x-show="actionBanner=='add'" class="sm:col-span-5" id="image">
                                            <label class="input-label" x-text="__('form.field.banner')+'*'"></label>
                                            <input type="file" hidden @change="imageBannerLoad" x-ref="imageInput">
                                            <div class="max-w-sm">
                                                <img x-cloak x-show="bannerImage" class="object-contain" :src="bannerImagePreview">
                                            </div>
                                            <button x-cloak x-show="!bannerImage" @click.prevent="$refs.imageInput.click()" class="button-primary-indigo">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                                    <path fill-rule="evenodd" d="M15.621 4.379a3 3 0 0 0-4.242 0l-7 7a3 3 0 0 0 4.241 4.243h.001l.497-.5a.75.75 0 0 1 1.064 1.057l-.498.501-.002.002a4.5 4.5 0 0 1-6.364-6.364l7-7a4.5 4.5 0 0 1 6.368 6.36l-3.455 3.553A2.625 2.625 0 1 1 9.52 9.52l3.45-3.451a.75.75 0 1 1 1.061 1.06l-3.45 3.451a1.125 1.125 0 0 0 1.587 1.595l3.454-3.553a3 3 0 0 0 0-4.242Z" clip-rule="evenodd" />
                                                </svg>
                                                <p x-text="__('image')"></p>
                                            </button>
                                        </div>

                                        <!--Image-preview-->
                                        <div x-cloak x-show="actionBanner=='update'" class="sm:col-span-5" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
                                            <div class="w-full">
                                                <img class="object-contain" :src="bannerImagePreview">
                                            </div>
                                        </div>
                                        
                                    </div>

                                    <!--Group-2-->
                                    <div class="form-group">

                                        <div class="flex items-center justify-between sm:col-span-5 border-b border-gray-300 -mx-2 sm:mx-0 p-2 sm:px-0">
                                            <p class="text-gray-600 text-sm font-semibold" x-text="__('description')"></p>
                                            <button x-cloak x-show="selectedBanner?.caption || selectedBanner?.url" :disabled="load['banner.reset']" @click.prevent="removeDescription" class="button-accent-red flex items-center gap-1">
                                                <div x-cloak x-show="load['banner.reset']" class="loading loading-sm loading-spinner"></div>
                                                <p class="text-sm" x-text="__('remove_description')"></p>
                                            </button>
                                        </div>
                                        
                                        <div class="sm:col-span-5">
                                            <label class="input-label" for="caption" x-text="__('form.field.caption')"></label>
                                            <div class="mt-2">
                                                <input x-model="bannerForm.field.caption" type="text" id="caption" class="input">
                                            </div>
                                        </div>

                                        <div class="sm:col-span-5 border p-2 border-gray-300 rounded">

                                            <div>
                                                <p class="text-sm font-semibold text-gray-600" x-text="__('link')"></p>
                                            </div>

                                            <div>
                                                <label class="input-label" for="url" x-text="__('form.field.url')"></label>
                                                <div class="mt-2">
                                                    <input placeholder="https://" x-model="bannerForm.field.url" type="text" id="url" class="input">
                                                </div>
                                            </div>
                                            <div>
                                                <label class="input-label" for="url_text" x-text="__('form.field.url_text')"></label>
                                                <div class="mt-2">
                                                    <input x-model="bannerForm.field.url_text" type="text" id="url_text" class="input">
                                                </div>
                                            </div>
                                        </div>

                                        
                                    </div>
                                    
                                </div>
                                
                                <!--Alert-->
                                <div x-cloak x-show="bannerForm.errorForm">
                                    <x-themes.basic.alert-form :form="'bannerForm.errorForm'"></x-themes.basic.alert-form>
                                </div>
                                
                            </div>
                            
                            <!--Form-navigation-->
                            <div class="form-navigation ">
                                <div class="flex justify-end gap-2">
                                    <button class="button-optional" @click.prevent="resetBannerForm" x-text="__('cancel')"></button>
                                    <button :disabled="!bannerImage" class="button-primary" @click.prevent="uploadAction" x-text="actionBanner=='add'?__('upload'):__('update')"></button>
                                </div>
                            </div>
                            
                        </form>

                    </div>

                    <!--Lists-->
                    <div x-cloak x-show="!load['banner.index']" class="p-2 flex flex-col gap-2" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
                        
                        <h2 class="font-semibold text-lg text-gray-600" x-text="__('list')"></h2>
                        
                        <div>
                            <div class="flex flex-wrap gap-2 relative">
                                <template x-for="banner in bannerData">
                                    <div class="relative">
                                        <div class="w-full xl:w-72 shrink-0 relative">
                                            <img class="object-cover object-center sm:h-full w-full shrink-0" :src="banner.link" alt="">
                                            <div  class="absolute inset-x-0 bottom-0 h-12 backdrop-blur p-2">
                                                <div class="flex items-center gap-1 justify-end overflow-hidden">
                                                    <p  class="text-white text-xs leading-none" x-text="banner.caption"></p>
                                                    <div x-cloak x-show="banner.url" class="shrink-0">
                                                        <a class="button-primary-indigo text-xs! "  :href="banner.url" x-text="banner.url_text"></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!--Actions-->
                                        <div class="absolute bg-white/30 inset-0  flex flex-col">
                                            <div class="flex justify-end">
                                                <button @click="deleteBanner(banner)" class="button-accent-red rounded-none!">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16ZM8.28 7.22a.75.75 0 0 0-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 1 0 1.06 1.06L10 11.06l1.72 1.72a.75.75 0 1 0 1.06-1.06L11.06 10l1.72-1.72a.75.75 0 0 0-1.06-1.06L10 8.94 8.28 7.22Z" clip-rule="evenodd" />
                                                    </svg>                                                      
                                                </button>
                                            </div>
                                            <div class="flex items-center justify-center  flex-grow">
                                                <button @click="editBanner(banner)" class="flex items-center border p-2 gap-1 bg-white button-primary">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4">
                                                        <path d="M13.488 2.513a1.75 1.75 0 0 0-2.475 0L6.75 6.774a2.75 2.75 0 0 0-.596.892l-.848 2.047a.75.75 0 0 0 .98.98l2.047-.848a2.75 2.75 0 0 0 .892-.596l4.261-4.262a1.75 1.75 0 0 0 0-2.474Z" />
                                                        <path d="M4.75 3.5c-.69 0-1.25.56-1.25 1.25v6.5c0 .69.56 1.25 1.25 1.25h6.5c.69 0 1.25-.56 1.25-1.25V9A.75.75 0 0 1 14 9v2.25A2.75 2.75 0 0 1 11.25 14h-6.5A2.75 2.75 0 0 1 2 11.25v-6.5A2.75 2.75 0 0 1 4.75 2H7a.75.75 0 0 1 0 1.5H4.75Z" />
                                                    </svg>
                                                    
                                                    <p x-text="__('edit')"></p>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                                
                            </div>
                        </div>
                        
                    </div>

                </div>
            </div>
        </div>

    </section>

</div>
</x-themes.basic.dashboard>
<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('websiteConfiguration',()=>({
            routes:{
                "admin.banner-asosiasi.index":"/api/admin/banner-asosiasi",
                "admin.banner-asosiasi.store":"/api/admin/banner-asosiasi",
                "admin.banner-asosiasi.update":"/api/admin/banner-asosiasi",
                "admin.banner-asosiasi.destroy":"/api/admin/banner-asosiasi",
                "admin.banner-asosiasi-reset":"/api/admin/banner-asosiasi-reset"
            },
            initVar(key)
            {
                const actions={
                    setDefault:()=>{
                        this.panel.to('profile')
                        this.activeMenu = 'profile'
                    },
                    bannerImage:()=>{
                        this.bannerImage=null;
                        this.bannerImagePreview='';
                        this.actionBanner=''
                    }
                }

                Actionable(actions,key)
            },
            init()
            {
                this.initVar()
                this.selectedAsosiasi = window.location.pathname.split('/').pop()  

                this.fetchBanner()
                this.$watch('activeMenu',e=>{
                    if(e=='banner')
                    {
                        this.fetchBanner()
                    }
                })

            },
            load:Loader(['banner.upload','banner.index','banner.update','banner.delete','banner.reset']),
            bannerForm:FormRequest(['caption','url','url_text']),
            menuOpen:false,
            bannerImage:null,
            bannerImagePreview:'',
            bannerData:[],
            actionBanner:'',
            selectedBanner:null,
            fetchBanner()
            {
                this.load.toggle('banner.index')
                api.get(`${this.routes['admin.banner-asosiasi.index']}/${this.selectedAsosiasi}`)
                    .then(Res.statusCode(200,e=>this.bannerData=e.data['message']))
                    .finally(()=>this.load.toggle('banner.index'))
            },
            uploadAction()
            {
                if(this.actionBanner=='add')
                {
                    this.uploadBanner()
                }

                if(this.actionBanner == 'update')
                {
                    this.updateBanner()
                }
            },
            updateBanner()
            {

                this.bannerForm.bind(this.$refs.bannerFormRef)

                const schema = this.bannerSchema()
                
                this.bannerForm.bindSchema(schema)
                
                this.bannerForm.execute()
                .then (data=>{
                    
                    this.load.toggle('banner.update')  
                    
                    api.put(`${this.routes['admin.banner-asosiasi.update']}/${this.selectedBanner.id}`,data)
                    .then(Res.statusCode(204,(e)=>{
                        this.resetBannerForm()
                        this.fetchBanner()
                        notif.success(__('action_success')) 
                    }))
                    .finally(()=>this.load.toggle('banner.update'))
                })
            },
            deleteBanner(banner)
            {
            
                prompter.show('delete')
                    .then(e=>{
                        if(e)
                        {
                            api.delete(`${this.routes['admin.banner-asosiasi.destroy']}/${banner.id}`)
                                .then(Res.statusCode(204,()=>{
                                    this.resetBannerForm()
                                    this.fetchBanner()
                                    notif.success(__('delete_success'))
                                }))
                                .finally(()=>prompter.close())
                        }
                    })
                

            },
            editBanner(banner)
            {
                this.selectedBanner = banner
                this.actionBanner='update'
                this.bannerImage = banner.link
                this.bannerForm.field.caption = banner.caption
                this.bannerForm.field.url = banner.url
                this.bannerForm.field.url_text = banner.url_text
                this.bannerImagePreview = banner.link

                this.$refs.bannerFormRef.scrollIntoView({behavior:'smooth'})

            },
            removeDescription()
            {
                this.load.toggle('banner.reset')

                api.get(`${this.routes['admin.banner-asosiasi-reset']}/${this.selectedBanner.id}`)
                    .then(Res.statusCode(204,()=>{
                        this.resetBannerForm()
                        this.fetchBanner()
                        notif.success(__('action_success'))
                    }))
                    .finally(()=>this.load.toggle('banner.reset'))
            },
            bannerSchema()
            {
                return schema = z.object({
                    'caption':savedSchema.defaultString.optional(),
                    'url':z.string().url().optional(),
                    'url_text':savedSchema.defaultString.optional()
                }).strict().superRefine((data, ctx) => {
                    const hasUrl = !!data.url;
                    const hasUrlText = !!data.url_text;
                    
                    if (hasUrl !== hasUrlText) {
                        if (!hasUrl) {
                            ctx.addIssue({
                                code: z.ZodIssueCode.custom,
                                path: ['url'],
                                message: `${__('form.field.url')} is required when ${__('form.field.url_text')} is provided`,
                            });
                        }
                        if (!hasUrlText) {
                            ctx.addIssue({
                                code: z.ZodIssueCode.custom,
                                path: ['url_text'],
                                message: `${__('form.field.url_text')} is required when ${__('form.field.url')} is provided`,
                            });
                        }
                    }

                });
            },
            resetBannerForm()
            {
                this.initVar(['bannerImage'])
                this.bannerForm.reset()
            },
            uploaderBanner:uploadInit(),
            imageBannerLoad(el)
            {
                
                file = el.target.files[0]

                const schema =cz.createImageSchema(1400,800);

                schema.safeParseAsync({image:file})
                .then((result)=>{
    
                    const {success,data} =result
    
                    if(!success){
                        
                        return this.bannerForm.checkResponse(result.error.flatten().fieldErrors)
                    }
                    
                    this.bannerForm.errorForm = null;
    
                    this.bannerImagePreview=URL.createObjectURL(file);
    
                    this.bannerImage = file;
                })

            },
            uploadBanner()
            {
                if(this.bannerImage==null)return

                this.bannerForm.bind(this.$refs.bannerFormRef)

                const schema = this.bannerSchema()

                this.bannerForm.bindSchema(schema)

                this.bannerForm.execute()
                .then (data=>{

                    this.load.toggle('banner.upload')  
                    
                    data.append('image',this.bannerImage);

                    api.post(`${this.routes['admin.banner-asosiasi.store']}/${this.selectedAsosiasi}`,data,{
                        headers:{
                            'Content-Type': 'multipart/form-data'
                        },
                        onUploadProgress:e=>this.uploaderBanner.percentage(e),
                        signal:this.uploaderBanner.signal()
                    })
                    .then(Res.statusCode(201,(e)=>{
                        this.resetBannerForm()
                        this.fetchBanner()
                        notif.success(__('action_success')) 
                    }))
                    .catch(e=>{
                        if(axios.isCancel(e))
                        {
                            this.uploaderBanner.init()                        
                        }                      
                    })
                    .finally(()=>this.load.toggle('banner.upload'))
                    })


            },
            selectedAsosiasi:null,
            selectMenu(menu)
            {
                this.menuOpen = false
                this.activeMenu=menu
                this.panel.to(menu)
            },
            activeMenu:'',
            availableMenu:{
                "profile":"pages.web_profile",
                "banner":"pages.banner",
            },
            panel:Panels
        }))
    })
</script>