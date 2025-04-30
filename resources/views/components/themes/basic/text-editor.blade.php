@push('styles')
<link rel="stylesheet" href="{{asset('assets/css/easymde.min.css')}}">
<link rel="stylesheet" href="{{asset('assets/css/font-awesome.min.css')}}">
@endpush

@push('scripts')
<script src="{{asset('assets/js/easymde.min.js')}}"></script>
@endpush

<!-- Text edit sync with store textEditor -->

<div>
    <div x-data="textEditor" id="textEditorComponent">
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
        
    </div>
    
    <!--Editor-->
    <div class="prose mt-2">
        <textarea id="deskripsi"></textarea>
    </div>
</div>

<script>
    const easyMDE = new EasyMDE({
        autofocus:true,
        element:document.querySelector('#deskripsi'),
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

                const alpine = Alpine.$data(document.getElementById('textEditorComponent'))
                                
                alpine.editor =editor
                editor.codemirror.focus()
                editor.codemirror.setCursor(editor.codemirror.getCursor());

                dialog.toggle()

                alpine.dialogs.content = 'uploadImageMardown'
                                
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
                editor.codemirror.focus();
                const cursor = editor.codemirror.getCursor();
                editor.codemirror.setCursor(cursor);
                
                easyMDE.togglePreview();                
                const alpine = Alpine.$data(document.getElementById('textEditorComponent'))

                alpine.editor = editor;
            }
        },
        'guide'
        ],
    });

    window.easyMDE = easyMDE
    
    
    document.addEventListener('alpine:init',()=>{
        Alpine.store('textEditor').easyMDE = easyMDE
        Alpine.data('textEditor',()=>({
            initVar(key)
            {
                const actions = {
                    uploadInit:()=>{
                        this.progress.upload={
                            percent:0,
                            abortSignal:new AbortController()
                        }
                    }
                }

                Actionable(actions,key)
            },
            init()
            {                
                this.$watch('$store.textEditor.value',n=>{
                    
                    easyMDE.value(n)
                    if(!easyMDE.isPreviewActive())
                    {
                        easyMDE.togglePreview()
                    }                      
                })
                
                this.easyMDE =easyMDE

                this.initVar()
            },
            easyMDE:null,
            load:Loader(['uploadImage','galeryFetch','galeryPick']),
            mdForm:FormRequest(['image']),
            easyMDE:null,
            editor:null,
            progress:{
                upload:{}
            },
            showDialog(){                
                this.dialogs.content=''
                dialog.toggle()
            },
            previewMode()
            {
                if(!this.easyMDE.isPreviewActive())
                {
                    this.easyMDE.togglePreview()
                }
                
            },
            mdOpenDialog()
            {
                this.$refs.fileImageMarkdown.click()
            },
            galery:{
                images:[],
                isOpen:false,
                page:1,
                lastPage:0,            
            },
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
            
        }))
    })
</script>