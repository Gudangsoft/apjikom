<x-layouts.default>    

    <div x-data="completeProfile" class="bg-gray-200 h-full">
        <div class="p-2 sm:p-6 flex items-center justify-center">
        <!--Form-->
        <form x-ref="completeFormRef" class="main-form shadow w-full relative bg-white md:w-3xl">

            <!--Loading-actionAsosiasi-->
            <div  x-cloak x-show="load['completing']">
                <x-themes.basic.loading-content/>
            </div>
            
            <!--Form-content-->
            <div>
                
                <!--Header-->
                    <div class="form-header flex items-center gap-2">
                        <div class="bg-gray-100 p-2 rounded-lg text-gray-600">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                              </svg>                              
                        </div>
                        <div class="flex flex-col">
                            <h2 x-text="__('complete_profile_header')"></h2>
                        </div>
                        
                    </div>

                <!--Form-control-->
                <div class="form-control">

                    <!--Group pagination-->
                    <div class="col-span-5 mt-4">
                        <x-themes.basic.forms.group-form-pagination :groups="'completeFormGroup'"/>
                    </div>

                    <div class="col-span-5 flex items-center justify-center">
                    
                    <div x-cloak x-show="completeFormGroup.page(1)" class="form-group w-full md:w-lg " x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
                        <div class="col-span-1 lg:col-span-4">
                            <h2 class="font-semibold text-lg text-gray-600" x-text="__('information_account')"></h2>
                        </div>
                        <div class="col-span-1 lg:col-span-4">
                            <label x-text="___(['form.field.nama','*'])"></label>
                            <x-themes.basic.labels.nametitle/>
                            <div class="mt-2">
                                <input x-model="completeForm.field.nama" type="text" id="nama" class="input">
                            </div>
                        </div>
                        <div class="col-span-1 lg:col-span-4">
                            <label x-text="___(['form.field.alamat','*'])"></label>
                            <div class="mt-2">
                                <textarea x-model="completeForm.field.alamat" type="text" id="alamat" class="input h-20"></textarea>
                            </div>
                        </div>
                        <div class="col-span-1 lg:col-span-4">
                            <label x-text="___(['form.field.kontak','*'])"></label>
                            <x-themes.basic.labels.phone-intl/>
                            <div class="mt-2">
                                <input x-model="completeForm.field.kontak" placeholder="628xxxxxxxx" type="text" id="kontak" class="input">
                            </div>
                        </div>
                        <div class="col-span-1 lg:col-span-4">
                            <label x-text="___(['form.field.bidang_ilmu','*'])"></label>
                            <div class="mt-2 outline-1 p-1 rounded-lg outline-gray-300"  id="bidang_ilmu">
                                <x-themes.basic.forms.combo-static :data="'comboGroup.store.bidang_ilmu'"/>
                            </div>
                        </div>
                        <div class="col-span-1 lg:col-span-4">
                            <label x-text="___(['form.field.profesi','*'])"></label>
                            <div class="mt-2">
                                <select class="input" x-model="completeForm.field.profesi" id="profesi">
                                    <option value=""></option>
                                    <option value="1">Dosen/Praktisi</option>
                                    <option value="0">Reguler, Mahasiswa/Umum</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-span-1 lg:col-span-4">
                            <label x-text="___(['form.field.referensi'])"></label>
                            <div class="mt-2">
                                <div class="mt-2 outline-1 p-1 rounded-lg outline-gray-300"  id="referensi">
                                    <x-themes.basic.forms.combo-static :data="'comboGroup.store.referensi'"/>
                                </div>
                            </div>
                        </div>
                        
                    </div>

                </div>

                    <div x-cloak x-show="completeFormGroup.page(2)" class="form-group" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
                        <div class="col-span-1 lg:col-span-4">
                            <h2 class="font-semibold text-lg text-gray-600" x-text="__('information_institution')"></h2>
                        </div>
                        <div class="col-span-1 lg:col-span-2">
                            <label x-text="___(['form.field.nama_institusi'])"></label>
                            <div class="mt-2">
                                <input x-model="completeForm.field.nama_institusi" type="text" id="nama_institusi" class="input">
                            </div>
                        </div>
                        <div class="col-span-1 lg:col-span-2">
                            <label x-text="___(['form.field.jenis_institusi'])"></label>
                            <div class="mt-2">
                                <div class="mt-2 outline-1 p-1 rounded-lg outline-gray-300"  id="jenis_institusi">
                                    <x-themes.basic.forms.combo-static :data="'comboGroup.store.institusi'"/>
                                </div>
                            </div>
                        </div>
                        <div class="col-span-1 lg:col-span-2">
                            <label x-text="___(['form.field.email_institusi'])"></label>
                            <div class="mt-2">
                                <input x-model="completeForm.field.email_institusi" type="text" id="email_institusi" class="input">
                            </div>
                        </div>
                        <div class="col-span-1 lg:col-span-2">
                            <label x-text="___(['form.field.alamat_institusi'])"></label>
                            <div class="mt-2">
                                <input x-model="completeForm.field.alamat_institusi" type="text" id="alamat_institusi" class="input">
                            </div>
                        </div>
                        <div class="col-span-1 lg:col-span-2">
                            <label x-text="___(['form.field.kota_institusi'])"></label>
                            <div class="mt-2">
                                <input x-model="completeForm.field.kota_institusi" type="text" id="kota_institusi" class="input">
                            </div>
                        </div>
                        <div class="col-span-1 lg:col-span-2">
                            <label x-text="___(['form.field.negara_institusi'])"></label>
                            <div class="mt-2">
                                <input x-model="completeForm.field.negara_institusi" type="text" id="negara_institusi" class="input">
                            </div>
                        </div>
                        <div class="col-span-1 lg:col-span-2">
                            <label x-text="___(['form.field.url_sinta'])"></label>
                            <div class="mt-2">
                                <input x-model="completeForm.field.url_sinta" type="text" id="url_sinta" class="input">
                            </div>
                        </div>
                    </div>
                    
                </div>
                
                <!--Alert-->
                <div x-cloak x-show="completeForm.errorForm">
                    <x-themes.basic.alert-form :form="'completeForm.errorForm'"></x-themes.basic.alert-form>
                </div>
                
            </div>
            
            <!--Form-navigation-->
            <div class="form-navigation mt-2">
                <div class="flex w-full justify-between">
                    <button x-cloak x-show="completeFormGroup.isFirst()" @click.prevent="backActionGroup" class="button-primary" x-text="__('pagination.previous')"></button>
                    <span></span>
                    <button @click.prevent="actionGroupForm" x-text="completeFormGroup.isLast()?__('pagination.next'):__('save')" class="button-primary"></button>
                </div>
            </div>
            
        </form>
    </div>
    </div>

</x-layouts.default>
<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('completeProfile',()=>({
            routes:{
                "account.completing-data":"/api/v1/account/completing-profile",
                "account.dashboard":"/dashboard"
            },
            init(){
                this.completeForm =  FormRequest(this.completeFormGroup.field())  

                api.get(`${app.static}ilmu.json`)
                .then(Res.statusCode(200,e=>this.comboGroup.setData('bidang_ilmu',e.data.data)))

                api.get(`${app.static}institusi.json`)
                .then(Res.statusCode(200,e=>this.comboGroup.setData('institusi',e.data.data)))

                api.get(`${app.static}referensi.json`)
                .then(Res.statusCode(200,e=>this.comboGroup.setData('referensi',e.data.data)))
            },
            completeFormGroup:FormGroup([
                ['nama','alamat','kontak','bidang_ilmu','profesi','referensi'],
                ['url_sinta','nama_institusi','jenis_institusi','email_institusi','alamat_institusi','kota_institusi','negara_institusi']           
             ]),
             comboGroup:Combo(['bidang_ilmu','institusi','referensi']),
             completeForm:{},
             load:Loader(['completing']),
             backActionGroup()
             {
                this.completeFormGroup.dec()
                if(this.completeForm.errorForm)
                {
                    this.completeForm.errorForm = null
                }
             },
             actionGroupForm()
             {
                this.completeForm.bind(this.$refs.completeFormRef)

                const configuredForm = {
                    nama:savedSchema.defaultString.refine(..._o.values(cz.fullNameTitle)),
                    alamat:savedSchema.defaultString,
                    kontak:savedSchema.defaultString,
                    bidang_ilmu:savedSchema.defaultString,
                    profesi:savedSchema.boolValue,
                    referensi:z.string().optional()
                }

                let schema = z.object({
                    ...configuredForm,
                })
                .strict()

                this.completeForm.bindSchema(schema);

                if(this.completeFormGroup.page(1))
                {          
                    this.completeForm.field.bidang_ilmu = this.comboGroup.getValue('bidang_ilmu')
                    
                    this.completeForm.group(this.completeFormGroup.group(1))
                    .then(e=>this.completeFormGroup.inc())                       
                }
                
                if(this.completeFormGroup.page(2))
                {
                    
                    const profesi = this.completeForm.field.profesi

                    const fields = {
                        nama_institusi:savedSchema.defaultString,
                        alamat_institusi:savedSchema.defaultString,
                        jenis_institusi:savedSchema.defaultString,
                        kota_institusi:savedSchema.defaultString,
                        negara_institusi:savedSchema.defaultString,
                        email_institusi:savedSchema.emailSchema,
                        url_sinta:savedSchema.defaultString
                    }

                    this.completeForm.field.jenis_institusi = this.comboGroup.getValue('institusi')

                    this.completeForm.field.referensi = this.comboGroup.getValue('referensi')
                  
                    this.completeForm.bindSchema(schema.extend(cz.requiredIf(!!Number(profesi),fields)));

                    this.completeForm.execute()
                    .then(e=>{       
                        
                        prompter.show('save')
                        .then(o=>{
                            if(o)
                            {
                                api.post(`${this.routes['account.completing-data']}`,e)   
                                .then(Res.statusCode(204,()=>{
                                    window.location.replace(this.routes['account.dashboard'])
                                }))                    
                                .catch(Res.errorValidation((error)=>this.completeForm.checkResponse(error.errors)))
                                .finally(()=>prompter.close())
                            }                            
                        })
                    })
                    
                }
                
             }
        }))
    })
</script>
