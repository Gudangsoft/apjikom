@push('styles')
    <link rel="stylesheet" href="{{asset('assets/css/easymde.min.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/font-awesome.min.css')}}">
@endpush

@push('scripts')
    <script src="{{asset('assets/js/easymde.min.js')}}"></script>
@endpush
<x-themes.basic.dashboard :menu="$menu">
<div x-data="asosiasi">

    <!--Dialogs-->
    <div>            
        <!--Galery & Upload-->
        <template x-teleport="#dialog-content">
            <div class="relative bg-white rounded-lg w-80">

                
                <!--Content placeholder-->
                <div class="p-2 border border-default relative">

                    <!--Loading-galery-->
                    <div x-cloak x-show="load.galeryFetch || load.galeryPick">
                        <x-themes.basic.loading-content/>
                    </div>

                    <!--Loading-upload-->
                    <div x-cloak x-show="load.uploadImage" >
                        <x-themes.basic.upload-progress :signal="'progress.upload.abortSignal.abort()'" :percent="'progress.upload.percent'"/>
                    </div>

                    <!--Header-->
                    <div class="form-header p-4! flex items-center gap-2">
                        <div class="rounded bg-gray-100 p-2">
                            <span class="fa fa-file-image-o fa-lg"></span>
                        </div>
                        <h2 class="font-semibold text-gray-600">Tambah Gambar</h2>
                    </div>

                    <!--Tabs-->
                    <div class="my-4 flex gap-2">
                        <form x-ref="mdUploadForm" enctype="multipart/form-data">
                            <input @change="mdUploadImage" hidden x-ref="fileImageMarkdown" id="image" type="file">
                            <button @click.prevent="mdOpenDialog" class="button-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                    <path d="M9.25 13.25a.75.75 0 0 0 1.5 0V4.636l2.955 3.129a.75.75 0 0 0 1.09-1.03l-4.25-4.5a.75.75 0 0 0-1.09 0l-4.25 4.5a.75.75 0 1 0 1.09 1.03L9.25 4.636v8.614Z" />
                                    <path d="M3.5 12.75a.75.75 0 0 0-1.5 0v2.5A2.75 2.75 0 0 0 4.75 18h10.5A2.75 2.75 0 0 0 18 15.25v-2.5a.75.75 0 0 0-1.5 0v2.5c0 .69-.56 1.25-1.25 1.25H4.75c-.69 0-1.25-.56-1.25-1.25v-2.5Z" />
                                </svg>
                                
                                Upload
                            </button>
                        </form>
                        <button @click="openGalery"  class="button-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                <path d="M5.127 3.502 5.25 3.5h9.5c.041 0 .082 0 .123.002A2.251 2.251 0 0 0 12.75 2h-5.5a2.25 2.25 0 0 0-2.123 1.502ZM1 10.25A2.25 2.25 0 0 1 3.25 8h13.5A2.25 2.25 0 0 1 19 10.25v5.5A2.25 2.25 0 0 1 16.75 18H3.25A2.25 2.25 0 0 1 1 15.75v-5.5ZM3.25 6.5c-.04 0-.082 0-.123.002A2.25 2.25 0 0 1 5.25 5h9.5c.98 0 1.814.627 2.123 1.502a3.819 3.819 0 0 0-.123-.002H3.25Z" />
                              </svg>
                              
                            Galery
                        </button>
                        <button @click="cancelLibrary" class="button-accent-red flex-grow">Cancel</button>
                    </div>

                    <!--Error-uploading-->
                    <div x-cloak x-show="mdForm.errorForm">
                        <x-themes.basic.alert-form :form="'mdForm.errorForm'"/>
                    </div>

                    <!--User-galery-->
                    <div x-cloak x-show="galery.images.length">
                        <div class="max-w-md m-auto h-64 overflow-auto">
                            
                            <div class="grid grid-cols-4 gap-2 p-4">
                                <template x-for="data in galery.images">
                                    <div class="col-span-2 relative">
                                        <img class="h-32 border border-gray-300 rounded-md w-full object-cover object-center" :src="data.path" alt="">
                                        <button @click="pickImage(data.id)" class="absolute hover:cursor-pointer bottom-0 right-0 rounded-full border bg-gray-50 border-white p-1 m-1 text-gray-500 active:text-green-500 focus:text-green-500">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                                <path fill-rule="evenodd" d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12Zm13.36-1.814a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z" clip-rule="evenodd" />
                                              </svg>                                            
                                        </button>
                                    </div>
                                </template>
                            </div>
                            
                            <button class="button-accent-indigo w-full" x-cloak x-show="galery.page<=galery.lastPage" @click="fetchUserGalery">Load more</button>
                            
                        </div>
                    </div>

                </div>
            
            </div>
        </template>
        
    </div>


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
                            <div class="prose mt-2">
                                <textarea x-ref="deskripsiEditor" x-model="asosiasiForms.field.deskripsi"  id="deskripsi"></textarea>
                            </div>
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
                const actions = {
                    uploadInit:()=>{
                        this.progress.upload={
                            percent:0,
                            abortSignal:new AbortController()
                        }
                    },
                    emptyEditor:()=>{
                        this.easyMDE.value('')
                    }
                }

                Actionable(actions,key)
            },
            init()
            {                
               const easyMDE = new EasyMDE({
                    element:this.$refs.deskripsiEditor,
                    spellChecker:false,
                    autoDownloadFontAwesome:false,
                    status:['words'],
                    promptURLs:true,
                    toolbar:[{
                        name: "heading",
                        className: "fa fa-header",
                        title: "Heading",
                        children: [
                        {
                            name: "heading-1",
                            action: EasyMDE.toggleHeading1,
                            className: "fa fa-header header-1",
                            title: "heading-1",
                        },
                        {
                            name: "heading-2",
                            action: EasyMDE.toggleHeading2,
                            className: "fa fa-header header-2",
                            title: "heading-2",
                        },
                        {
                            name: "heading-3",
                            action: EasyMDE.toggleHeading3,
                            className: "fa fa-header header-3",
                            title: "heading-3",
                        },
                        ]
                    },'bold','italic',
                    {
                        name:'library',
                        title:'Library',
                        className:"fa fa-file-image-o",
                        action:(editor)=>{
                            this.editor =editor
                            editor.codemirror.focus()
                            editor.codemirror.setCursor(editor.codemirror.getCursor());

                            dialog.toggle()
                            this.dialogs.content = 'uploadImageMarkdown'
                        }
                    },
                    'link','image',
                    {
                        name: "lists",
                        className: "fa fa-th-list",
                        title: "Lists",
                        children: [
                        {
                            name: "ordered-list",
                            action: EasyMDE.toggleOrderedList,
                            className: "fa fa-list-ol",
                            title: "Ordered List",
                        },
                        {
                            name: "unordered-list",
                            action: EasyMDE.toggleUnorderedList,
                            className: "fa fa-list-ul",
                            title: "Unordered List",
                        }
                        ]
                    },'|',
                    {
                        name:"preview",
                        className:"fa fa-eye no-disable",
                        title:"Preview",
                        action:(editor)=>{
                            editor.codemirror.focus()
                            editor.codemirror.setCursor(editor.codemirror.getCursor());                            

                            this.easyMDE.togglePreview()
                        }
                    },
                    'guide'
                ],
                });

                this.easyMDE = easyMDE   

                easyMDE.codemirror.on("beforeChange",(cm,change)=>{
                    cm.focus()
                    const currentText = cm.getValue();
                    const addedText = change.text.join(" ");
                    
                    const isDeleting = addedText.trim() === "";
                    
                    if (isDeleting || currentText=='') {
                        return;
                    }
                    
                    const simulatedText = currentText.slice(0, cm.indexFromPos(change.from)) + addedText + currentText.slice(cm.indexFromPos(change.to));
                    const wordCount = simulatedText.length;
                    
                    if (wordCount > app.maxWordMarkdown) {
                        alert(__('markdown_char_alert',{char:app.maxWordMarkdown}));
                        change.cancel();
                    }      
                })  
                
                this.initVar();
                this.fetchTipeAsosiasi();
                this.fetchAsosiasi(true);
            },
            views:'show',
            tipeAsosiasi:null,
            dataAsosiasi:null,
            editAsosiasi:null,
            easyMDE:null,
            editor:null,
            asosiasiForms:FormRequest(['nama','pemilik','narahubung','kontak','tipe_asosiasi','website','deskripsi']),
            load:Loader(['asosiasi.index','actionAsosiasi','uploadImage','galeryFetch','galeryPick']),
            progress:{
                upload:{}
            },
            galery:{
                images:[],
                isOpen:false,
                page:1,
                lastPage:0,            },
            mdForm:FormRequest(['image']),
            pickImage(id)
            {
                api.get(this.routes['admin.asosiasi-image-copy']+`/${this.editAsosiasi.id}/${id}`)
                    .then(Res.statusCode(202,e=>{
                        const cm = this.editor.codemirror
                        const placeholder = `![Image](${e.data.message})`
                        cm.replaceSelection(placeholder)
                        this.editor.togglePreview()
                        
                        this.cancelLibrary()
                        
                    }))
                
            },
            openGalery()
            {
                this.galery.isOpen = true;
                this.galery.page=1
                this.galery.images=[]
                this.galery.lastPage=0
                this.fetchUserGalery()
            },
            fetchUserGalery()
            {
                this.load.toggle('galeryFetch')
                api.get(`${this.routes['admin.libraries.index']}?page=${this.galery.page}`)
                .then(Res.statusCode(200,e=>{
                    
                    this.galery.lastPage =e.data.last_page
                    
                    if(this.galery.images==null)
                    {
                        this.galery.images = e.data.data
                        
                    }else{
                        this.galery.images = [...this.galery.images,...e.data.data]
                    }
                    
                    this.galery.page++
                    
                }))
                .then(()=>this.load.toggle('galeryFetch'))
            },
            cancelLibrary(){
                dialog.toggle()
                this.editor=null
                this.dialogs.content=''
                this.mdForm.reset()
            },
            mdOpenDialog()
            {
                this.$refs.fileImageMarkdown.click()
            },
            mdUploadImage(e)
            {

                const file = e.target.files[0];

                this.mdForm.bind(this.$refs.mdUploadForm)

                const schema =z.object({
                    image:savedSchema.imageSchema
                });

                result = schema.safeParse({image:file})

                if(!result.success)                        
                {
                    
                    return this.mdForm.check(result.error.flatten().fieldErrors)
                }

                let form = new FormData;

                form.append('image',file)

                const route = this.routes['admin.asosiasi-image']+`/${this.editAsosiasi.id}`;

                this.load.toggle('uploadImage')

                api.post(route,form,{
                    headers:{
                        'Content-Type': 'multipart/form-data'
                    },
                    onUploadProgress:(progressEvent)=>{
                        const percentCompleted = Math.round((progressEvent.loaded * 100) / progressEvent.total);                        
                        this.progress.upload.percent =  `${percentCompleted}`
                    },
                    signal:this.progress.upload.abortSignal.signal
                })
                .then(Res.statusCode(202,(data)=>{
                    
                    const cm = this.editor.codemirror
                    const placeholder = `![Image](${data.data.message})`
                    cm.replaceSelection(placeholder)
                    this.editor.togglePreview()

                    this.cancelLibrary()

                }))
                .catch(e=>{
                    if(axios.isCancel(e))
                    {
                        this.initVar(['uploadInit'])
                    }                    

                    if(e.status==422)
                    {
                        this.mdForm.errorForm=e.data.errors
                    }   
                })
                .finally(()=>this.load.toggle('uploadImage'))
                        
            },  
            dialogs:{
                content:'',
            },
            showDialog(){
                this.dialogs.content=''
                dialog.toggle()
            },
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

                this.easyMDE.value(data['deskripsi']??'');
                this.previewMode()               
                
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

                this.asosiasiForms.field.deskripsi=this.easyMDE.value();
            
                this.asosiasiForms.execute()
                .then(data=>{

                    this.load.toggle('actionAsosiasi')

                    api.put(this.routes['admin.asosiasi.update']+`/${this.editAsosiasi.id}`,data)
                    .then(Res.statusCode(204,(data)=>{
                        notification('',__('created_success',{name:__('asosiasi')}))
                        this.fetchAsosiasi()
                    }))   
                    .finally(this.load.toggle('actionAsosiasi'))                 
                    })
                
            },
            previewMode()
            {
                if(!this.easyMDE.isPreviewActive())
                {
                    this.easyMDE.togglePreview()
                }
                
            },
            actionCall()
            {
                if(this.views=='add')
                {
                    this.addAsosiasi()
                }

                if(this.views=='update')
                {
                    this.updateAsosiasi()
                }

            },
            switchView(view)
            {
                this.initVar(['emptyEditor'])

                this.views = view
            },
            cancelAdd()
            {
                this.switchView('show')
                this.editAsosiasi = null
                this.asosiasiForms.reset()
            }
        }))
    })
</script>