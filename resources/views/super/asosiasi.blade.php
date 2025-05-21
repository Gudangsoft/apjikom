<x-themes.basic.dashboard :menu="$menu">
<div x-data="asosiasi" class="main-area">

    <!--Croppie-dialog-->
    <x-themes.basic.forms.croppie :config="'croppieConfig'"/>

    <!--Main Navigation-->
    <nav class="flex gap-3">
        <a href="#" class="button-primary" x-cloak x-show="views=='show'" @click.prevent="switchView('add')" >
            
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            
            <p x-text="___(['add','asosiasi'])"></p>
        </a>
    </nav>

    <!--Loading-initial-->
    <div x-cloak x-show="load.initial"><x-themes.basic.loading-page/></div>

    <!--Content-dashboard-->
    <section x-cloak x-show="!load.initial" class="content-dashboard">

        <!--List-asosiasi-->
        <div  x-cloak x-show="views=='show'" class="ds-show relative" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >

            <!--Loading-index-->
            <div x-cloak x-show="load['asosiasi.index']"><x-themes.basic.loading-content/></div>

            <!--Title-->
            <div @title_action="fetchAsosiasi()" class="col-span-2">
                <x-themes.basic.pages.title title="___(['list','asosiasi'])" />
            </div>

            <!--Navigation-->
            <div  class="flex flex-col gap-2 my-2">

                <!--Search-->
                <div class="flex gap-3 bg-gray-100 p-2 rounded-lg">
                    <div class="lg:w-96" @search="search($event.detail)">
                        <x-themes.basic.forms.searchbar/>
                    </div>
                </div>
                
            </div>

            <!--Empty-list-->
            <div x-cloak x-show="!dataAsosiasi?.data?.length">
                <x-themes.basic.empty-state/>
            </div>

            <!--Content-->
            <div x-cloak x-show="dataAsosiasi?.data?.length" class="rounded-lg col-span-2 md:col-span-2 grid grid-cols-1 md:grid-cols-2 my-2 gap-4">
                <template x-for="data in dataAsosiasi?.data">
                    <div class="col-span-1 card flex flex-col gap-4">
                        <!--Title-asosiasi-->
                        <div class="flex mx-4 mt-4 flex-col sm:flex-row sm:items-center gap-1 justify-between">
                            <button  @click="actionProfileAsosiasi(data)" class="flex items-center order-2 sm:order-1 gap-1 min-h-12 hover:cursor-pointer hover:underline">
                                <div class="w-12 h-12 shrink-0 border border-gray-200 shadow rounded-full"> 
                                    <img class="w-12 h-12 p-1 bg-white rounded-full object-cover" :src="data?.logo||app.organisationImage" alt="">
                                </div>
                                <div class="text-start">
                                    <h3 class="text-lg text-gray-600 xl:text-xl leading-none" x-text="Str.capitalize(data.nama)"></h3>
                                </div>
                            </button>
                            <div class="order-1 sm:order-2 flex justify-end">
                                <p class="text-sm w-fit px-2 rounded-full border" :class="data.status?'text-indigo-900 bg-indigo-100 border-indigo-300':'text-red-900'" x-text="__(data.status==1?'active':'deactivated')"></p>
                            </div>
                        </div>
                        <!--Detail-->
                        <div class="flex mx-4 h-full flex-col">
                            <div class="flex justify-between">
                                <p class="text-sm px-2 bg-gray-800 my-1 border font-semibold text-white w-fit" x-text="data.kode"></p>
                                <a x-cloak x-show="data.website"  :href="data.website" class="flex items-center gap-1">
                                    <span class="underline text-blue-500" x-text="data.website">
                                    </span>
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                        <path fill-rule="evenodd" d="M4.25 5.5a.75.75 0 0 0-.75.75v8.5c0 .414.336.75.75.75h8.5a.75.75 0 0 0 .75-.75v-4a.75.75 0 0 1 1.5 0v4A2.25 2.25 0 0 1 12.75 17h-8.5A2.25 2.25 0 0 1 2 14.75v-8.5A2.25 2.25 0 0 1 4.25 4h5a.75.75 0 0 1 0 1.5h-5Z" clip-rule="evenodd" />
                                        <path fill-rule="evenodd" d="M6.194 12.753a.75.75 0 0 0 1.06.053L16.5 4.44v2.81a.75.75 0 0 0 1.5 0v-4.5a.75.75 0 0 0-.75-.75h-4.5a.75.75 0 0 0 0 1.5h2.553l-9.056 8.194a.75.75 0 0 0-.053 1.06Z" clip-rule="evenodd" />
                                    </svg>
                                </a>
                            </div>
                            <p class="border w-fit rounded px-1.5 bg-green-100 border-green-300 font-semibold text-green-900/70" x-text="Str.capitalize(data.pemilik)"></p>
                            <div class="text-gray-500 text-sm my-4">
                                <div class="flex items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 0 0 6 3.75v16.5a2.25 2.25 0 0 0 2.25 2.25h7.5A2.25 2.25 0 0 0 18 20.25V3.75a2.25 2.25 0 0 0-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" />
                                      </svg>
                                    <p class="font-semibold" x-text="data.kontak"></p>
                                </div>
                                <p class="w-fit px-1" x-text="data.tipe_asosiasi_label"></p>
                            </div>

                            <!--Admins-->
                            <div>
                                <div class="w-fit relative">
                                    <x-themes.basic.forms.combo-button :title="'Admin'" :comboData="'admins'" :url="'routes[\'super.asosiasi-admin\']'" :id="'data.id'" />
                                    <div x-cloak x-show="data.id==admins.id && load.addAdmin" class="absolute inset-0 flex justify-end px-1">
                                        <div class="loading loading-spinner"></div>
                                    </div>
                                </div>
                                <div class="text-sm text-gray-700 my-2 flex flex-wrap gap-1">

                                    <template x-for="admin in data?.admin">
                                        <button x-data="{asosiasiId:null}" :disabled="load.removeAdmin" @click.stop="deleteAdmin(data.id,admin),asosiasiId=data.id" class="flex relative border-gray-200 hover:cursor-pointer hover:border-gray-900 border rounded-full px-2 p-1 items-center gap-1 whitespace-nowrap">
                                            <p x-text="admin.name"></p>
                                            <div>
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="size-4">
                                                    <path fill-rule="evenodd" d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14Zm2.78-4.22a.75.75 0 0 1-1.06 0L8 9.06l-1.72 1.72a.75.75 0 1 1-1.06-1.06L6.94 8 5.22 6.28a.75.75 0 0 1 1.06-1.06L8 6.94l1.72-1.72a.75.75 0 1 1 1.06 1.06L9.06 8l1.72 1.72a.75.75 0 0 1 0 1.06Z" clip-rule="evenodd" />
                                                </svg>
                                            </div>
                                            <div x-cloak x-show="asosiasiId==data.id && admins.data.id ==admin.id && load.removeAdmin" class="absolute inset-0 flex justify-end px-1">
                                                <div class="loading loading-spinner"></div>
                                            </div>
                                        </button>
                                    </template>

                                </div>
                            </div>
                        </div>
                        <!--Navigation-->
                        <div class="card-navigation">
                            <div class="flex gap-1 overflow-scroll scroll-container overflow-y-hidden">
                                <button class="button-primary" @click="actionEditAsosiasi(data)">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                        <path d="m5.433 13.917 1.262-3.155A4 4 0 0 1 7.58 9.42l6.92-6.918a2.121 2.121 0 0 1 3 3l-6.92 6.918c-.383.383-.84.685-1.343.886l-3.154 1.262a.5.5 0 0 1-.65-.65Z" />
                                        <path d="M3.5 5.75c0-.69.56-1.25 1.25-1.25H10A.75.75 0 0 0 10 3H4.75A2.75 2.75 0 0 0 2 5.75v9.5A2.75 2.75 0 0 0 4.75 18h9.5A2.75 2.75 0 0 0 17 15.25V10a.75.75 0 0 0-1.5 0v5.25c0 .69-.56 1.25-1.25 1.25h-9.5c-.69 0-1.25-.56-1.25-1.25v-9.5Z" />
                                    </svg>
                                    <span  x-text="__('edit')"></span>
                                </button>
                                <button class="button-primary" @click="actionEditAsosiasi(data)">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                        <path fill-rule="evenodd" d="M4.5 2A1.5 1.5 0 0 0 3 3.5v13A1.5 1.5 0 0 0 4.5 18h11a1.5 1.5 0 0 0 1.5-1.5V7.621a1.5 1.5 0 0 0-.44-1.06l-4.12-4.122A1.5 1.5 0 0 0 11.378 2H4.5ZM10 8a.75.75 0 0 1 .75.75v1.5h1.5a.75.75 0 0 1 0 1.5h-1.5v1.5a.75.75 0 0 1-1.5 0v-1.5h-1.5a.75.75 0 0 1 0-1.5h1.5v-1.5A.75.75 0 0 1 10 8Z" clip-rule="evenodd" />
                                    </svg>
                                    
                                    
                                    <span  >Artikel</span>
                                </button>
                                <button class="button-primary" @click="actionEditAsosiasi(data)">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                        <path d="M10 9a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM6 8a2 2 0 1 1-4 0 2 2 0 0 1 4 0ZM1.49 15.326a.78.78 0 0 1-.358-.442 3 3 0 0 1 4.308-3.516 6.484 6.484 0 0 0-1.905 3.959c-.023.222-.014.442.025.654a4.97 4.97 0 0 1-2.07-.655ZM16.44 15.98a4.97 4.97 0 0 0 2.07-.654.78.78 0 0 0 .357-.442 3 3 0 0 0-4.308-3.517 6.484 6.484 0 0 1 1.907 3.96 2.32 2.32 0 0 1-.026.654ZM18 8a2 2 0 1 1-4 0 2 2 0 0 1 4 0ZM5.304 16.19a.844.844 0 0 1-.277-.71 5 5 0 0 1 9.947 0 .843.843 0 0 1-.277.71A6.975 6.975 0 0 1 10 18a6.974 6.974 0 0 1-4.696-1.81Z" />
                                    </svg>
                                    
                                    <span class="whitespace-nowrap">Kerjasama Kampus</span>
                                </button>
                                <button class="button-primary" @click="actionEditAsosiasi(data)">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                        <path d="M10.75 16.82A7.462 7.462 0 0 1 15 15.5c.71 0 1.396.098 2.046.282A.75.75 0 0 0 18 15.06v-11a.75.75 0 0 0-.546-.721A9.006 9.006 0 0 0 15 3a8.963 8.963 0 0 0-4.25 1.065V16.82ZM9.25 4.065A8.963 8.963 0 0 0 5 3c-.85 0-1.673.118-2.454.339A.75.75 0 0 0 2 4.06v11a.75.75 0 0 0 .954.721A7.506 7.506 0 0 1 5 15.5c1.579 0 3.042.487 4.25 1.32V4.065Z" />
                                    </svg>
                                    
                                    <span>Jurnal</span>
                                </button>
                            </div>
                            
                        </div>
                    </div>
                </template>
            </div>

            <!--Pagination-->
            <x-themes.basic.pagination :data="'dataAsosiasi'" :nav="'userNav'"/>
                
        </div>

        <!--Create||Update-->
        <div x-cloak x-show="views=='add'||views=='update'" class="ds-form " x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
            
            <!--Back-->
            <button class="back-button-content" @click="initVar(['showPage'])">
                <x-themes.basic.forms.back-button/>
            </button>

            <!--Form-area-->
            <div class="flex items-center justify-center">
                
                <!--Form-->
                <form x-ref="asosiasiCreateForm" class="main-form w-full md:w-3xl relative">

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
                                <h2 class="font-semibold text-base/7 text-gray-600" x-text="__(views)+' '+__('asosiasi')"></h2>
                                <p class="text-xs text-gray-400" x-text="editAsosiasi?.kode || __(editAsosiasi?.kode) "></p>
                            </div>
                            
                        </div>

                        <!--Form-control-->
                        <div class="form-control">

                            <div class="col-span-5 relative">
                                
                                <!--Locked-form-->
                                <div x-cloak x-show="views=='update' && lockForm" class="absolute right-0 w-full h-full bg-gray-300/10 rounded-lg flex items-start justify-end">
                                    <button @click.prevent="lockForm=!lockForm"  class="p-2 text-gray-700 bg-gray-200 hover:cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                                            <path d="M21.731 2.269a2.625 2.625 0 0 0-3.712 0l-1.157 1.157 3.712 3.712 1.157-1.157a2.625 2.625 0 0 0 0-3.712ZM19.513 8.199l-3.712-3.712-8.4 8.4a5.25 5.25 0 0 0-1.32 2.214l-.8 2.685a.75.75 0 0 0 .933.933l2.685-.8a5.25 5.25 0 0 0 2.214-1.32l8.4-8.4Z" />
                                            <path d="M5.25 5.25a3 3 0 0 0-3 3v10.5a3 3 0 0 0 3 3h10.5a3 3 0 0 0 3-3V13.5a.75.75 0 0 0-1.5 0v5.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5V8.25a1.5 1.5 0 0 1 1.5-1.5h5.25a.75.75 0 0 0 0-1.5H5.25Z" />
                                        </svg>
                                    </button>
                                </div>
                                
                                <!--Group-1-->
                                <div class="col-span-5 col-span-5 grid grid-cols-1 lg:grid-cols-4 gap-2 lg:gap-y-2 lg:gap-x-4 sm:p-4 sm:mx-12">
                                    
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
                                        <label for="tipe_asosiasi_id" x-text="__('form.field.tipe_asosiasi_id')+'*'"></label>
                                        <div class="mt-2">
                                            <select class="input" x-model="asosiasiForms.field.tipe_asosiasi_id" id="tipe_asosiasi_id">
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
                                
                            </div>

                            <!--Logo-->
                            <div x-cloak x-show="views=='update'" class="col-span-5 px-2 md:px-6">
                                <label for="deskripsi" class="my-2 block" x-text="'Logo '+__('asosiasi')"></label>
                                <div class="flex flex-col sm:h-64 sm:w-64 relative">
                                    <!--Loading-upload-->
                                    <div x-cloak x-show="load.uploadLogo" class="absolute inset-0 flex items-center" >
                                        <div class="w-64 h-64">
                                            <x-themes.basic.forms.upload-progress :upload="'uploader'"/>
                                        </div>
                                    </div>
                                    
                                    <!--Button-upload-->
                                    <button x-cloak x-show="!load.uploadLogo" @click.prevent="changeLogo" class="flex items-center ">
                                        <div class="w-64 h-64 m-auto sm:m-0  relative rounded-lg border-red-300 flex items-center justify-center bg-gray-100">
                                            <div class="bg-gray-400/70 rounded absolute inset-0 flex items-center justify-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-11 text-gray-700">
                                                    <path d="M12 9a3.75 3.75 0 1 0 0 7.5A3.75 3.75 0 0 0 12 9Z" />
                                                    <path fill-rule="evenodd" d="M9.344 3.071a49.52 49.52 0 0 1 5.312 0c.967.052 1.83.585 2.332 1.39l.821 1.317c.24.383.645.643 1.11.71.386.054.77.113 1.152.177 1.432.239 2.429 1.493 2.429 2.909V18a3 3 0 0 1-3 3h-15a3 3 0 0 1-3-3V9.574c0-1.416.997-2.67 2.429-2.909.382-.064.766-.123 1.151-.178a1.56 1.56 0 0 0 1.11-.71l.822-1.315a2.942 2.942 0 0 1 2.332-1.39ZM6.75 12.75a5.25 5.25 0 1 1 10.5 0 5.25 5.25 0 0 1-10.5 0Zm12-1.5a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Z" clip-rule="evenodd" />
                                                </svg>
                                            </div>
                                            <img class="rounded" :src="editAsosiasi.logo" alt="">
                                        </div>
                                    </button>
                                </div>
                            </div>

                            <!--Text-editor-->
                            <div x-cloak x-show="views=='update'" class="col-span-5 px-2 md:px-6">
                                <label for="deskripsi" x-text="__('form.field.deskripsi')+' '+__('asosiasi')"></label>
                                <x-themes.basic.forms.text-editor :editor="'editorConfig'"/>
                            </div>

                        </div>

                        <!--Alert-->
                        <div x-cloak x-show="asosiasiForms.errorForm">
                            <x-themes.basic.alert-form :form="'asosiasiForms.errorForm'"></x-themes.basic.alert-form>
                        </div>

                    </div>

                    <!--Form-Navigation-->
                    <div class="form-navigation flex items-center justify-end gap-x-6 ">
                        <button class="button-optional" @click.prevent="initVar(['showPage'])" x-text="__('cancel')"></button>
                        <input @click.prevent="actionCall" type="submit" :value="__(views)" class="button-primary">
                    </div>
                    
                </form>
            </div>
        </div>

        <!--Profile-asosiasi-->
        <div x-cloak x-show="views=='profile' && _o.keys(editAsosiasi).length" class="relative" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >
            
            <!--Back-->
            <button class="back-button-content" @click="switchView('show')">
                <x-themes.basic.forms.back-button/>
            </button>
            
            <!--Header-->
            <div class="detail-header">
                <!--Title-->
                <div class="flex flex-col sm:flex-row justify-between">
                    <div class=" order-2 sm:order-1">
                        <h2 class="text-3xl font-bold text-gray-800" x-text="Str.capitalize(editAsosiasi?.nama)"></h2>
                        <a x-cloak x-show="editAsosiasi?.website" :href="editAsosiasi?.website" class="underline text-blue-500" x-text="editAsosiasi?.website"></a>
                    </div>
                    <div class="flex items-center gap-1 order-1 sm:order-2  justify-end my-2 sm:my-0">
                        <p class="font-semibold text-sm px-1 text-gray-600">Status</p>
                        <div class="relative">
                            <div x-cloak x-show="load.updateStatus" :class="editAsosiasi?.status&&'justify-end'" class="absolute z-9 flex items-center inset-0">
                                <div  class="loading loading-spinner text-white"></div>
                            </div>
                            <x-themes.basic.forms.toggle :action="'changeStatus'" :checked="'editAsosiasi?.status'"/>
                        </div>
                    </div>
                </div>
                
                <!--Detail-->
                <div class="flex flex-col sm:flex-row gap-2 ">
                    <!--Logo-->
                    <div class="p-2 rounded-lg flex items-center justify-center bg-white border border-gray-300">
                        <img class="w-32 w-32 rounded-lg" :src="editAsosiasi?.logo || app.organisationImage" alt="">
                    </div>
                    <!---->
                    <div>
                        <!--Contacts-->
                        <div class="flex w-full flex-col sm:flex-row justify-between">
                            <div class="flex flex-col md:flex-row gap-2 text-gray-400 my-2">
                                <p class="border w-fit rounded px-1.5 bg-green-100 border-green-300 font-semibold text-green-900/70" x-text="Str.capitalize(editAsosiasi?.pemilik)"></p>
                                <span class="hidden md:block">|</span>
                                <div class="flex items-center gap-x-1 text-gray-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 0 0 6 3.75v16.5a2.25 2.25 0 0 0 2.25 2.25h7.5A2.25 2.25 0 0 0 18 20.25V3.75a2.25 2.25 0 0 0-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" />
                                      </svg>
                                    
                                    <p x-text="editAsosiasi?.kontak"></p>
                                </div>
                            </div>
                        </div>
                        <!--Group-->
                        <div class="flex flex-col sm:flex-row sm:gap-2 text-gray-500">
                            <p class="font-semibold flex gap-1 items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5 text-gray-600">
                                    <path fill-rule="evenodd" d="M1 6a3 3 0 0 1 3-3h12a3 3 0 0 1 3 3v8a3 3 0 0 1-3 3H4a3 3 0 0 1-3-3V6Zm4 1.5a2 2 0 1 1 4 0 2 2 0 0 1-4 0Zm2 3a4 4 0 0 0-3.665 2.395.75.75 0 0 0 .416 1A8.98 8.98 0 0 0 7 14.5a8.98 8.98 0 0 0 3.249-.604.75.75 0 0 0 .416-1.001A4.001 4.001 0 0 0 7 10.5Zm5-3.75a.75.75 0 0 1 .75-.75h2.5a.75.75 0 0 1 0 1.5h-2.5a.75.75 0 0 1-.75-.75Zm0 6.5a.75.75 0 0 1 .75-.75h2.5a.75.75 0 0 1 0 1.5h-2.5a.75.75 0 0 1-.75-.75Zm.75-4a.75.75 0 0 0 0 1.5h2.5a.75.75 0 0 0 0-1.5h-2.5Z" clip-rule="evenodd" />
                                </svg>
                                
                                <span class="border bg-gray-600 text-white px-2" x-text="editAsosiasi?.kode"></span>
                            </p>
                            <p class="px-6 sm:px-0 text-gray-600" x-text="editAsosiasi?.tipe_asosiasi_label"></p>
                        </div>
                        <!--Contact-person-->
                        <div x-cloak x-show="editAsosiasi?.narahubung" class="flex flex-col sm:flex-row sm:gap-2 text-gray-500">
                            <div class="flex sm:justify-end items-end gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5 text-gray-600">
                                    <path d="M10 5a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM1.615 16.428a1.224 1.224 0 0 1-.569-1.175 6.002 6.002 0 0 1 11.908 0c.058.467-.172.92-.57 1.174A9.953 9.953 0 0 1 7 18a9.953 9.953 0 0 1-5.385-1.572ZM16.25 5.75a.75.75 0 0 0-1.5 0v2h-2a.75.75 0 0 0 0 1.5h2v2a.75.75 0 0 0 1.5 0v-2h2a.75.75 0 0 0 0-1.5h-2v-2Z" />
                                </svg>
                                <p class="text-sm font-semibold" x-text="__('form.field.narahubung')"></p>
                            </div>
                            <p class="italic px-6 sm:px-0 underline" x-text="Str.capitalize(editAsosiasi?.narahubung)"></p>
                        </div>
                        <!--Admins-->
                        <div x-cloak x-show="editAsosiasi?.admin" class="flex flex-col sm:gap-1 sm:flex-row">
                            <div class="flex gap-1 text-gray-500 ">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                    <path d="M7 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM14.5 9a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5ZM1.615 16.428a1.224 1.224 0 0 1-.569-1.175 6.002 6.002 0 0 1 11.908 0c.058.467-.172.92-.57 1.174A9.953 9.953 0 0 1 7 18a9.953 9.953 0 0 1-5.385-1.572ZM14.5 16h-.106c.07-.297.088-.611.048-.933a7.47 7.47 0 0 0-1.588-3.755 4.502 4.502 0 0 1 5.874 2.636.818.818 0 0 1-.36.98A7.465 7.465 0 0 1 14.5 16Z" />
                                  </svg>
                                  <p class="font-semibold text-gray-500  text-sm">Admin</p>
                            </div>
                            <div class="flex gap-1 ml-4 sm:ml-0 flex-wrap">
                                <template x-for="admin in editAsosiasi?.admin">
                                    <p class="text-sm border border-gray-400 whitespace-nowrap rounded-full p-.5 px-2 text-gray-500" x-text="admin.name"></p>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="my-4 p-4 sm:p-6">

                <div x-cloak x-show="editAsosiasi?.deskripsi">
                    <x-themes.basic.markdown-viewer :data="'editAsosiasi?.deskripsi'"/>
                </div>

                <!--Empty-list-->
                <div x-cloak x-show="editAsosiasi?.deskripsi==null">
                    <x-themes.basic.empty-state/>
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
document.addEventListener('alpine:init',()=>{
        Alpine.data('asosiasi',()=>({
            routes:{
                "super.asosiasi-tipe":"/api/super/asosiasi-tipe",
                "super.asosiasi.store":"/api/super/asosiasi",
                "super.asosiasi.index":"/api/super/asosiasi",
                "super.libraries.index":"/api/super/libraries",
                "super.texteditor-upload":"/api/super/texteditor-upload",
                "super.texteditor-copy":"/api/super/texteditor-copy",
                "super.asosiasi.update":"/api/super/asosiasi",
                "super.asosiasi-upload-logo":"/api/super/asosiasi-upload-logo",
                "super.asosiasi-status":"/api/super/asosiasi-status",
                "super.asosiasi-admin":"/api/super/asosiasi-admin",
                "super.asosiasi-add-admin":"/api/super/asosiasi-add-admin",
                "super.asosiasi-remove-admin":"/api/super/asosiasi-remove-admin",
            },
            initVar(key)
            {
                const actions = {
                    emptyForm:()=>{
                        this.asosiasiForms.reset()
                        this.editAsosiasi={}
                    },
                    showPage:()=>{
                        this.switchView('show')
                        this.$nextTick(e=>up())                    
                        actions.emptyForm()
                        this.editorConfig.reset()
                    },
                    lockedForm:()=>{
                        this.lockForm=true
                    },
                    emptyAdmins:()=>{
                        this.admins={
                            id:null,
                            key:'name',
                            data:{}
                        }
                    }
                    }
                    
                    Actionable(actions,key)
            },
            init()
            {                        
                this.editorConfig = TextEditor(this.routes['super.libraries.index'])
                this.initVar();
                this.fetchTipeAsosiasi();
                this.fetchAsosiasi(true);
                this.$watch('croppieConfig.file',f=>{
                    if(f!==null)
                    {
                        this.uploadLogo(f)
                    }       
                })
                this.$watch('admins',e=>{
                    if(e.id!=null && e.data?.id)
                    {                        
                        this.load.toggle('addAdmin')
                        api.get(`${this.routes['super.asosiasi-add-admin']}/${e.id}/${e.data.id}`)
                        .then(e=>{
                            const messages = {
                                201: () => {notif.success(__('data_added')),this.fetchAsosiasi(true)},
                                204: () => notif.warning(__('data_already')),
                            };
                            
                            messages[e.status]?.();

                        })
                        .finally(()=>{this.load.toggle('addAdmin')
                            this.admins.id=null
                        })                        
                    }                    
                })
            },
            views:'show',
            admins:{},
            tipeAsosiasi:[],
            dataAsosiasi:[],
            editAsosiasi:{},
            deskripsiEditor:'',
            progress:{},
            uploader:uploadInit(),
            asosiasiForms:FormRequest(['nama','pemilik','narahubung','kontak','tipe_asosiasi_id','website','deskripsi']),
            load:Loader(['asosiasi.index','actionAsosiasi','uploadLogo','updateStatus','addAdmin','removeAdmin']),
            croppieConfig:{
                dialogs:{
                    content:'',
                },
                width:250,
                height:250,
                file:null,
                extension:'png'
            },
            editorConfig:{},
            page:Page(['asosiasi']),
            userNav:{
                prev(){
                    this.page.dec('asosiasi')
                    this.fetchAsosiasi()
                },
                next(){
                    this.page.inc('asosiasi')
                    this.fetchAsosiasi()                    
                }
            },
            changeLogo()
            {
                this.croppieConfig.dialogs.content='croppieDialog'
                dialog.toggle()
        
            },
            uploadLogo(file)
            {
                const formData = new FormData();
                formData.append('image', file, 'cropped-image.png');

                this.load.toggle('uploadLogo')
                api.post(this.routes['super.asosiasi-upload-logo']+"/"+this.editAsosiasi.id,formData,{
                    headers:{
                        'Content-Type': 'multipart/form-data'
                    },
                    onUploadProgress:e=>this.uploader.percentage(e),
                    signal:this.uploader.signal()
                })
                .then(Res.statusCode(202,(e)=>{
                        this.editAsosiasi.logo = e.data['message']
                        this.fetchAsosiasi()
                }))
                .catch(e=>{
                    if(axios.isCancel(e))
                    {
                        this.uploader.init()                        
                    }                      
                })
                .finally(this.load.toggle('uploadLogo'))
            },
            changeStatus()
            {
                let status = !this.editAsosiasi.status ? 1:0;

                let form=new FormData;

                form.append('status',status)
                
                this.load.toggle('updateStatus')
                api.post(this.routes['super.asosiasi-status']+`/${this.editAsosiasi.id}`,form)
                .then(Res.statusCode(204,()=>{
                    this.editAsosiasi.status = status
                    this.fetchAsosiasi()
                }))
                .finally(this.load.toggle('updateStatus'))
            },
            fetchTipeAsosiasi()
            {
                api.get(this.routes['super.asosiasi-tipe'])
                .then(Res.statusCode(200,f=>this.tipeAsosiasi=f.data.data))
            },
            fetchAsosiasi(initial=false)
            {
                let params = new URLSearchParams()

                params.append('page',this.page.value('asosiasi'))

                if(this.searchKey!='')
                {
                    params.append('search',this.searchKey)
                }

                this.load.init(initial,'asosiasi.index')
                api.get(`${this.routes['super.asosiasi.index']}?${params}`)
                .then(Res.statusCode(200,data=>this.dataAsosiasi = data.data))
                .finally(()=>this.load.init(initial,'asosiasi.index'))
            },
            search(query)
            {
                this.searchKey=query
                this.page.init('asosiasi')
                this.fetchAsosiasi(true)         
                
            },
            searchKey:'',
            addAsosiasi()
            {
                this.asosiasiForms.bind(this.$refs.asosiasiCreateForm)

                const schema = z.object({
                    'nama':savedSchema.defaultString.refine(..._o.values(cz.alphaSpaces)),
                    'pemilik':savedSchema.defaultString.refine(..._o.values(cz.fullNameTitle)),
                    'narahubung':savedSchema.defaultString.optional(),
                    'kontak':savedSchema.defaultString,
                    'tipe_asosiasi_id':savedSchema.defaultString,
                    'website':savedSchema.defaultString.optional(),
                    'deskripsi':savedSchema.markdownSchema.optional()
                }).strict();

                this.asosiasiForms.bindSchema(schema)

                this.asosiasiForms.execute()
                .then(data=>{

                    prompter.show('save')
                    .then(e=>{
                        if(e)
                        {
                            api.post(this.routes['super.asosiasi.store'],data)
                            .then(Res.statusCode(202,(data)=>{
                                this.actionEditAsosiasi(data.data['message'])
                                notification('',__('created_success',{name:__('asosiasi')}))
                                this.fetchAsosiasi()
                            }))   
                            .finally(()=>prompter.close())                 
                        }
                        
                    })

                })
            },
            actionEditAsosiasi(data)
            {
                this.switchView('update')       
                this.editAsosiasi = data   
                this.editorConfig.setUpload(this.routes['super.texteditor-upload']+`/asosiasi/${this.editAsosiasi.id}`)
                this.editorConfig.setCopy(this.routes['super.texteditor-copy']+`/asosiasi/${this.editAsosiasi.id}`)
                this.syncToForm(data)    
            },
            actionProfileAsosiasi(data)
            {
                this.switchView('profile')
                this.editAsosiasi=data
            },
            syncToForm(data)
            {
                _o.keys(this.asosiasiForms.field).map(e=>{

                    this.asosiasiForms.field[e]= data[e]
                })             
                
                this.editorConfig.setValue(data['deskripsi']??'')

            },
            updateAsosiasi()
            {
                this.asosiasiForms.bind(this.$refs.asosiasiCreateForm)

                const schema = z.object({
                    'nama':savedSchema.defaultString.refine(..._o.values(cz.alphaSpaces)),
                    'pemilik':savedSchema.defaultString.refine(..._o.values(cz.fullNameTitle)),
                    'narahubung':savedSchema.defaultString.optional(),
                    'kontak':savedSchema.defaultString,
                    'tipe_asosiasi_id':savedSchema.defaultString,
                    'website':savedSchema.defaultString.optional(),
                    'deskripsi':savedSchema.markdownSchema.optional()
                }).strict();

                this.asosiasiForms.bindSchema(schema)

                this.asosiasiForms.field.deskripsi=this.editorConfig.getValue()
            
                this.asosiasiForms.execute()
                .then(data=>{

                    this.load.toggle('actionAsosiasi')

                    api.put(this.routes['super.asosiasi.update']+`/${this.editAsosiasi.id}`,data)
                    .then(Res.statusCode(204,(data)=>{
                        notification('',__('updated_data'))
                        this.editorConfig.reset()
                        this.initVar(['showPage'])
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
                    this.editorConfig.reset()
                }

                if(this.views=='update')
                {
                    this.updateAsosiasi()
                }

            },
            switchView(view)
            {
                this.views = view
                if(view=='add')
                {
                    this.initVar(['emptyForm'])
                }

                if(view=='update')
                {
                    this.initVar(['lockedForm'])
                }
            },
            deleteAdmin(asosiasi,data)
            {   
    
                this.admins.data.id = data.id
                this.load.toggle('removeAdmin')
                api.delete(`${this.routes['super.asosiasi-remove-admin']}/${asosiasi}/${data.id}`)
                .then(Res.statusCode(204,()=>{
                    notif.success(__('delete_success'))
                    this.fetchAsosiasi(true)
                }))
                .finally(()=>this.load.toggle('removeAdmin'))
            }
        }))
    })
</script>