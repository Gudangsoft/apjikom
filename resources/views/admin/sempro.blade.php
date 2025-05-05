@once
@push('styles')
<link rel="stylesheet" href="{{asset('assets/css/flatpickr.min.css')}}">
@endpush

@push('scripts')
<script src="{{asset('assets/js/flatpickr.min.js')}}"></script>
@endpush
@endonce
<x-themes.basic.dashboard :menu="$menu">
<div x-data="sempro">

    <!--Main Navigation-->
    <nav class="flex gap-3">
        <a href="#" class="button-primary" x-cloak x-show="views=='show'" @click.prevent="switchView('update')" >
            
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 text-gray-500">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            
            <p x-text="___(['add','schedule'])"></p>
        </a>
    </nav>

    <!--Content-dashboard-->
    <section class="content-dashboard p-0! sm:p-6!">

        <!--Create||Update-->
        <div x-cloak x-show="views=='add'||views=='update'">
            
            <!--Back-->
            <button @click="" class="p-4 sm:p-0 sm:mb-6">
                <x-themes.basic.back-button/>
            </button>

            <!--Form-->
            <form x-ref="semproFormRef" class="lg:border lg:border-gray-300 lg:rounded-lg relative">
                
                <!--Loading-actionAsosiasi-->
                <div  x-cloak x-show="load['actionSempro']">
                    <x-themes.basic.loading-content/>
                </div>

                <!--Form-content-->
                <div>     
                    
                    <!--Header-->
                    <div class="form-header flex items-center gap-2">
                        <div class="bg-gray-100 p-2 rounded-lg text-gray-600">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                <path fill-rule="evenodd" d="M1 2.75A.75.75 0 0 1 1.75 2h16.5a.75.75 0 0 1 0 1.5H18v8.75A2.75 2.75 0 0 1 15.25 15h-1.072l.798 3.06a.75.75 0 0 1-1.452.38L13.41 18H6.59l-.114.44a.75.75 0 0 1-1.452-.38L5.823 15H4.75A2.75 2.75 0 0 1 2 12.25V3.5h-.25A.75.75 0 0 1 1 2.75ZM7.373 15l-.391 1.5h6.037l-.392-1.5H7.373Zm7.49-8.931a.75.75 0 0 1-.175 1.046 19.326 19.326 0 0 0-3.398 3.098.75.75 0 0 1-1.097.04L8.5 8.561l-2.22 2.22A.75.75 0 1 1 5.22 9.72l2.75-2.75a.75.75 0 0 1 1.06 0l1.664 1.663a20.786 20.786 0 0 1 3.122-2.74.75.75 0 0 1 1.046.176Z" clip-rule="evenodd" />
                              </svg>                              
                        </div>
                        <div class="flex flex-col">
                            <h2 class="font-semibold text-base/7 text-gray-600" x-text="(views=='add'?__('form.register'):__('update'))+' Seminar & Prosiding'"></h2>
                            <p class="text-xs text-gray-400" x-text="semproEdit.kode || semproEdit?.kode "></p>
                        </div>
                        
                    </div>
   
                    <!--Form-control-->
                    <div class="form-control m-0! p-2! ">

                        <!--Group pagination-->
                        <div class="col-span-5">
                            <x-themes.basic.group-form-pagination :groupForm="'groupForm'"/>
                        </div>
    
                        <!--Group-1-->
                        <div x-cloak x-show="groupForm.page==1" class="col-span-5 grid grid-cols-1 lg:grid-cols-4 gap-2 lg:gap-y-2 lg:gap-x-4 sm:p-4 sm:mx-12">
                            <div class="col-span-1 lg:col-span-4">
                                <h2 class="font-semibold text-lg text-gray-600">Rincian</h2>
                            </div>

                            <div class="col-span-1 lg:col-span-4">
                                <label >Judul *</label>
                                <div class="mt-2">
                                    <textarea class="input" x-model="semproForm.field.judul" id="judul"></textarea>
                                </div>
                            </div>

                            <div class="col-span-1 lg:col-span-2" id="asosiasi">         
                                <label>Asosiasi dan Penyelenggara *</label>
                                <div class="mt-2 input rounded p-2 ">
                                    <x-themes.basic.comboboxes x-bind="comboData"/>
                                </div>
                            </div>
                            
                            <div class="col-span-1 lg:col-span-2">         
                                <label >Jenis *</label>
                                <div class="mt-2">
                                    <select class="input" x-model="semproForm.field.jenis" id="jenis">
                                        <option>Seminar & Prosiding</option>
                                        <option>Prosiding</option>
                                        <option>Seminar</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-span-1 lg:col-span-2">
                                <label >Tanggal Buka *</label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.tgl_buka" type="text" id="tgl_buka" class="input">
                                </div>
                            </div>
                            <div class="col-span-1 lg:col-span-2">
                                <label >Tanggal Selesai *</label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.tgl_selesai" type="text" id="tgl_selesai" class="input">
                                </div>
                            </div>
                            <div class="col-span-1 lg:col-span-2">
                                <label >Lokasi</label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.lokasi" type="text" id="lokasi" class="input">
                                </div>
                            </div>
                            <div class="col-span-1 lg:col-span-2">
                                <label >Kontak</label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.kontak" type="text" id="kontak" class="input">
                                </div>
                            </div>
                            <div class="col-span-1 lg:col-span-2">
                                <label >Narahubung</label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.narahubung" type="text" id="narahubung" class="input">
                                </div>
                            </div>
                            <div class="col-span-1 lg:col-span-2">
                                <label >Rekening</label>
                                <div class="mt-2">
                                    <textarea x-model="semproForm.field.rekening" type="text" id="rekening" class="input"></textarea>
                                </div>
                            </div>
                        </div>

                        <!--Group-2-->
                        <div x-cloak x-show="groupForm.page==2" class="col-span-5 grid grid-cols-1 lg:grid-cols-4 gap-2 lg:gap-y-2 lg:gap-x-4 sm:p-4 sm:mx-12">
                            <div class="col-span-1 lg:col-span-4">
                                <h2 class="font-semibold text-lg text-gray-600">Biaya</h2>
                            </div>
                            <div class="col-span-1 lg:col-span-2">
                                <label >Pemakalah Dosen</label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.pemakalah_dosen" type="text" id="pemakalah_dosen" class="input">
                                </div>
                            </div>
                            <div class="col-span-1 lg:col-span-2">
                                <label >Pemakalah mahasiswa</label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.pemakalah_mahasiswa" type="text" id="pemakalah_mahasiswa" class="input">
                                </div>
                            </div>
                            <div class="col-span-1 lg:col-span-2">
                                <label >Pemakalah Umum</label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.pemakalah_umum" type="text" id="pemakalah_umum" class="input">
                                </div>
                            </div>
                            <div class="col-span-1 lg:col-span-2">
                                <label >Biaya Peserta (Non-Pemakalah)</label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.peserta" type="text" id="peserta" class="input">
                                </div>
                            </div>
                        </div>

                        <!--Group-3-->
                        <div x-cloak x-show="groupForm.page==3" class="col-span-5 grid grid-cols-1 lg:grid-cols-4 gap-2 lg:gap-y-2 lg:gap-x-4 sm:p-4 sm:mx-12">
                            <div class="col-span-1 lg:col-span-4">
                                <h2 class="font-semibold text-lg text-gray-600">Bantuan</h2>
                            </div>
                            <div class="col-span-1 lg:col-span-2">
                                <label >URL Panduan</label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.url_panduan" type="text" id="url_panduan" class="input">
                                </div>
                            </div>
                            <div class="col-span-1 lg:col-span-2">
                                <label >URL Template Sem-Pro</label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.url_template" type="text" id="url_template" class="input">
                                </div>
                            </div>
                            <div class="col-span-1 lg:col-span-2">
                                <label >URL Grup WA</label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.url_grup_wa" type="text" id="url_grup_wa" class="input">
                                </div>
                            </div>
                            <div class="col-span-1 lg:col-span-2">
                                <label >URL Terbitkan di jurnal</label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.url_terbit_jurnal" type="text" id="url_terbit_jurnal" class="input">
                                </div>
                            </div>
                        </div>

                        <!--Group-4-->
                        <div x-cloak x-show="groupForm.page==4" class="col-span-5 grid grid-cols-1 lg:grid-cols-4 gap-2 lg:gap-y-2 lg:gap-x-4 sm:p-4 sm:mx-12">
                            
                            <!--Brosur-->
                            <div>
                                <label>Brosur</label>
                                <input type="file" hidden>
                                <img :src="semproEdit.brosur||'/assets/placeholder.png'" alt="">
                                <button class="button-primary">Upload</button>
                            </div>

                            <!--Deskripsi-->
                            <div class="sm:col-span-5 pt-0 px-2" x-cloak x-show="true">
                                <label for="deskripsi">Deskripsi</label>
                                <x-themes.basic.text-editor x-bind="configEditor"/>
                            </div>
                        </div>
                    </div>

                    <!--Alert-->
                    <div x-cloak x-show="semproForm.errorForm">
                        <x-themes.basic.alert-form :form="'semproForm.errorForm'"></x-themes.basic.alert-form>
                    </div>
                </div>

                <!--Form-navigation-->
                <div class="form-navigation flex justify-between">
                    <div>
                        <button x-cloak x-show="groupForm.page!=1" @click.prevent="backActionGroup" class="button-primary" x-text="__('pagination.previous')"></button>
                    </div>
                    <div>
                        <button @click.prevent="actionGroupForm" x-text="groupForm.page<groupForm.last_page?__('pagination.next'):views=='add'?__('save'):__(views)" class="button-primary"></button>
                    </div>
                </div>

            </form>
        </div> 
    </section>
</div>
</x-themes.basic.dashboard>
<script>
    flatpickr("#tgl_buka",{dateFormat:"d-m-Y",minDate:'today',defaultDate:'today'})
    flatpickr("#tgl_selesai",{dateFormat:"d-m-Y",minDate:'today',defaultDate:'today'})
    document.addEventListener('alpine:init',()=>{
        Alpine.data('sempro',()=>({
            routes:{
                "admin.libraries.index":"/api/admin/libraries",
                "admin.sempro-asosiasi":"/api/admin/sempro-asosiasi"
            },
            initVar(key)
            {
                const actions = {
                    groupFormInit:()=>{
                        this.groupForm={
                            page:1,
                            last_page:4,
                            groups:[
                                ['judul','jenis','tgl_buka','tgl_selesai','lokasi','rekening','kontak','narahubung'],
                                ['pemakalah_dosen','pemakalah_mahasiswa','pemakalah_umum','peserta'],
                                ['url_panduan','url_template','url_grup_wa','url_terbit_jurnal'],
                                ['deskripsi']
                            ]
                        }
                    },
                    editorInit:()=>{
                        this.editorConfig={
                            routes:{
                                galery:this.routes['admin.libraries.index'],
                                upload:this.routes['admin.asosiasi-image'],
                                copy:this.routes['admin.asosiasi-image-copy']
                            }
                        }
                    },
                    emptyCombo:()=>{
                        this.comboData={
                            url:this.routes['admin.sempro-asosiasi'],
                            selected:null,
                            data:[]
                        }
                    }
                }

                Actionable(actions,key)
            },
            init()
            {
                this.initVar()
                this.semproForm = FormRequest(this.groupForm.groups.flat())                   

                this.$watch('views',e=>{
                    if(this.views=='update')
                    {
                        this.groupForm.last_page=4
                    }else{
                        this.groupForm.last_page = 3
                    }
                    
                })
            },
            configEditor:{},
            views:'add',
            switchView(view)
            {
                this.views = view
            },
            load:Loader(['actionSempro']),
            groupForm:{},
            backActionGroup()
            {
                this.groupForm.page--
                if(this.semproForm.errorForm)
                {
                    this.semproForm.errorForm = null
                }
            },
            actionGroupForm()
            {                
                this.semproForm.bind(this.$refs.semproFormRef)

                const requiredForm = {
                    judul:savedSchema.defaultString,
                    tgl_buka:z.string(),
                    tgl_selesai:z.string(),
                    pemakalah_dosen:savedSchema.validNumber,
                    pemakalah_mahasiswa:savedSchema.validNumber,
                    pemakalah_umum:savedSchema.validNumber,
                    peserta:savedSchema.validNumber,
                    jenis:z.string()
                }

                const additionalForm = _o.keys(this.semproForm.field).filter(f=>!_o.keys(requiredForm).includes(f))

                const schema = z.object({
                    ...requiredForm,
                    ...Object.fromEntries(additionalForm.map(key=>[key,savedSchema.defaultString.optional()]))
                }).strict();

                this.semproForm.bindSchema(schema);                
                                
                if(this.groupForm.page<3)
                {
                    if(this.groupForm.page==1)
                    {
                        this.semproForm.group(this.groupForm.groups[0])
                        .then(e=>{

                            const comboSchema = z.object({
                                combo:z.string()
                            }).strict()

                            const result = this.semproForm.customSchema(comboSchema,{combo:this.comboData.selected?.id})

                           if(!result){
                            return this.semproForm.customError('asosiasi','Asosiasi dan penyelenggara silahkan dipilih')
                           }
                            
                            let tanggal = _o.pick(e,['tgl_buka','tgl_selesai'])

                            if(Str.date(tanggal.tgl_buka) > Str.date(tanggal.tgl_selesai))
                            {
                               this.semproForm.customError('tgl_buka','Tanggal buka tidak boleh lebih dari tanggal selesai')
                            }
                            
                            this.groupForm.page++ 
                        })

                    }
                    if(this.groupForm.page==2)
                    {
                        this.semproForm.group(this.groupForm.groups[1])
                        .then(e=>{
                            this.groupForm.page++
                        })
                    }
                }

                if(this.groupForm.page==3)
                {   
                    this.semproForm.execute()
                    .then(e=>{
                        this.views = 'update'
                        this.groupForm.page++
                        api.get('/api/sample')
                        .then()
                        .catch(Res.errorValidation((error)=>this.semproForm.checkResponse(error.errors)))                     
                    })
                }
            },
            comboData:{},
            semproForm:null,
            semproEdit:{}
        }))
    })
</script>