<x-themes.basic.dashboard :menu="$menu">
<div x-data="sempro">

    <!--Main Navigation-->
    <nav class="flex gap-3">
        <a href="#" class="button-primary" x-cloak x-show="views=='show'" @click.prevent="switchView('add')" >
            
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 text-gray-500">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            
            <p x-text="___(['add','schedule'])"></p>
        </a>
    </nav>

    <!--Content-dashboard-->
    <section class="content-dashboard">

        <!--Create||Update-->
        <div x-cloak x-show="views=='add'||views=='update'">
            
            <!--Back-->
            <button class="p-4 sm:p-0 sm:mb-6">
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
                    <div class="form-control">
    
                        <!--Group-1-->
                        <div>
                            <div class="sm:col-span-5">
                                <label >Judul *</label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.judul" type="text" id="judul" class="input">
                                </div>
                            </div>
                            <div class="sm:col-span-5 lg:col-span-2">         
                                <label>Asosiasi dan Penyelenggara *</label>
                                <div class="mt-2">
                                    <select class="input" x-model="semproForm.field.tipe_asosiasi" id="tipe_asosiasi">
                                        <option></option>
                                    </select>
                                </div>
                            </div>
                            <div class="sm:col-span-5 lg:col-span-2">         
                                <label >Jenis</label>
                                <div class="mt-2">
                                    <select class="input" x-model="semproForm.field.jenis" id="tipe_asosiasi">
                                        <option>Seminar & Prosiding</option>
                                        <option>Prosiding</option>
                                        <option>Seminar</option>
                                    </select>
                                </div>
                            </div>
                            <div class="sm:col-span-5">
                                <label >Tanggal Buka *</label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.judul" type="text" id="judul" class="input">
                                </div>
                            </div>
                            <div class="sm:col-span-5">
                                <label >Tanggal Selesai *</label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.judul" type="text" id="judul" class="input">
                                </div>
                            </div>
                            <div class="sm:col-span-5">
                                <label >Lokasi</label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.judul" type="text" id="judul" class="input">
                                </div>
                            </div>
                            <div class="sm:col-span-5">
                                <label >Rekening</label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.judul" type="text" id="judul" class="input">
                                </div>
                            </div>
                            <div class="sm:col-span-5">
                                <label >Kontak</label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.judul" type="text" id="judul" class="input">
                                </div>
                            </div>
                            <div class="sm:col-span-5">
                                <label >Narahubung</label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.judul" type="text" id="judul" class="input">
                                </div>
                            </div>
                        </div>

                        <!--Group-2-->
                        <div>
                            <div class="sm:col-span-5">
                                <label >Pemakalah Dosen</label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.judul" type="text" id="judul" class="input">
                                </div>
                            </div>
                            <div class="sm:col-span-5">
                                <label >Pemakalah mahasiswa</label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.judul" type="text" id="judul" class="input">
                                </div>
                            </div>
                            <div class="sm:col-span-5">
                                <label >Pemakalah Umum</label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.judul" type="text" id="judul" class="input">
                                </div>
                            </div>
                            <div class="sm:col-span-5">
                                <label >Biaya Peserta (Non-Pemakalah)</label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.judul" type="text" id="judul" class="input">
                                </div>
                            </div>
                        </div>

                        <!--Group-3-->
                        <div>
                            <div class="sm:col-span-5">
                                <label >URL Panduan</label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.judul" type="text" id="judul" class="input">
                                </div>
                            </div>
                            <div class="sm:col-span-5">
                                <label >URL Template Sem-Pro</label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.judul" type="text" id="judul" class="input">
                                </div>
                            </div>
                            <div class="sm:col-span-5">
                                <label >URL Grup WA</label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.judul" type="text" id="judul" class="input">
                                </div>
                            </div>
                            <div class="sm:col-span-5">
                                <label >URL Terbitkan di jurnal</label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.judul" type="text" id="judul" class="input">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!--Alert-->
                    <div x-cloak x-show="semproForm.errorForm">
                        <x-themes.basic.alert-form :form="'semproForm.errorForm'"></x-themes.basic.alert-form>
                    </div>
                </div>

                <!--Form-navigation-->
                <div class="form-navigation">
                    
                </div>

            </form>

        </div>


        
    </section>
</div>
</x-themes.basic.dashboard>
<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('sempro',()=>({
            initVar()
            {

            },
            init()
            {

            },
            views:'add',
            switchView(view)
            {
                this.views = view
            },
            semproForm:FormRequest(['judul','asosiasi','jenis','tgl_buka',
            'tgl_selesai','lokasi','rekening','kontak','narahubung','pemakalah_dosen',
            'pemakalah_mahasiswa','pemakalah_umum','peserta','url_panduan','url_template',
            'url_grup_wa','url_terbit_jurnal','deskripsi']),
            load:Loader(['actionSempro']),
            semproEdit:{}

            
        }))
    })
</script>