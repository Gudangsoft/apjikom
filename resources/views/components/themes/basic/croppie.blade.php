@once
@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/croppie.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('assets/js/croppie.min.js') }}"></script>
@endpush
@endonce

<!-- Croppie Dialog -->
<div x-data="croppieComponent(croppieConfig)" >
    <template x-teleport="#dialog-content">
        <div x-cloak x-show="configuration.dialogs.content=='croppieDialog'" class="relative bg-white rounded-lg w-80">
            <!--Close-button-->
            <div class="absolute right-0 p-2">
                <button @click="closeCroppie" class="text-gray-600 p-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                    
                </button>
            </div>

            <div class="p-4 flex flex-col">

                <!--Header-->
                <div class="flex items-center gap-2">
                    <div class="bg-gray-100 p-2 rounded">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4 text-gray-500">
                            <path d="M9.5 8.5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0Z" />
                            <path fill-rule="evenodd" d="M2.5 5A1.5 1.5 0 0 0 1 6.5v5A1.5 1.5 0 0 0 2.5 13h11a1.5 1.5 0 0 0 1.5-1.5v-5A1.5 1.5 0 0 0 13.5 5h-.879a1.5 1.5 0 0 1-1.06-.44l-1.122-1.12A1.5 1.5 0 0 0 9.38 3H6.62a1.5 1.5 0 0 0-1.06.44L4.439 4.56A1.5 1.5 0 0 1 3.38 5H2.5ZM11 8.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" clip-rule="evenodd" />
                          </svg>
                    </div>
                    <h2 class="font-semibold text-gray-600" x-text="__('update')+' Logo'"></h2>
                </div>
                
                <!--Load the image-->
                <div x-cloak x-show="loadImage" class="mb-5">

                    <!--Drag & drop-Area-->
                    <div class="border border-dashed border-gray-400 rounded my-5 h-32 " @dragover.prevent @drop.prevent="handleDrop($event)">
                        <input x-ref="fileInput" hidden type="file" @change="loadFile">
                        <button @click="$refs.fileInput.click()" class="text-gray-600 w-full h-full flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                            </svg>
                        </button>
                    </div>
                    <p class="text-gray-600 italic text-sm text-center leading-tight -my-3" x-text="__('croppie_caption_image',{width:configuration.width,height:configuration.height})"></p>
                    <!--Alert-->
                    <div x-cloak x-show="croppieForm.errorForm">
                        <x-themes.basic.alert-form :form="'croppieForm.errorForm'"/>
                    </div>
                    
                </div>

                <!--Process image-->
                <div x-cloak x-show="!loadImage && result==null" class="my-5">
                    <!-- Croppie container -->
                    <div x-ref="croppieContainer" id="croppieContainer" class="border-y py-2 border-gray-300 rounded"></div>
                    
                    <div class="flex justify-end">
                        <!--Crop button-->
                        <button @click="cropImage()" class="bg-blue-500 text-white px-4 py-2 mt-4 button-primary" x-text="__('crop')"></button>
                    </div>
                </div>
                
                <!--Result image-->
                <div x-cloak x-show="!loadImage && result!==null" class="my-5">                    
                    
                    <!-- Cropped image preview -->
                    <div x-show="result" class="mt-4 flex items-center justify-center">
                        <img :src="result" class="border border-gray-300 rounded" alt="Cropped Image" />
                    </div>

                    <!--Navigation-->
                    <div class="flex justify-end">
                        <button @click="done" class="bg-blue-500 text-white px-4 py-2 rounded mt-4 button-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" />
                              </svg>
                              
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>


<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('croppieComponent', (croppieConfig) => ({
            croppie: null,
            result: null,
            blob:null,
            configuration:croppieConfig,
            loadImage:true,
            initVar(key)
            {
                const actions={
                    reset:()=>{
                        this.result=null;
                        this.blob=null;
                        this.loadImage=true;                        
                        if (this.croppie) 
                        {
                            try {
                                this.croppie.destroy()
                            } catch (e) {
                                console.warn("Croppie destroy error:", e)
                            }
                            this.croppie = null
                        }
                        this.configuration.dialogs.content=''
                        this.croppieForm.reset()
                    }
                }
                
                Actionable(actions,key)
            },
            init() {

            },
            closeCroppie()
            {
                dialog.toggle()
                this.initVar(['reset']);

            },
            done()
            {
                dialog.toggle()
                this.configuration.file = this.blob;
                this.initVar(['reset'])

            },
            croppieInit()
            {
                this.croppie = new Croppie(document.getElementById('croppieContainer'), {
                    viewport: { width: this.configuration.width, height: this.configuration.height},
                    boundary:{width:this.configuration.width+30,height:this.configuration.height+30}
                })
            },
            croppieForm:FormRequest(['image']),
            handleDrop(event)
            {
                const file = event.dataTransfer.files[0];
                if(file) this.readFile(file)                                
            },
            loadFile(event) {
                const file = event.target.files[0];
                if (file) this.readFile(file);

            },
            readFile(file)
            {
                // Validate file
                const schema =z.object({
                    image:savedSchema.imageSchema
                });

                result = schema.safeParse({image:file})

                if(!result.success)                        
                {
                    
                    return this.croppieForm.check(result.error.flatten().fieldErrors)
                }

                //process image

                this.loadImage = !this.loadImage

                this.croppieInit()

                const reader = new FileReader;

                reader.onload=e=>{
                    if(this.croppie)
                    {                        
                        this.croppie.bind({url:e.target.result})
                    }
                }

                reader.readAsDataURL(file)
                
            },
            cropImage() {
                if (this.croppie) {
                    this.croppie.result({
                        type: 'base64',
                        size: 'viewport',
                        format:this.configuration.extension,
                    }).then((output) => {
                        this.result = output;  
                    });

                    this.croppie.result({
                        type:'blob',
                        size:'viewport',
                        format:this.configuration.extension
                    }).then(e=>{
                        this.blob = e;
                    })
                }
            }
        }));
    });
</script>

