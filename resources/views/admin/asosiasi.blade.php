<x-themes.basic.dashboard :menu="$menu">
<div x-data="asosiasi">

    <!--Main Navigation-->
    <nav class="flex gap-3">
        <a href="#" class="button-primary" x-cloak x-show="views=='show'" @click.prevent="switchView('add')" >
            
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 text-gray-500">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            
            <p x-text="__('add')+' '+__('asosiasi')"></p>
        </a>
    </nav>

    <!--Content-dashboard-->
    <section :class="[!load.initial && 'content-dashboard',(views == 'add' || views == 'update') && 'p-0! sm:p-6!']" >

        <!--Loading-asosiasi.index-->

        <div x-cloak x-show="load.initial"><x-themes.basic.loading-page/></div>

        <!--List-asosiasi-->
        <div x-cloak x-show="views=='show'">
            <div>
                <!--Empty-list-->
                <div x-cloak x-show="!dataAsosiasi?.data.length && !load['asosiasi.index']">
                    <x-themes.basic.empty-state/>
                </div>
                
                <!--Lists-asosiasi-->
                <div x-cloak x-show="dataAsosiasi!=null" class="flex flex-col w-full gap-2 my-4">
                    <template x-for="data in dataAsosiasi?.data">
                        <div class="border p-4">
                            <p x-text="data.kode"></p>
                            <p x-text="data.nama"></p>
                            <p x-text="data.pemilik"></p>
                            <p x-text="data.kontak"></p>
                            <div class="flex gap-2 border w-fit">
                                <p>tipe</p>
                                <p x-text="data.tipe_asosiasi.nama"></p>
                            </div>
                            <div class="flex gap-2 border w-fit">
                                <p>status</p>
                                <p x-text="data.status"></p>
                            </div>
                            <button @click="actionEditAsosiasi(data)">Edit</button>
                        </div>
                    </template>
                </div>

            </div>
        </div>

        <!--Create||Update-->
        <div x-cloak x-show="views=='add'||views=='update'">

            <!--Form-->
            <form x-ref="asosiasiCreateForm" class="lg:border lg:border-gray-300 lg:rounded-lg relative">

                <!--Loading-actionAsosiasi-->

                <div  x-cloak x-show="load['actionAsosiasi']">
                    <x-themes.basic.loading-content/>
                </div>

                <!--Form-content-->
                <div>        
                    <!--Header-->
                    <div class="form-header flex items-center gap-2">
                        <div class="bg-gray-100 p-2 rounded-lg text-gray-600">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z" />
                            </svg>
                        </div>
                        <div class="flex flex-col">
                            <h2 class="font-semibold text-base/7 text-gray-600" x-text="__('add')+' '+__('asosiasi')"></h2>
                            <p class="text-xs text-gray-400" x-text="editAsosiasi?.kode || __(editAsosiasi?.kode) "></p>
                        </div>

                    </div>
                    
                    <!--Form-control-->
                    <div class="form-control">
                        
                        <div class="sm:col-span-5 grid grid-cols-1 sm:grid-cols-5 gap-6 relative">

                            <!--Locked-form-->
                            <div x-data="{open:true}" x-cloak x-show="views=='update' && open" class="absolute w-full h-full bg-gray-300/10 rounded-lg flex items-start justify-end">
                                <button @click.prevent="open=false"  class="p-2 text-gray-700 bg-gray-200 hover:cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                        <path d="M21.731 2.269a2.625 2.625 0 0 0-3.712 0l-1.157 1.157 3.712 3.712 1.157-1.157a2.625 2.625 0 0 0 0-3.712ZM19.513 8.199l-3.712-3.712-8.4 8.4a5.25 5.25 0 0 0-1.32 2.214l-.8 2.685a.75.75 0 0 0 .933.933l2.685-.8a5.25 5.25 0 0 0 2.214-1.32l8.4-8.4Z" />
                                        <path d="M5.25 5.25a3 3 0 0 0-3 3v10.5a3 3 0 0 0 3 3h10.5a3 3 0 0 0 3-3V13.5a.75.75 0 0 0-1.5 0v5.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5V8.25a1.5 1.5 0 0 1 1.5-1.5h5.25a.75.75 0 0 0 0-1.5H5.25Z" />
                                    </svg>
                                </button>
                            </div>

                            <div class="sm:col-span-5 lg:col-span-2">
                                <label for="nama" x-text="__('form.field.nama')+'*'"></label>
                                <div class="mt-2">
                                    <input x-model="asosiasiForms.field.nama" type="text" id="nama" class="input">
                                </div>
                            </div>

                            <div class="sm:col-span-5 lg:col-span-2">
                                <label for="pemilik" x-text="__('form.field.pemilik')+'*'"></label>
                                <div class="mt-2">
                                    <input x-model="asosiasiForms.field.pemilik" type="text" id="pemilik" class="input">
                                </div>
                            </div>

                            <div class="sm:col-span-5 lg:col-span-2">
                                <label for="narahubung" x-text="__('form.field.narahubung')"></label>
                                <div class="mt-2">
                                    <input x-model="asosiasiForms.field.narahubung" type="text" id="narahubung" class="input">
                                </div>
                            </div>

                            <div class="sm:col-span-5 lg:col-span-2">         
                                <label for="kontak" x-text="__('form.field.kontak')+'*'"></label>
                                <div class="mt-2">
                                    <input x-model="asosiasiForms.field.kontak" type="text" id="kontak" class="input">
                                </div>
                            </div>

                            <div class="sm:col-span-5 lg:col-span-2">         
                                <label for="tipe_asosiasi" x-text="__('form.field.tipe_asosiasi')+'*'"></label>
                                <div class="mt-2">
                                    <select class="input" x-model="asosiasiForms.field.tipe_asosiasi" id="tipe_asosiasi">
                                        <option></option>
                                        <template x-for="asosiasi in tipeAsosiasi">
                                            <option :value="asosiasi.id" x-text="asosiasi.nama"></option>
                                        </template>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="sm:col-span-5 lg:col-span-2">         
                                <label for="website" x-text="__('form.field.website')"></label>
                                <div class="mt-2">
                                    <input x-model="asosiasiForms.field.website" type="text" id="website" class="input">
                                </div>
                            </div>

                        </div>

                        <div class="sm:col-span-5" x-cloak x-show="views=='update'">
                            <label for="deskripsi" x-text="__('form.field.deskripsi')+' '+__('asosiasi')"></label>
                            <x-themes.basic.text-editor/>
                        </div>
                        
                        
                    </div>
                    
                    <!--Alert-->
                    <div x-cloak x-show="asosiasiForms.errorForm">
                        <x-themes.basic.alert-form :form="'asosiasiForms.errorForm'"></x-themes.basic.alert-form>
                    </div>
                    
                </div>

                <!--Form-Navigation-->
                <div class="form-navigation flex items-center justify-end gap-x-6 ">
                    <button class="button-optional" @click.prevent="cancelAdd" x-text="__('cancel')"></button>
                    <input @click.prevent="actionCall" type="submit" :value="__(views)" class="button-primary">
                </div>

            </form>

        </div>
    </section>

</div>
</x-themes.basic.dashboard>
<script>
document.addEventListener('alpine:init',()=>{
        Alpine.data('asosiasi',()=>({
            routes:{
                "admin.asosiasi-tipe":"/api/admin/asosiasi-tipe",
                "admin.asosiasi.store":"/api/admin/asosiasi",
                "admin.asosiasi.index":"/api/admin/asosiasi",
                "admin.asosiasi-image":"/api/admin/asosiasi-image",
                "admin.libraries.index":"/api/admin/libraries",
                "admin.asosiasi-image-copy":"/api/admin/asosiasi-image-copy",
                "admin.asosiasi.update":"/api/admin/asosiasi"
            },
            initVar(key)
            {
                const actions = {}

                Actionable(actions,key)
            },
            init()
            {                               
                this.initVar();
                this.fetchTipeAsosiasi();
                this.fetchAsosiasi(true);
            },
            views:'show',
            tipeAsosiasi:null,
            dataAsosiasi:null,
            editAsosiasi:null,
            deskripsiEditor:'',
            asosiasiForms:FormRequest(['nama','pemilik','narahubung','kontak','tipe_asosiasi','website','deskripsi']),
            load:Loader(['asosiasi.index','actionAsosiasi']),
            fetchTipeAsosiasi()
            {
                api.get(this.routes['admin.asosiasi-tipe'])
                .then(Res.statusCode(200,f=>this.tipeAsosiasi=f.data.data))
            },
            fetchAsosiasi(initial=false)
            {
                this.load.init(initial,'asosiasi.index')

                api.get(this.routes['admin.asosiasi.index'])
                .then(Res.statusCode(200,data=>{
                    this.dataAsosiasi = data.data
                }))
                .finally(()=>this.load.init(initial,'asosiasi.index'))
            },
            addAsosiasi()
            {
                this.asosiasiForms.bind(this.$refs.asosiasiCreateForm)

                const schema = z.object({
                    'nama':savedSchema.defaultString.refine(..._o.values(cz.alphaSpaces)),
                    'pemilik':savedSchema.defaultString.refine(..._o.values(cz.fullNameTitle)),
                    'narahubung':savedSchema.defaultString.optional(),
                    'kontak':savedSchema.defaultString,
                    'tipe_asosiasi':savedSchema.defaultString,
                    'website':savedSchema.defaultString.optional(),
                    'deskripsi':savedSchema.markdownSchema.optional()
                }).strict();

                this.asosiasiForms.bindSchema(schema)

                this.asosiasiForms.execute()
                .then(data=>{

                    this.load.toggle('actionAsosiasi')

                    api.post(this.routes['admin.asosiasi.store'],data)
                    .then(Res.statusCode(202,(data)=>{
                        this.actionEditAsosiasi(data.data['message'])
                        notification('',__('created_success',{name:__('asosiasi')}))
                        this.fetchAsosiasi()
                    }))   
                    .finally(this.load.toggle('actionAsosiasi'))                 
                })
            },
            actionEditAsosiasi(data)
            {
                this.switchView('update')       
                this.editAsosiasi = data   
                this.syncToForm(data)      
            },
            syncToForm(data)
            {
                _o.keys(this.asosiasiForms.field).map(e=>{

                    this.asosiasiForms.field[e]= (e=='tipe_asosiasi') ? data[e]['id'] || data[e] : data[e]

                })                    

                if(data['deskripsi'])
                {                                
                    return this.$store.textEditor.value = data['deskripsi']
                }

            },
            updateAsosiasi()
            {
                this.asosiasiForms.bind(this.$refs.asosiasiCreateForm)

                const schema = z.object({
                    'nama':savedSchema.defaultString.refine(..._o.values(cz.alphaSpaces)),
                    'pemilik':savedSchema.defaultString.refine(..._o.values(cz.fullNameTitle)),
                    'narahubung':savedSchema.defaultString.optional(),
                    'kontak':savedSchema.defaultString,
                    'tipe_asosiasi':savedSchema.defaultString,
                    'website':savedSchema.defaultString.optional(),
                    'deskripsi':savedSchema.markdownSchema.optional()
                }).strict();

                this.asosiasiForms.bindSchema(schema)

                this.asosiasiForms.field.deskripsi=this.$store.textEditor.easyMDE.value()
            
                this.asosiasiForms.execute()
                .then(data=>{

                    this.load.toggle('actionAsosiasi')

                    api.put(this.routes['admin.asosiasi.update']+`/${this.editAsosiasi.id}`,data)
                    .then(Res.statusCode(204,(data)=>{
                        notification('',__('updated_data'))
                        this.$store.textEditor.reset()
                        this.cancelAdd()
                        this.fetchAsosiasi()
                    }))   
                    .finally(this.load.toggle('actionAsosiasi'))                 
                    })
                
            },
            actionCall()
            {
                if(this.views=='add')
                {
                    this.addAsosiasi()
                    this.$store.textEditor.reset()
                }

                if(this.views=='update')
                {
                    this.updateAsosiasi()
                }

            },
            switchView(view)
            {
                this.views = view
            },
            cancelAdd()
            {
                this.switchView('show')
                this.editAsosiasi = null
                this.asosiasiForms.reset()
                this.$store.textEditor.reset()
            }
        }))
    })
</script>