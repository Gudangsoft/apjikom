@once
@push('styles')
<link rel="stylesheet" href="{{asset('assets/css/flatpickr.min.css')}}">
@endpush

@push('scripts')
<script src="{{asset('assets/js/flatpickr.min.js')}}"></script>
<script src="{{asset('assets/js/dayjs/dayjs.min.js')}}"></script>
<script src="{{asset('assets/js/dayjs/duration.min.js')}}"></script>
<script src="{{asset('assets/js/dayjs/utc.min.js')}}"></script>
<script src="{{asset('assets/js/dayjs/timezone.min.js')}}"></script>
<script src="{{asset('assets/js/dayjs/relativeTime.min.js')}}"></script>
@endpush
@endonce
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
    <section :class="[!load.initial && 'content-dashboard p-0! sm:p-6! relative']">

        <!--Loading-asosiasi.index-->
        <div x-cloak x-show="load.initial"><x-themes.basic.loading-page/></div>

        <!--List Sempro-->
        <div x-cloak x-show="views=='show'" class="p-4">

            <!--lists-->
            <div x-cloak x-show="(!load['sempro.index'] && !load.initial )" class="flex flex-col gap-2">

                <!--Title-->
                <div class="col-span-2 flex justify-between items-end">
                    <div class="flex items-center gap-2">
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                <path fill-rule="evenodd" d="M6 4.75A.75.75 0 0 1 6.75 4h10.5a.75.75 0 0 1 0 1.5H6.75A.75.75 0 0 1 6 4.75ZM6 10a.75.75 0 0 1 .75-.75h10.5a.75.75 0 0 1 0 1.5H6.75A.75.75 0 0 1 6 10Zm0 5.25a.75.75 0 0 1 .75-.75h10.5a.75.75 0 0 1 0 1.5H6.75a.75.75 0 0 1-.75-.75ZM1.99 4.75a1 1 0 0 1 1-1H3a1 1 0 0 1 1 1v.01a1 1 0 0 1-1 1h-.01a1 1 0 0 1-1-1v-.01ZM1.99 15.25a1 1 0 0 1 1-1H3a1 1 0 0 1 1 1v.01a1 1 0 0 1-1 1h-.01a1 1 0 0 1-1-1v-.01ZM1.99 10a1 1 0 0 1 1-1H3a1 1 0 0 1 1 1v.01a1 1 0 0 1-1 1h-.01a1 1 0 0 1-1-1V10Z" clip-rule="evenodd" />
                            </svg>                        
                        </div>
                        <h2 class="text-xl font-semibold my-2 text-gray-600"  x-text="___(['list','Seminar & Prosiding'])"></h2>
                    </div>
                    <div>
                        <button @click="fetchSempro" class="text-gray-600 p-2 hover:cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                <path fill-rule="evenodd" d="M4.755 10.059a7.5 7.5 0 0 1 12.548-3.364l1.903 1.903h-3.183a.75.75 0 1 0 0 1.5h4.992a.75.75 0 0 0 .75-.75V4.356a.75.75 0 0 0-1.5 0v3.18l-1.9-1.9A9 9 0 0 0 3.306 9.67a.75.75 0 1 0 1.45.388Zm15.408 3.352a.75.75 0 0 0-.919.53 7.5 7.5 0 0 1-12.548 3.364l-1.902-1.903h3.183a.75.75 0 0 0 0-1.5H2.984a.75.75 0 0 0-.75.75v4.992a.75.75 0 0 0 1.5 0v-3.18l1.9 1.9a9 9 0 0 0 15.059-4.035.75.75 0 0 0-.53-.918Z" clip-rule="evenodd" />
                            </svg>                                  
                        </button>
                    </div>
                </div>

                <!--Navigation-->
                <div  class="flex flex-col gap-2 border-b border-gray-300 my-2">
                    <!--Search-->
                    <div class="flex gap-3 bg-gray-100 p-2 rounded-lg border-gray-300 border">
                        <input type="text" x-model="userQuery.search" placeholder="nama" class="input max-w-64">
                        <button x-show="userQuery.search" @click="clear"  class="button-optional" x-text="__('form.clear')"></button>
                        <button @click.prevent="search" class="button-primary gap-x-2">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4 text-gray-600">
                                <path fill-rule="evenodd" d="M9.965 11.026a5 5 0 1 1 1.06-1.06l2.755 2.754a.75.75 0 1 1-1.06 1.06l-2.755-2.754ZM10.5 7a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" clip-rule="evenodd" />
                              </svg>
                            <p  x-text="__('form.search')"></p>
                        </button>
                    </div>
                    <!--Filter-date-->
                    <div class="flex flex-col gap-2">
                        
                        <div class="flex items-end flex-col sm:flex-row gap-1">
                            <div class="flex gap-2">
                                <div class="flex gap-x-1 flex-col sm:flex-row items-center">
                                    <label class="text-gray-600 text-sm flex gap-1 py-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                            <path fill-rule="evenodd" d="M5.75 2a.75.75 0 0 1 .75.75V4h7V2.75a.75.75 0 0 1 1.5 0V4h.25A2.75 2.75 0 0 1 18 6.75v8.5A2.75 2.75 0 0 1 15.25 18H4.75A2.75 2.75 0 0 1 2 15.25v-8.5A2.75 2.75 0 0 1 4.75 4H5V2.75A.75.75 0 0 1 5.75 2Zm-1 5.5c-.69 0-1.25.56-1.25 1.25v6.5c0 .69.56 1.25 1.25 1.25h10.5c.69 0 1.25-.56 1.25-1.25v-6.5c0-.69-.56-1.25-1.25-1.25H4.75Z" clip-rule="evenodd" />
                                        </svg>
                                        <span class="lg:hidden">
                                            Buka
                                        </span>
                                    </label>
                                    <div>
                                        <input id="startDate" x-model="filterQuery.date.startDate" type="text" class="input">
                                    </div>
                                </div>
                                <div class="flex gap-x-1 flex-col sm:flex-row  items-center">
                                    <label class="text-gray-600 text-sm flex gap-1 py-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                            <path fill-rule="evenodd" d="M5.75 2a.75.75 0 0 1 .75.75V4h7V2.75a.75.75 0 0 1 1.5 0V4h.25A2.75 2.75 0 0 1 18 6.75v8.5A2.75 2.75 0 0 1 15.25 18H4.75A2.75 2.75 0 0 1 2 15.25v-8.5A2.75 2.75 0 0 1 4.75 4H5V2.75A.75.75 0 0 1 5.75 2Zm-1 5.5c-.69 0-1.25.56-1.25 1.25v6.5c0 .69.56 1.25 1.25 1.25h10.5c.69 0 1.25-.56 1.25-1.25v-6.5c0-.69-.56-1.25-1.25-1.25H4.75Z" clip-rule="evenodd" />
                                        </svg>   
                                        <span class="lg:hidden">
                                            Selesai
                                        </span>                                   
                                    </label>
                                    <div>
                                        <input id="endDate" x-model="filterQuery.date.endDate" type="text" class="input">
                                    </div>
                                </div>
                            </div>
                            <div class="w-full sm:w-fit"> 
                                <button @click="filterData" class="button-primary-indigo flex items-center justify-center w-full lg:w-fit border">
                                    <div class="flex items-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                            <path fill-rule="evenodd" d="M2.628 1.601C5.028 1.206 7.49 1 10 1s4.973.206 7.372.601a.75.75 0 0 1 .628.74v2.288a2.25 2.25 0 0 1-.659 1.59l-4.682 4.683a2.25 2.25 0 0 0-.659 1.59v3.037c0 .684-.31 1.33-.844 1.757l-1.937 1.55A.75.75 0 0 1 8 18.25v-5.757a2.25 2.25 0 0 0-.659-1.591L2.659 6.22A2.25 2.25 0 0 1 2 4.629V2.34a.75.75 0 0 1 .628-.74Z" clip-rule="evenodd" />
                                        </svg>
                                        <span >Filter</span>
                                    </div>
                                </button>
                            </div>
                            
                        </div>

                        <div x-cloak x-show="filterQuery.data" :class="filterQuery?.data||'my-6'">
                            <div class="my-4">
                                <template x-for="query in filterQuery.data">
                                    <button @click="clearQuery(query)" class="border border-gray-300 text-gray-600 px-4 relative hover:cursor-pointer rounded-full">
                                        <span class="absolute -right-2 -top-2 text-gray-700">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16ZM8.28 7.22a.75.75 0 0 0-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 1 0 1.06 1.06L10 11.06l1.72 1.72a.75.75 0 1 0 1.06-1.06L11.06 10l1.72-1.72a.75.75 0 0 0-1.06-1.06L10 8.94 8.28 7.22Z" clip-rule="evenodd" />
                                            </svg>
                                            
                                        </span>
                                        <span x-text="query"></span>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                <!--Empty list-->
                <div x-cloak x-show="!load['sempro.index'] && !load.initial && !semproData?.data?.data?.length">
                    <x-themes.basic.empty-state/>
                </div>

                <!--Content-->
                <div x-cloak x-show="(!load['sempro.index'] && !load.initial ) && semproData?.data?.data?.length" class="rounded-lg col-span-2 md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <template x-for="data in semproData?.data?.data">
                        <div class="col-span-1 border border-gray-300 rounded flex flex-col gap-4">
                            <a href="#" @click="editSempro(data)" x-text="data.judul"></a>
                            <p x-text="data.asosiasi_label"></p>
                            <p x-text="data.jenis_label"></p>
                            <p x-text="data.tgl_buka"></p>
                            <p x-text="data.tgl_selesai"></p>
                        </div>
                    </template>
                </div>

            </div>

        </div>

        <!--Create||Update-->
        <div x-cloak x-show="views=='add'||views=='update'">
            
            <!--Back-->
            <button @click="showPage" class="p-4 sm:p-0 sm:mb-6">
                <x-themes.basic.forms.back-button/>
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
                            <x-themes.basic.forms.group-form-pagination :groups="'formGroup'"/>
                        </div>
    
                        <!--Group-1-->
                        <div x-cloak x-show="formGroup.page(1)" class="col-span-5 grid grid-cols-1 lg:grid-cols-4 gap-2 lg:gap-y-2 lg:gap-x-4 sm:p-4 sm:mx-12">
                            <div class="col-span-1 lg:col-span-4">
                                <h2 class="font-semibold text-lg text-gray-600">Rincian</h2>
                            </div>

                            <div class="col-span-1 lg:col-span-4">
                                <label x-text="___(['form.field.judul','*'])"></label>
                                <div class="mt-2">
                                    <textarea class="input" x-model="semproForm.field.judul" id="judul"></textarea>
                                </div>
                            </div>

                            <div class="col-span-1 lg:col-span-2" >         
                                <label x-text="___(['form.field.asosiasi_id','*'])"></label>
                                <div class="mt-2 input rounded p-2 " id="asosiasi_id">
                                    <x-themes.basic.comboboxes  :combo="'comboData'"/>
                                </div>
                            </div>
                            
                            <div class="col-span-1 lg:col-span-2">         
                                <label x-text="___(['form.field.jenis','*'])"></label>
                                <div class="mt-2">
                                    <select class="input" x-model="semproForm.field.jenis" id="jenis">
                                        <option>Seminar & Prosiding</option>
                                        <option value="1">Prosiding</option>
                                        <option value="2">Seminar</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-span-1 lg:col-span-2">
                                <label x-text="___(['form.field.tgl_buka','*'])"></label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.tgl_buka" type="text" id="tgl_buka" class="input">
                                </div>
                            </div>
                            <div class="col-span-1 lg:col-span-2">
                                <label x-text="___(['form.field.tgl_selesai','*'])"></label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.tgl_selesai" type="text" id="tgl_selesai" class="input">
                                </div>
                            </div>
                            <div class="col-span-1 lg:col-span-2">
                                <label x-text="___(['form.field.lokasi'])"></label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.lokasi" type="text" id="lokasi" class="input">
                                </div>
                            </div>
                            <div class="col-span-1 lg:col-span-2">
                                <label x-text="__('form.field.kontak')"></label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.kontak" type="text" id="kontak" class="input">
                                </div>
                            </div>
                            <div class="col-span-1 lg:col-span-2">
                                <label x-text="__('form.field.narahubung')"></label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.narahubung" type="text" id="narahubung" class="input">
                                </div>
                            </div>
                            <div class="col-span-1 lg:col-span-2">
                                <label x-text="__('form.field.rekening')"></label>
                                <div class="mt-2">
                                    <textarea x-model="semproForm.field.rekening" type="text" id="rekening" class="input"></textarea>
                                </div>
                            </div>
                        </div>

                        <!--Group-2-->
                        <div x-cloak x-show="formGroup.page(2)" class="col-span-5 grid grid-cols-1 lg:grid-cols-4 gap-2 lg:gap-y-2 lg:gap-x-4 sm:p-4 sm:mx-12">
                            <div class="col-span-1 lg:col-span-4">
                                <h2 class="font-semibold text-lg text-gray-600">Biaya</h2>
                            </div>
                            <div class="col-span-1 lg:col-span-2">
                                <label x-text="__('form.field.pemakalah_dosen')"></label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.pemakalah_dosen" type="text" id="pemakalah_dosen" class="input">
                                </div>
                            </div>
                            <div class="col-span-1 lg:col-span-2">
                                <label  x-text="__('form.field.pemakalah_mahasiswa')"></label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.pemakalah_mahasiswa" type="text" id="pemakalah_mahasiswa" class="input">
                                </div>
                            </div>
                            <div class="col-span-1 lg:col-span-2">
                                <label  x-text="__('form.field.pemakalah_umum')"></label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.pemakalah_umum" type="text" id="pemakalah_umum" class="input">
                                </div>
                            </div>
                            <div class="col-span-1 lg:col-span-2">
                                <label  x-text="__('form.field.peserta')"></label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.peserta" type="text" id="peserta" class="input">
                                </div>
                            </div>
                        </div>

                        <!--Group-3-->
                        <div x-cloak x-show="formGroup.page(3)" class="col-span-5 grid grid-cols-1 lg:grid-cols-4 gap-2 lg:gap-y-2 lg:gap-x-4 sm:p-4 sm:mx-12">
                            <div class="col-span-1 lg:col-span-4">
                                <h2 class="font-semibold text-lg text-gray-600">Bantuan</h2>
                            </div>
                            <div class="col-span-1 lg:col-span-2">
                                <label x-text="__('form.field.url_panduan')"></label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.url_panduan" type="text" id="url_panduan" class="input">
                                </div>
                            </div>
                            <div class="col-span-1 lg:col-span-2">
                                <label  x-text="__('form.field.url_template')"></label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.url_template" type="text" id="url_template" class="input">
                                </div>
                            </div>
                            <div class="col-span-1 lg:col-span-2">
                                <label  x-text="__('form.field.url_grup_wa')"></label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.url_grup_wa" type="text" id="url_grup_wa" class="input">
                                </div>
                            </div>
                            <div class="col-span-1 lg:col-span-2">
                                <label  x-text="__('form.field.url_terbit_jurnal')"></label>
                                <div class="mt-2">
                                    <input x-model="semproForm.field.url_terbit_jurnal" type="text" id="url_terbit_jurnal" class="input">
                                </div>
                            </div>
                        </div>

                        <!--Group-4-->
                        <div x-cloak x-show="formGroup.page(4)" class="col-span-5 grid grid-cols-1 lg:grid-cols-4 gap-2 lg:gap-y-2 lg:gap-x-4 sm:p-4 sm:mx-12">
                            
                            <!--Brosur-->
                            <div>
                                <label>Brosur</label>
                                <input type="file" hidden>
                                <img :src="semproEdit.brosur||'/assets/placeholder.png'" alt="">
                                <button class="button-primary">Upload</button>
                            </div>

                            <!--Deskripsi-->
                            <div class="sm:col-span-5 pt-0 px-2" x-cloak x-show="true">
                                <label x-text="__('form.field.deskripsi')"></label>
                                <x-themes.basic.forms.text-editor :editor="'editorConfig'"/>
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
                        <button x-cloak x-show="formGroup.isFirst()" @click.prevent="backActionGroup" class="button-primary" x-text="__('pagination.previous')"></button>
                    </div>
                    <div class="flex gap-2">
                        <button @click.prevent="showPage" x-text="__('back')" class="button-optional"></button>
                        <button @click.prevent="actionGroupForm" x-text="formGroup.isLast()?__('pagination.next'):views=='add'?__('save'):__(views)" class="button-primary"></button>
                    </div>
                </div>

            </form>
        </div> 
    </section>
</div>
</x-themes.basic.dashboard>
<script>

    flatpickr("#startDate",{dateFormat:"d-m-Y",minDate:'today'})
    flatpickr("#endDate",{dateFormat:"d-m-Y",minDate:'today'})
    flatpickr("#tgl_buka",{dateFormat:"d-m-Y",minDate:'today',defaultDate:'today'})
    flatpickr("#tgl_selesai",{dateFormat:"d-m-Y",minDate:'today',defaultDate:'today'})
    dayjs.extend(window.dayjs_plugin_utc)
    dayjs.extend(window.dayjs_plugin_timezone)
    dayjs.tz.setDefault('Asia/Jakarta')
    const df = ()=>dayjs().tz()
    window.df = df
    document.addEventListener('alpine:init',()=>{
        Alpine.data('sempro',()=>({
            routes:{
                "admin.libraries.index":"/api/admin/libraries",
                "admin.texteditor-upload":"/api/admin/texteditor-upload",
                "admin.texteditor-copy":"/api/admin/texteditor-copy",
                "admin.sempro-asosiasi":"/api/admin/sempro-asosiasi",
                "admin.sempro.index":"/api/admin/sempro",
                "admin.sempro.store":"/api/admin/sempro",
                "admin.sempro.update":"/api/admin/sempro"
            },
            initVar(key)
            {
                const actions = {
                    userQuery:()=>{
                        this.userQuery={
                            search:'',
                            currentPage:1
                        }
                    },
                    filterQuery:()=>{
                        this.filterQuery={
                            data:[],
                            date:{
                                startDate:df().format('DD-MM-YYYY'),
                                endDate:df().format('DD-MM-YYYY')
                            }
                        }
                    }             
                } 
                Actionable(actions,key)
            },
            init()
            {
                this.initVar()   
                this.semproForm = FormRequest(this.formGroup.field())                   
                this.comboData = ComboBox(this.routes['admin.sempro-asosiasi'],'id','nama')
                this.editorConfig = TextEditor(this.routes['admin.libraries.index'])
                this.editorConfig.reset()
                this.fetchSempro(true)         
            },
            formGroup:FormGroup([
                ['judul','jenis','tgl_buka','tgl_selesai','lokasi','rekening','asosiasi_id','kontak','narahubung'],
                ['pemakalah_dosen','pemakalah_mahasiswa','pemakalah_umum','peserta'],
                ['url_panduan','url_template','url_grup_wa','url_terbit_jurnal'],
                ['deskripsi']
            ]),
            search(){
                this.userQuery.currentPage=1
                this.fetchSempro()
            },
            clear()
            {
                this.userQuery.search = ''
                this.fetchSempro(true)
            },
            filterQuery:{},
            clearQuery(query)
            {
                this.filterQuery.data = this.filterQuery.data.filter(e=>e!==query)

                this.initVar(['filterQuery'])

                this.fetchSempro(true)

            },
            addQuery(query)
            {
                if(!this.filterQuery.data.includes(query))
                {
                    this.filterQuery.data.push(query)
                }
            },
            filterData()
            {
                const startDate = this.filterQuery.date.startDate
                const endDate = this.filterQuery.date.endDate

                if(startDate && endDate)
                {
                    if(Str.date(startDate) > Str.date(endDate))
                    {
                        return notification('',"Tanggal tidak valid",'warning')
                    }

                    this.addQuery('date')

                    this.fetchSempro(true)
                    
                }
            },
            userQuery:{},
            configEditor:{},
            views:'show',
            switchView(view)
            {
                this.views = view
            },
            load:Loader(['actionSempro','initial','sempro.index']),
            backActionGroup()
            {
                this.formGroup.dec()
                if(this.semproForm.errorForm)
                {
                    this.semproForm.errorForm = null
                }
            },
            actionGroupForm()
            {                
                this.semproForm.bind(this.$refs.semproFormRef)

                const configuredForm = {
                    judul:savedSchema.defaultString,
                    tgl_buka:savedSchema.dateIndo,
                    tgl_selesai:savedSchema.dateIndo,
                    jenis:z.coerce.number(),
                    asosiasi_id:z.string(),
                    pemakalah_dosen:savedSchema.amountLimit(1000,10000000),
                    pemakalah_mahasiswa:savedSchema.amountLimit(1000,10000000),
                    pemakalah_umum:savedSchema.amountLimit(1000,10000000),
                    peserta:savedSchema.amountLimit(1000,10000000),
                    deskripsi:savedSchema.markdownSchema.optional()
                }

                const additionalForm = _o.keys(this.semproForm.field).filter(f=>!_o.keys(configuredForm).includes(f))

                const schema = z.object({
                    ...configuredForm,
                    ...Object.fromEntries(additionalForm.map(key=>[key,savedSchema.defaultString.optional()]))
                }).strict();

                this.semproForm.bindSchema(schema);                
                                
                if(this.formGroup.page(1))
                {                        
                    this.semproForm.field.asosiasi_id = this.comboData.selected?.id
                    
                    this.semproForm.group(this.formGroup.group(1))
                    .then(e=>{
                        
                        let tanggal = _o.pick(e,['tgl_buka','tgl_selesai'])
                        
                        if(Str.date(tanggal.tgl_buka) > Str.date(tanggal.tgl_selesai))
                        {
                            this.semproForm.customError('tgl_buka','Tanggal buka tidak boleh lebih dari tanggal selesai')
                        }
                        
                        this.formGroup.inc()
                    })
                    
                }
                if(this.formGroup.page(2))
                {
                    this.semproForm.group(this.formGroup.group(2))
                    .then(e=>{
                        this.formGroup.inc()
                    })
                }
                
                if(this.formGroup.page(3))
                {   
                    this.semproForm.execute()
                    .then(e=>{                        
                        if(this.views=='add')
                        {
                            this.load.toggle('actionSempro')
                            api.post(this.routes['admin.sempro.store'],e)
                            .then(Res.statusCode(202,(data)=>{
                                this.views = 'update'
                                this.formGroup.inc()
                                notification('',__('created_success',{name:__('schedule')}))
                                this.editSempro(data.data?.message);
                                this.fetchSempro()
                                
                            }))
                            .catch(Res.errorValidation((error)=>this.semproForm.checkResponse(error.errors))) 
                            .then(()=>this.load.toggle('actionSempro'))                    
                        }

                        if(this.views=='update')
                        {
                            this.formGroup.inc()
                        }    
                    })
                }

                if(this.formGroup.page(4))
                {
                    this.semproForm.field.deskripsi=this.editorConfig.getValue()  

                    this.semproForm.execute()
                        .then(data=>{
                            
                            this.load.toggle('actionSempro')
                            api.put(`${this.routes['admin.sempro.update']}/${this.semproEdit.id}`,data)
                            .then(Res.statusCode(204,(data)=>{
                                notification('',__('updated_data'))
                                this.fetchSempro()
                                this.showPage()
                                up()
                            }))   
                            .finally(this.load.toggle('actionSempro'))   
                        })                    
                }
            },
            fetchSempro(initial=false)
            {
                let params = new URLSearchParams()
                
                params.append('page',this.userQuery.currentPage)
                
                if(this.userQuery.search!=='')
                {
                    params.append('search',this.userQuery.search)
                }

                console.log(params);
                

                const startDate = this.filterQuery.date.startDate
                const endDate = this.filterQuery.date.endDate

                if(startDate && endDate && this.filterQuery.data.includes('date'))
                {
                    params.append('startDate',startDate)
                    params.append('endDate',endDate)
                }


                this.load.init(initial,'sempro.index')
                api.get(`${this.routes['admin.sempro.index']}?${params}`)
                .then(Res.statusCode(200,e=>{
                    this.semproData = e
                    // this.semproEdit =e.data.data[0];
                    // this.syncForm(this.semproEdit)
                    
                }))
                .finally(()=>this.load.init(initial,'sempro.index'))
            },
            syncForm(data)
            {
                _o.keys(this.semproForm.field).map(e=>{
                    this.semproForm.field[e]= data[e]
                })       
                                
                this.comboData.valued(data['asosiasi_id'],data['asosiasi_label'])   
                this.editorConfig.setValue(data['deskripsi']??'') 
            },
            editSempro(data)
            {
                this.switchView('update')
                this.semproEdit = data
                this.syncForm(data)
                this.editorConfig.setUpload(this.routes['admin.texteditor-upload']+`/sempro/${this.semproEdit.id}`)
                this.editorConfig.setCopy(this.routes['admin.texteditor-copy']+`/sempro/${this.semproEdit.id}`)        
            },
            showPage()
            {
                this.switchView('show')
                up()               
                this.semproForm.reset()
                this.semproEdit = {}
                this.comboData.reset()
                this.formGroup.reset()
                this.editorConfig.reset() 
            },
            comboData:null,
            semproData:[],
            semproForm:null,
            semproEdit:{}
        }))
    })
</script>