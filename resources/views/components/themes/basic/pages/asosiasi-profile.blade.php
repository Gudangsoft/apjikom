<div x-data="asosiasiProfile">
    
    <div x-cloak x-show="load.initial">
        <x-themes.basic.loading-page/>
    </div>

    <div x-cloak x-show="!load.initial" class="flex flex-col gap-2">

        <!--Profile-->
        <div class="relative max-w-md">

            <!--Loading-action-profile-->
            <div x-cloak x-show="load['update.profile'] || load['reset.profile']">
                <x-themes.basic.loading-content/>
            </div>

            <!--Title-->
            <div class="flex justify-between rounded p-2 bg-gray-50 gap-1 max-w-md">
                <div class="flex gap-2 items-start">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                    </svg>                  
                    <h2 class="font-semibold text-gray-600" x-text="__('profiles')"></h2>
                </div>
                <div>
                    <button @click="resetProfile" class="button-accent-red text-xs! flex gap-1" >
                        <p x-text="__('reset')"></p>
                    </button>
                </div>
            </div>

            <!--Content-->
            <div class="max-w-md">

                <form x-ref="formProfileRef" class="flex flex-col gap-y-2 my-2">

                    
                    <!--Status-->
                    <div class="flex flex-col gap-2">
                        <div class="max-w-md">
                            <p class="font-semibold text-sm text-gray-600" x-text="__('form.field.address')"></p>
                        </div>
                        
                        <div class="flex max-w-md">
                            <textarea class="input h-32" x-model="formProfile.field.address" id="address"></textarea>
                        </div>
                        
                    </div>

                    <!--maps-->
                    <div class="flex flex-col gap-2">
                        <div class="max-w-md">
                            <p class="font-semibold text-sm text-gray-600" x-text="__('form.field.maps')"></p>
                            <p class="label-caption">Embed Google maps &lt;iframe&gt;...&lt;/iframe&gt;</p>
                        </div>
                        
                        <div class="flex  max-w-md">
                            <input type="text" class="input" x-model="formProfile.field.maps" id="maps">
                        </div>
                        
                    </div>

                    <!--email_asosiasi-->
                    <div class="flex flex-col gap-2">
                        <div class="max-w-md">
                            <p class="font-semibold text-sm text-gray-600" x-text="__('form.field.email_asosiasi')"></p>
                            <label class="label-caption">info@company.or.id</label>
                        </div>
                        
                        <div class="flex  max-w-md">
                            <input type="text" class="input" x-model="formProfile.field.email_asosiasi" id="email_asosiasi">
                        </div>
                        
                    </div>
                    
                    <!--work_hour-->
                    <div class="flex flex-col gap-2">
                        <div class="max-w-md">
                            <p class="font-semibold text-sm text-gray-600" x-text="__('form.field.work_hour')"></p>
                            <label class="label-caption flex flex-col leading-tight">
                                <span>Example</span>
                                <span>Monday - Saturday</span>
                                <span>08:00 - 17:00</span>
                            </label>
                        </div>
                        
                        <div class="flex max-w-md">
                            <textarea class="input h-32" x-model="formProfile.field.work_hour" id="work_hour" placeholder=""></textarea>
                        </div>
                        
                    </div>
                    
                </form>

                <div>
                    <button @click.prevent="saveProfile" class="button-primary-indigo" x-text="__('save')"></button>
                </div>

            </div>
        </div>

        <!--Socmed-->
        <div class="relative max-w-md">

            <!--Loading-action-socmed-->
            <div x-cloak x-show="load['update.socmed'] || load['reset.socmed']">
                <x-themes.basic.loading-content/>
            </div>

            <!--Title-->
            <div class="flex justify-between rounded p-2 bg-gray-50 gap-1 max-w-md">
                <div class="flex gap-2 items-start">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Zm0 0c0 1.657 1.007 3 2.25 3S21 13.657 21 12a9 9 0 1 0-2.636 6.364M16.5 12V8.25" />
                      </svg>                                      
                    <h2 class="font-semibold text-gray-600" x-text="__('socmed')"></h2>
                </div>
                <div>
                    <button @click="resetSocmed" class="button-accent-red text-xs!" x-text="__('reset')"></button>
                </div>
            </div>

            <!--Content-->
            <div>

                <form x-ref="formSocmedRef">
                    
                    <template x-for="socmed in _o.keys(formSocmed.field)">
                        <div class="flex flex-col gap-2 my-2">
                            
                            <div class="max-w-md">
                                <p class="font-semibold text-sm text-gray-600" x-text="Str.capitalize(socmed)"></p>
                            </div>
                            
                            <div class="flex  max-w-md">
                                <input type="text" class="input" x-model="formSocmed.field[socmed]" placeholder="https://" :id="socmed">
                            </div>
                            
                        </div>
                    </template>
                    
                    <!--Alert-->
                    <div x-cloak x-show="formSocmed.errorForm">
                        <x-themes.basic.alert-form :form="'formSocmed.errorForm'"></x-themes.basic.alert-form>
                    </div>

                </form>


                <div>
                    <button @click.prevent="saveSocmed" class="button-primary-indigo" x-text="__('save')"></button>
                </div>

            </div>

        </div>

    </div>
</div>
<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('asosiasiProfile',()=>({
            routes:{
                "admin.web-asosiasi.index":"/api/admin/web-asosiasi",
                "admin.web-asosiasi-profile.update":"/api/admin/web-asosiasi-profile",
                "admin.web-asosiasi-profile.destroy":"/api/admin/web-asosiasi-profile",
                "admin.web-asosiasi-socmed.destroy":"/api/admin/web-asosiasi-socmed",
                "admin.web-asosiasi-socmed.update":"/api/admin/web-asosiasi-socmed"
            },
            init()
            {
                this.fetchWebAsosiasiConfiguration(true)
            },
            formProfile:FormRequest(['address','email_asosiasi','maps','work_hour']),
            formSocmed:FormRequest(['facebook','instagram','twitter','linkedin','youtube']),
            load:Loader(['initial','webAsosiasi','update.profile','reset.profile','update.socmed','reset.socmed']),
            fetchWebAsosiasiConfiguration(initial=false)
            {
                this.load.init(initial,'webAsosiasi')
                
                api.get(`${this.routes['admin.web-asosiasi.index']}/${this.selectedAsosiasi}`)
                    .then(Res.statusCode(200,data=>{
                        if(data.data['message'])
                        {
                            this.syncForm(data.data['message'])
                        }
                    }))
                    .finally(()=>this.load.init(initial,'webAsosiasi'))

            },
            resetProfile()
            {
                this.load.toggle('reset.profile')
                
                api.delete(`${this.routes['admin.web-asosiasi-profile.destroy']}/${this.selectedAsosiasi}`)
                .then(Res.statusCode(204,()=>{
                    this.formProfile.reset()
                    this.fetchWebAsosiasiConfiguration(false)
                }))
                .finally(()=>this.load.toggle('reset.profile'))
            },
            resetSocmed()
            {
                this.load.toggle('reset.socmed')

                api.delete(`${this.routes['admin.web-asosiasi-socmed.destroy']}/${this.selectedAsosiasi}`)
                    .then(Res.statusCode(204,()=>{
                        this.formSocmed.reset()
                        this.fetchWebAsosiasiConfiguration(false)
                    }))
                    .finally(()=>this.load.toggle('reset.socmed'))
            },
            syncForm(data)
            {
                for(profile of _o.keys(this.formProfile.field))
                {
                    this.formProfile.field[profile] = data[profile]                    
                }

                if(data.socmed)
                {
                    const socmedData = JSON.parse(data.socmed)

                    for(socmed of _o.keys(socmedData.socmed))
                    {                        
                        this.formSocmed.field[socmed] = socmedData.socmed[socmed]
                    }
                    
                }
                    
            },
            saveSocmed()
            {
                this.formSocmed.bind(this.$refs.formSocmedRef)

                const schema = z.object({
                    facebook:z.string().url().optional(),
                    instagram:z.string().url().optional(),
                    twitter:z.string().url().optional(),
                    linkedin:z.string().url().optional(),
                    youtube:z.string().url().optional()
                }).strict()

                this.formSocmed.bindSchema(schema)

                this.formSocmed.execute()
                    .then(data=>{

                        if(data.entries().next().done)
                        {
                            return notif.warning('Silahkan isi field')
                        }

                        const socmedData = {
                            socmed:{}
                        }

                        for(const pair of data.entries()) 
                        {
                            socmedData.socmed[pair[0]]=pair[1]   
                        }                                               
                        
                        this.load.toggle('update.socmed')

                        api.put(`${this.routes['admin.web-asosiasi-socmed.update']}/${this.selectedAsosiasi}`,socmedData)
                        .then(Res.statusCode(204,()=>{
                            this.fetchWebAsosiasiConfiguration(false)
                            notif.success(__('action_success'))
                        }))
                        .finally(()=>this.load.toggle('update.socmed'))
                })
            },
            saveProfile()
            {
                this.formProfile.bind(this.$refs.formProfileRef)

                const schema = z.object({
                    address:savedSchema.defaultString.optional(),
                    maps:z.string().optional(),
                    email_asosiasi:savedSchema.defaultString.optional(),
                    work_hour:savedSchema.defaultString.optional()
                }).strict()

                this.formProfile.bindSchema(schema)
            
                this.formProfile.execute()
                    .then(data=>{
                        if(data.entries().next().done)
                        {
                            return notif.warning('Silahkan isi field')
                        }

                        this.load.toggle('update.profile')

                        api.put(`${this.routes['admin.web-asosiasi-profile.update']}/${this.selectedAsosiasi}`,data)
                            .then(Res.statusCode(204,()=>{
                                this.fetchWebAsosiasiConfiguration(false)
                                notif.success(__('action_success'))
                            }))
                            .finally(()=>this.load.toggle('update.profile'))
                    })
                
            }

        }))
    })
</script>