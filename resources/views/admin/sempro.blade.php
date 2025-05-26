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
<script src="{{asset('assets/js/dayjs/customParseFormat.min.js')}}"></script>
@endpush
@endonce
<x-themes.basic.dashboard :menu="$menu">
<div x-data="sempro" class="main-area">

    <!--Dialogs-->
    <div>            
        <!--Create-->
        <template x-teleport="#dialog-content">
            <div x-show="dialogs.content=='filter'" x-transition class="relative bg-white rounded-lg w-full sm:max-w-lg">
                
                <!--Content placeholder-->
                <div>

                    <!--Header-->
                    <div class="flex p-4 border-b border-gray-300 justify-between items-center w-full">
                        <div class="flex items-center gap-2">
                            <div class="bg-gray-100 p-2 rounded">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                    <path d="M17 2.75a.75.75 0 0 0-1.5 0v5.5a.75.75 0 0 0 1.5 0v-5.5ZM17 15.75a.75.75 0 0 0-1.5 0v1.5a.75.75 0 0 0 1.5 0v-1.5ZM3.75 15a.75.75 0 0 1 .75.75v1.5a.75.75 0 0 1-1.5 0v-1.5a.75.75 0 0 1 .75-.75ZM4.5 2.75a.75.75 0 0 0-1.5 0v5.5a.75.75 0 0 0 1.5 0v-5.5ZM10 11a.75.75 0 0 1 .75.75v5.5a.75.75 0 0 1-1.5 0v-5.5A.75.75 0 0 1 10 11ZM10.75 2.75a.75.75 0 0 0-1.5 0v1.5a.75.75 0 0 0 1.5 0v-1.5ZM10 6a2 2 0 1 0 0 4 2 2 0 0 0 0-4ZM3.75 10a2 2 0 1 0 0 4 2 2 0 0 0 0-4ZM16.25 10a2 2 0 1 0 0 4 2 2 0 0 0 0-4Z" />
                                </svg>
                            </div>
                            <h2 class="font-semibold text-gray-600" x-text="__('filter')"></h2>
                        </div>
                        <!--Close-->
                        <div>
                            <button @click="filterDialog" class="hover:cursor-pointer m-2 text-gray-600">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-6">
                                    <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
                                </svg>
                                
                            </button>
                        </div>
                    </div>

                    <!--Filter-->
                    <div class="flex flex-col mt-6 gap-1">
                        
                        <!--Content-->
                        <div class="grid grid-cols-2 gap-2 w-full sm:max-w-sm sm:m-auto px-2">
                            <div class="col-span-1 flex-col">
                                <label class="text-gray-600 text-sm flex gap-1 py-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                        <path fill-rule="evenodd" d="M5.75 2a.75.75 0 0 1 .75.75V4h7V2.75a.75.75 0 0 1 1.5 0V4h.25A2.75 2.75 0 0 1 18 6.75v8.5A2.75 2.75 0 0 1 15.25 18H4.75A2.75 2.75 0 0 1 2 15.25v-8.5A2.75 2.75 0 0 1 4.75 4H5V2.75A.75.75 0 0 1 5.75 2Zm-1 5.5c-.69 0-1.25.56-1.25 1.25v6.5c0 .69.56 1.25 1.25 1.25h10.5c.69 0 1.25-.56 1.25-1.25v-6.5c0-.69-.56-1.25-1.25-1.25H4.75Z" clip-rule="evenodd" />
                                    </svg>
                                    <span x-text="__('form.field.tgl_buka')"></span>
                                </label>
                                <div>
                                    <input id="startDate" x-ref="startDate" x-model="query.data.startDate" type="date" class="input">
                                </div>
                            </div>
                            <div class="col-span-1 flex-col ">
                                <label class="text-gray-600 text-sm flex gap-1 py-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                        <path fill-rule="evenodd" d="M5.75 2a.75.75 0 0 1 .75.75V4h7V2.75a.75.75 0 0 1 1.5 0V4h.25A2.75 2.75 0 0 1 18 6.75v8.5A2.75 2.75 0 0 1 15.25 18H4.75A2.75 2.75 0 0 1 2 15.25v-8.5A2.75 2.75 0 0 1 4.75 4H5V2.75A.75.75 0 0 1 5.75 2Zm-1 5.5c-.69 0-1.25.56-1.25 1.25v6.5c0 .69.56 1.25 1.25 1.25h10.5c.69 0 1.25-.56 1.25-1.25v-6.5c0-.69-.56-1.25-1.25-1.25H4.75Z" clip-rule="evenodd" />
                                    </svg>   
                                    <span x-text="__('form.field.tgl_selesai')"></span>                                   
                                </label>
                                <div>
                                    <input id="endDate"  x-ref="endDate" x-model="query.data.endDate"   type="date" class="input">
                                </div>
                            </div>
                        </div>

                        <!--Action-->
                        <div class="flex bg-gray-100 px-3 py-2 rounded-b justify-end mt-4"> 
                            <button @click="filterData" class="button-primary flex items-center justify-center">
                                <div class="flex gap-1 items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
                                      </svg>
                                      
                                    <span x-text="__('apply')"></span>
                                </div>
                            </button>
                        </div>
                    </div>

                </div>
            </div>
        </template>
        
    </div>

    <!--Main Navigation-->
    <nav class="flex gap-3">
        <a href="#" class="button-primary" x-cloak x-show="views=='show'" @click.prevent="switchView('add')" >
            
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            
            <p x-text="___(['add','schedule'])"></p>
        </a>
    </nav>

    <!--Loading-initial-->
    <div x-cloak x-show="load.initial"><x-themes.basic.loading-page/></div>
    
    <!--Content-dashboard-->
    <section x-cloak x-show="!load.initial" class="content-dashboard">

        <!--List Sempro-->
        <div x-cloak x-show="views=='show'" class="flex flex-col gap-2 relative ds-show" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >

            <!--Loading-index-->
            <div x-cloak x-show="load['sempro.index']"><x-themes.basic.loading-content/></div>

            <!--Title-->
            <div @title_action="resetPage">
                <x-themes.basic.pages.title title="___(['list','sempro'])" />
            </div>

            <!--Navigation-->
            <div  class="flex flex-col gap-2 my-2">

                <!--Search-->
                <div class="flex gap-3 bg-gray-100 p-2 rounded-lg">
                    <div class="lg:w-96" @search="search($event.detail)">
                        <x-themes.basic.forms.searchbar/>
                    </div>
                </div>
                
                <!--Filter-button-dialog-->
                <div class="flex gap-1">

                    <button @click="filterDialog" class="button-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z" />
                          </svg>
                          
                        <p class="text-gray-600 font-semibold">Filter</p>
                    </button>
                </div>

                <!--Filter-page-->
                <div @refresh="fetchSempro">
                    <x-themes.basic.forms.filter-view :query="'query'"/>
                </div>
                
            </div>

            <!--Empty list-->
            <div x-cloak x-show="!semproData?.data?.data?.length">
                <x-themes.basic.empty-state/>
            </div>

            <!--Content-->
            <div x-cloak x-show="semproData?.data?.data?.length" class="rounded-lg col-span-2 md:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-4">
                <template x-for="data in semproData?.data?.data">
                    <div class="col-span-1 md:col-span-1 card flex flex-col ">
                        
                        <!--brosur-->
                        <div  @click.prevent="detailSempro(data)" :class="data.brosur_preview?'bg-cover bg-center':'items-center'" :style="`background-image:url(${data.brosur_preview?data.brosur_preview:''})`" class="h-56 relative lg:h-80 hover:cursor-pointer flex justify-center">
                            <img x-cloak x-show="!data.brosur_preview" :src="app.defaultCamera" class="w-16" alt="">

                            <div x-data="{status:reader(data)}" class="bottom-0 w-full shadow absolute">

                                <div
                                :class="[
                                status === 'upcoming' ? 'text-indigo-950 bg-indigo-100' :
                                status === 'ongoing' ? 'text-green-900 bg-green-100' :
                                'text-red-900 bg-red-100'
                                ]"
                                class="flex items-center justify-end gap-1 p-3">
                                        <svg
                                        :class="[
                                        status === 'upcoming' ? 'text-indigo-400/60' :
                                        status === 'ongoing' ? 'text-green-400/60' :
                                        'text-red-400/60'
                                        ]" 
                                        class="w-3 h-3 fill-current"
                                        viewBox="0 0 8 8"
                                        xmlns="http://www.w3.org/2000/svg"
                                        >
                                        <circle cx="4" cy="4" r="4" />
                                        </svg>
                                    <p class="text-sm "  x-text="__(status)" ></p>
                                </div>

                        </div>
                        </div>
                        
                        <!--label-->
                        <div x-data="{status:reader(data)}" class="relative p-2">
                            <p class="bg-white rounded-r-full text-gray-600 shadow  font-semibold absolute left-0 -top-6 p-2 px-6" x-text="data.jenis_label"></p>
                        </div>
                        
                        <!--Detail-->
                        <div class="p-2 flex flex-col gap-2">
                            <a class="font-semibold text-gray-600 hover:underline" href="#" @click.prevent="detailSempro(data)" x-text="Str.limit(data.judul,100)"></a>
                            <div class="flex flex-col gap-1 text-gray-500">
                                <div class="flex gap-1" :class="data?.asosiasi_label.length<100?'items-center':'items-start'">
                                    <x-themes.basic.avatar :image="'data.asosiasi_logo?data.asosiasi_logo:app.organisationImage'"/>
                                    <p x-text="data?.asosiasi_label"></p>
                                </div>

                                <div class="flex flex-col  gap-1 mx-10">
                                    <div class="flex gap-1 items-center">
                                        <span class="text-gray-400">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                                            </svg>
                                        </span>
                                        <div class="text-sm font-semibold flex items-center gap-2 py-1.5">
                                            <p x-text="dayjs(data.tgl_buka,'DD-MM-YYYY').format('DD MMMM YYYY')"></p>
                                            <span>-</span>
                                            <p x-text="dayjs(data.tgl_selesai,'DD-MM-YYYY').format('DD MMMM YYYY')"></p>
                                        </div>
                                    </div>
                                    <div class="flex gap-1 items-center">
                                        <span class="text-gray-400">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                            </svg>
                                            
                                        </span>
                                        <div class="text-sm font-semibold">
                                            0 orang
                                        </div>
                                    </div>
                                    <div>
                                        <p class="p-1 px-2 border w-fit">Unlocked</p>
                                    </div>
                                </div>

                            </div>
                        </div>
                        
                        <div class="flex-grow flex place-items-end ">
                            <div class="card-navigation w-full gap-1 flex justify-between">
                                <div>

                                    <button class="button-primary" @click="editSempro(data)">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                            <path d="m5.433 13.917 1.262-3.155A4 4 0 0 1 7.58 9.42l6.92-6.918a2.121 2.121 0 0 1 3 3l-6.92 6.918c-.383.383-.84.685-1.343.886l-3.154 1.262a.5.5 0 0 1-.65-.65Z" />
                                            <path d="M3.5 5.75c0-.69.56-1.25 1.25-1.25H10A.75.75 0 0 0 10 3H4.75A2.75 2.75 0 0 0 2 5.75v9.5A2.75 2.75 0 0 0 4.75 18h9.5A2.75 2.75 0 0 0 17 15.25V10a.75.75 0 0 0-1.5 0v5.25c0 .69-.56 1.25-1.25 1.25h-9.5c-.69 0-1.25-.56-1.25-1.25v-9.5Z" />
                                        </svg>
                                        <span  x-text="__('edit')"></span>
                                    </button>
                                    <button class="button-primary" @click="editSempro(data)">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 0 1 1.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.559.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.894.149c-.424.07-.764.383-.929.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 0 1-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.398.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 0 1-.12-1.45l.527-.737c.25-.35.272-.806.108-1.204-.165-.397-.506-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.108-1.204l-.526-.738a1.125 1.125 0 0 1 .12-1.45l.773-.773a1.125 1.125 0 0 1 1.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>
                                        
                                        <span  x-text="__('configure')"></span>
                                    </button>
                                </div>
                                
                                <button @click="deleteSempro(data.id)" class="button-optional underline px-3" x-text="__('delete')" ></button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!--Pagination-->
            <div x-cloak x-show="semproData?.data?.data?.length"  class="border-t border-gray-300 my-2">
                <x-themes.basic.pagination :data="'semproData.data'" :nav="'userNav'"/>
            </div>

        </div>

        <!--Create||Update-->
        <div x-cloak x-show="views=='add'||views=='update'" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"  class="ds-form">

            <!--Back-->
            <button @click="showPage" class="back-button-content">
                <x-themes.basic.forms.back-button/>
            </button>

            <!--Form-area-->
            <div class="flex items-center justify-center ">

                <!--Form-->
                <form x-ref="semproFormRef" class="main-form w-full md:w-3xl relative">
                    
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
                            
                            <!--Group pagination-->
                            <div class="col-span-5 mt-4">
                                <x-themes.basic.forms.group-form-pagination :groups="'formGroup'"/>
                            </div>
                            
                            <!--Group-1-->
                            <div x-cloak x-show="formGroup.page(1)" class="form-group" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
                                <div class="col-span-1 lg:col-span-4">
                                    <h2 class="font-semibold text-lg text-gray-600" x-text="__('detail')"></h2>
                                </div>
                                
                                <div class="col-span-1 lg:col-span-4">
                                    <label x-text="___(['form.field.judul','*'])"></label>
                                    <div class="mt-2">
                                        <textarea class="input h-30" x-model="semproForm.field.judul" id="judul"></textarea>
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
                                        <textarea x-model="semproForm.field.rekening" type="text" id="rekening" class="input h-20"></textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <!--Group-2-->
                            <div x-cloak x-show="formGroup.page(2)" class="form-group" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
                                <div class="col-span-1 lg:col-span-4">
                                    <h2 class="font-semibold text-lg text-gray-600" x-text="__('pricing')"></h2>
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
                            <div x-cloak x-show="formGroup.page(3)" class="form-group" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
                                <div class="col-span-1 lg:col-span-4">
                                    <h2 class="font-semibold text-lg text-gray-600" x-text="__('guide')"></h2>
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
                            <div x-cloak x-show="formGroup.page(4)" class="form-group" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
                                
                                <!--Brosur-->
                                <div class="sm:col-span-5 pt-0 px-2" >
                                    <label>Brosur</label>
                                    <input @change="uploadBrosur" type="file" x-ref="brosurInput" hidden>
                                    <div class="flex flex-col relative my-3">
                                        <div x-cloak x-show="load.loadingBrosur">
                                            <x-themes.basic.forms.upload-progress :upload="'uploader'"/>
                                        </div>
                                        <div class="flex items-center justify-center border rounded-lg border-gray-300 h-80 p-2">
                                            <div  x-cloak x-show="!semproEdit?.brosur" >
                                                <img class="w-24 lg:w-32" :src="app.defaultCamera" alt="">
                                            </div>
                                            <img x-cloak x-show="semproEdit?.brosur" @click="magnify(semproEdit?.brosur)" class="max-h-full max-w-full object-contain hover:cursor-zoom-in" :src="semproEdit?.brosur_preview||app.defaultCamera" alt="">
                                        </div>
                                        <button @click.prevent="$refs.brosurInput.click()" class="absolute bottom-0 right-0 m-2 p-3 rounded-full bg-indigo-500 text-white hover:cursor-pointer">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                            </svg>
                                        </button>
                                    </div>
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
                            <button @click.prevent="showPage" x-text="__('cancel')" class="button-optional"></button>
                            <button @click.prevent="actionGroupForm" x-text="formGroup.isLast()?__('pagination.next'):views=='add'?__('save'):__(views)" class="button-primary"></button>
                        </div>
                    </div>
                    
                </form>
                
            </div>
            
        </div>

        <!--Detail-->
        <div x-cloak x-show="views=='detail' && _o.keys(semproEdit).length" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >

              <!--Back-->
              <button @click="showPage" class="back-button-content">
                <x-themes.basic.forms.back-button/>
            </button>

            <!--Header-->
            <div class="detail-header">
                <!--Title-->
                <div class="flex flex-col">
                    <!--Group-1-->
                    <div class="flex flex-col">
                        <h2 class="text-3xl font-bold text-gray-800" x-text="Str.capitalize(semproEdit?.judul)"></h2>
                        <div class="flex gap-2 my-2">
                            <p x-text="semproEdit.kode" class="px-2 py-1 bg-gray-900 text-sm font-semibold text-white w-fit"></p>
                            <p x-text="semproEdit.jenis_label"></p>
                        </div>
                        <div class="flex gap-1 text-gray-600 my-2" :class="semproEdit?.asosiasi_label?.length<100?'items-center':'items-start'">
                            <x-themes.basic.avatar :image="'semproEdit.asosiasi_logo?semproEdit.asosiasi_logo:app.organisationImage'"/>
                            <p x-text="semproEdit?.asosiasi_label"></p>
                        </div>
                        <div class="flex mx-2 gap-1 text-gray-600">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                              </svg>                              
                            <span class="flex gap-2 px-2 bg-indigo-900 text-white font-semibold">
                                <p x-text="Str.dateIndo(semproEdit.tgl_buka)"></p>
                                <p>-</p>
                                <p x-text="Str.dateIndo(semproEdit.tgl_selesai)"></p>
                            </span>
                        </div>
                    </div>

                    <!--Group-2-->
                    <div class="my-4 flex flex-col gap-1 lg:max-w-2xl"> 
                        <!--C-1-->
                        <div class="">
                            <p class="font-semibold text-gray-600" x-text="__('detail')"></p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-1 mx-2 my-1">
                                <div class="sm:col-span-1 flex gap-1 text-gray-500/80">
                                    <p class="font-semibold" x-text="__('form.field.lokasi')"></p>
                                    <p class="" x-text="semproEdit.lokasi"></p>  
                                </div>
                                <div class="sm:col-span-1 flex gap-1 text-gray-500/80">
                                    <p class="font-semibold" x-text="__('form.field.kontak')"></p>
                                    <p class="" x-text="semproEdit.kontak"></p>  
                                </div>
                                <div class="sm:col-span-1 flex gap-1 text-gray-500/80">
                                    <p class="font-semibold" x-text="__('form.field.narahubung')"></p>
                                    <p class="" x-text="semproEdit.narahubung"></p>  
                                </div>
                                <div class="sm:col-span-1 flex gap-1 text-gray-500/80">
                                    <p class="font-semibold" x-text="__('form.field.rekening')"></p>
                                    <p class="" x-text="semproEdit.rekening"></p>  
                                </div>
                            </div>
                        </div>
                        <!--C-2-->
                        <div class="">
                            <p class="font-semibold text-gray-600" x-text="__('pricing')"></p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-1 mx-2 my-1">
                                <div class="sm:col-span-1 flex gap-1 text-gray-500/80">
                                    <p class="font-semibold" x-text="__('form.field.pemakalah_dosen')"></p>
                                    <p class="" x-text="semproEdit.pemakalah_dosen"></p>  
                                </div>
                                <div class="sm:col-span-1 flex gap-1 text-gray-500/80">
                                    <p class="font-semibold" x-text="__('form.field.pemakalah_mahasiswa')"></p>
                                    <p class="" x-text="semproEdit.pemakalah_mahasiswa"></p>  
                                </div>
                                <div class="sm:col-span-1 flex gap-1 text-gray-500/80">
                                    <p class="font-semibold" x-text="__('form.field.pemakalah_umum')"></p>
                                    <p class="" x-text="semproEdit.pemakalah_umum"></p>  
                                </div>
                                <div class="sm:col-span-1 flex gap-1 text-gray-500/80">
                                    <p class="font-semibold" x-text="__('form.field.peserta')"></p>
                                    <p class="" x-text="semproEdit.peserta"></p>  
                                </div>
                            </div>
                        </div>
                        <!--C-3-->
                        <div class="">
                            <p class="font-semibold text-gray-600" x-text="__('guide')"></p>
                            <div class="grid grid-cols-1 sm:grid-cols-2  gap-1 mx-2 my-1">
                                <div class="sm:col-span-1 flex gap-1 text-gray-500/80">
                                    <p class="font-semibold" x-text="__('form.field.url_panduan')"></p>
                                    <p class="" x-text="semproEdit.url_panduan"></p>  
                                </div>
                                <div class="sm:col-span-1 flex gap-1 text-gray-500/80">
                                    <p class="font-semibold" x-text="__('form.field.url_template')"></p>
                                    <p class="" x-text="semproEdit.url_template"></p>  
                                </div>
                                <div class="sm:col-span-1 flex gap-1 text-gray-500/80">
                                    <p class="font-semibold" x-text="__('form.field.url_grup_wa')"></p>
                                    <p class="" x-text="semproEdit.url_grup_wa"></p>  
                                </div>
                                <div class="sm:col-span-1 flex gap-1 text-gray-500/80">
                                    <p class="font-semibold" x-text="__('form.field.url_terbit_jurnal')"></p>
                                    <p class="" x-text="semproEdit.url_terbit_jurnal"></p>  
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!--Detail-->
            <div class="my-2 p-2">
                <div class="flex items-center justify-center">
                    <img class="w-32" x-cloak x-show="!semproEdit.brosur_preview" :src="app.defaultCamera" alt="" srcset="">
                    <img class="hover:cursor-pointer" @click="magnify(semproEdit.brosur)" :src="semproEdit.brosur_preview" alt="" srcset="">
                </div>

                <div class="my-4 p-4 sm:p-6">

                    <div x-cloak x-show="semproEdit.deskripsi">
                        <x-themes.basic.markdown-viewer :data="'semproEdit.deskripsi'"/>
                    </div>
    
                    <!--Empty-list-->
                    <div x-cloak x-show="semproEdit.deskripsi==null">
                        <x-themes.basic.empty-state/>
                    </div>
    
                </div>
            </div>

            <div class="back-button-nav">
                <!--Back-->
                <button class="back-button-content" @click="switchView('show')">
                    <x-themes.basic.forms.back-button/>
                </button>            
            </div>
        </div>

    </section>
</div>
</x-themes.basic.dashboard>
<script>
    dayjs.extend(window.dayjs_plugin_utc)
    dayjs.extend(window.dayjs_plugin_timezone)
    dayjs.extend(window.dayjs_plugin_customParseFormat)
    dayjs.tz.setDefault('Asia/Jakarta')
    const df = ()=>dayjs().tz()
    window.df = df
    flatpickr("#tgl_buka",{dateFormat:"d-m-Y",minDate:'today',defaultDate:'today'})
    flatpickr("#tgl_selesai",{dateFormat:"d-m-Y",minDate:'today',defaultDate:'today'})
    document.addEventListener('alpine:init',()=>{
        Alpine.data('sempro',()=>({
            routes:{
                "admin.libraries.index":"/api/admin/libraries",
                "admin.texteditor-upload":"/api/admin/texteditor-upload",
                "admin.texteditor-copy":"/api/admin/texteditor-copy",
                "admin.sempro-asosiasi":"/api/admin/sempro-asosiasi",
                "admin.sempro.index":"/api/admin/sempro",
                "admin.sempro.store":"/api/admin/sempro",
                "admin.sempro.update":"/api/admin/sempro",
                "admin.sempro-upload-brosur":"/api/admin/sempro-upload-brosur",
                "admin.sempro.delete":"/api/admin/sempro"
            },
            initVar(key)
            {
                const actions = {           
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
            dialogs:{
                content:'',
            },
            uploader:uploadInit(),
            uploadBrosur(el)
            {
                file = el.target.files[0]

                const schema =z.object({
                    image:savedSchema.imageLargeSchema
                });

                const result = this.semproForm.checkSchema(schema,{image:file})

                const {success,data} =result

                if(!success){
                    return notification(__('image'),data.value,'alert')
                }
                
                const formData = new FormData();
                formData.append('image', file, 'brosur.jpg');
                this.load.toggle('loadingBrosur')
                api.post(this.routes['admin.sempro-upload-brosur']+"/"+this.semproEdit.id,formData,{
                    headers:{
                        'Content-Type': 'multipart/form-data'
                    },
                    onUploadProgress:e=>this.uploader.percentage(e),
                    signal:this.uploader.signal()
                })
                .then(Res.statusCode(202,(e)=>{
                    const message = e.data['message']                                      
                    this.semproEdit.brosur = message
                    this.semproEdit.brosur_preview = Str.imageUrl(message,app.image.preview)  
                }))
                .catch(e=>{
                    if(axios.isCancel(e))
                    {
                        this.uploader.init()                        
                    }                      
                })
                .finally(()=>this.load.toggle('loadingBrosur'))
            },  
            filterDialog()
            {
                this.dialogs.content = this.dialogs.content=='' ? 'filter' : '';

                this.$nextTick(()=>{
                    flatpickr(this.$refs.startDate,{dateFormat:"d-m-Y",minDate:'today'})
                    flatpickr(this.$refs.endDate,{dateFormat:"d-m-Y",minDate:'today'})
                })

                dialog.toggle()
            },
            reader(data)
            {
                return util.eventis(dayjs(data.tgl_buka,'DD-MM-YYYY'),dayjs(data.tgl_selesai,'DD-MM-YYYY'))
            },
            formGroup:FormGroup([
                ['judul','jenis','tgl_buka','tgl_selesai','lokasi','rekening','asosiasi_id','kontak','narahubung'],
                ['pemakalah_dosen','pemakalah_mahasiswa','pemakalah_umum','peserta'],
                ['url_panduan','url_template','url_grup_wa','url_terbit_jurnal'],
                ['deskripsi']
            ]),
            search(query){
                this.page.init('sempro')
                this.searchKey=query
                this.fetchSempro()
            },
            searchKey:'',
            filterData()
            {
                const startDate =  this.query.data.startDate;
                const endDate = this.query.data.endDate;
                
                if(startDate && endDate)
                {
                    if(Str.date(startDate) > Str.date(endDate))
                    {
                        return notification('',"Tanggal tidak valid",'warning')
                    }
                    
                    this.query.setRange('date',{startDate,endDate})
                }
                this.page.init('sempro')
                this.fetchSempro()
                this.filterDialog()
            },
            configEditor:{},
            views:'show',
            switchView(view)
            {
                this.views = view
            },
            load:Loader(['actionSempro','initial','sempro.index','loadingBrosur']),
            detailSempro(sempro)
            {
                this.views = 'detail';
                this.semproEdit = sempro;
            },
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
                            .finally(()=>this.load.toggle('actionSempro'))   
                        })                    
                }
            },
            fetchSempro(initial=false)
            {
                let params = new URLSearchParams()

                params.append('page',this.page.value('sempro'))

                if(this.searchKey!='')
                {
                    params.append('search',this.searchKey)
                }

                 this.query.valued().forEach(e=>{
                   params.append(e.key,e.value) 
                }) 

                 this.load.init(initial,'sempro.index')
                 api.get(`${this.routes['admin.sempro.index']}?${params}`)
                 .then(Res.statusCode(200,e=>{this.semproData = e             
                 }))
                .finally(()=>this.load.init(initial,'sempro.index'))
            },
            resetPage(){
                this.query.reset()
                this.page.init('sempro')
                this.fetchSempro()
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
            semproEdit:{},
            page:Page(['sempro']),
            query:Query(['startDate','endDate']),
            userNav:{
                prev(){
                    this.page.dec('sempro')
                    this.fetchSempro()
                },
                next(){
                    this.page.inc('sempro')
                    this.fetchSempro()   

                }
            },
            deleteSempro(id)
            {
                prompter.show('delete')
                .then(f=>{
                    if(f)
                    {
                        api.delete(`${this.routes['admin.sempro.delete']}/${id}`)
                        .then(Res.statusCode(204,()=>{
                            prompter.close()
                            this.fetchSempro(true)
                        }))
                    }
                })
            }
        }))
    })
</script>