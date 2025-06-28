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
<div x-data="semproAccount" class="main-area">

    <!--Loading-initial-->
    <div x-cloak x-show="load.initial"><x-themes.basic.loading-page/></div>

    <!--Dialogs-->
    <div>            
        <!--Create-->
        <template x-teleport="#dialog-content">
            <div x-show="dialogs.content=='uploadProofDialog'"  x-trap.noscroll="dialogs.content=='uploadProofDialog'" class="relative bg-white rounded-lg max-w-xl">

                    <!--Loading-uploadProofAction--> 
                    <div x-cloak x-show="load.uploadProofAction"><x-themes.basic.loading-content/></div>
                    
                    <form x-ref="uploadProofRef" class="min-w-xs sm:min-w-sm">
                        
                        <!--Form-content-->
                        <div>
                            
                            <!--Header-->
                            <div class="form-header flex gap-2 items-center">
                                <div class="p-2 rounded bg-gray-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                      </svg>                                      
                                </div>
                                <div>
                                    <h2 class="text-base/7 font-semibold text-gray-600" x-text="__('document_proof.title')"></h2>
                                    <p class="leading-4 text-sm/4  text-gray-500" x-text="__('document_proof.subtitle')"></p>
                                </div>
                            </div>
                            
                            <!--Form-control-->
                            <div class="form-control my-2 sm:mx-8">
                                <div class="sm:col-span-5">
                                    <label for="payment_detail" class="input-label" x-text="__('detail')"></label>
                                    <div class="mt-2">
                                        <textarea class="input" x-model="forms.field.payment_detail"  id="payment_detail"></textarea>
                                    </div>
                                </div>
                                <div class="sm:col-span-5" id="image">
                                    <label class="input-label" x-text="__('upload')+'*'"></label>
                                    <input type="file" hidden @change="documentProofAction" x-ref="documentProof">
                                    <div class="max-w-sm">
                                        <img x-cloak x-show="documents" class="object-contain" :src="documentPreview">
                                    </div>
                                    <button x-cloak x-show="!documents" @click.prevent="$refs.documentProof.click()" class="button-primary-indigo">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                            <path fill-rule="evenodd" d="M15.621 4.379a3 3 0 0 0-4.242 0l-7 7a3 3 0 0 0 4.241 4.243h.001l.497-.5a.75.75 0 0 1 1.064 1.057l-.498.501-.002.002a4.5 4.5 0 0 1-6.364-6.364l7-7a4.5 4.5 0 0 1 6.368 6.36l-3.455 3.553A2.625 2.625 0 1 1 9.52 9.52l3.45-3.451a.75.75 0 1 1 1.061 1.06l-3.45 3.451a1.125 1.125 0 0 0 1.587 1.595l3.454-3.553a3 3 0 0 0 0-4.242Z" clip-rule="evenodd" />
                                          </svg>
                                          <p x-text="__('image')"></p>
                                    </button>
                                </div>
                            </div>
                            
                            <!--Alert-->
                            <div x-cloak x-show="forms.errorForm">
                                <x-themes.basic.alert-form/>
                            </div>
                            
                        </div>
                        
                        <!--Navigation-->
                        <div class="form-navigation flex items-center justify-end gap-x-6">
                            <button class="button-optional" @click.prevent="cancelUploadProof" x-text="__('cancel')"></button>
                            <button  @click.prevent="uploadProofNow" type="submit"  class="button-primary">
                                <p  x-text="__('save')"></p>
                            </button>
                        </div>
                        
                    </form>

            </div>
        </template>
        
    </div>

    <!--Main Navigation-->
    <nav x-cloak x-show="!load.initial"  class="flex gap-3">
        <a href="#" class="button-primary" x-cloak x-show="panel.is('show')" @click.prevent="mySempro" >
            
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0-1 3m8.5-3 1 3m0 0 .5 1.5m-.5-1.5h-9.5m0 0-.5 1.5m.75-9 3-3 2.148 2.148A12.061 12.061 0 0 1 16.5 7.605" />
              </svg>              
            
            <p x-text="__('my_sempro')"></p>
        </a>
    </nav>

    <!--Content-dashboard-->
    <section x-cloak x-show="!load.initial" class="content-dashboard" :class="panel.is('show')||'content-nonav'">

        <!--List-asosiasi-->
        <div  x-cloak x-show="panel.is('show')" class="ds-show relative" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >

            <!--Loading-index-->
            <div x-cloak x-show="load['sempro.index']"><x-themes.basic.loading-content/></div>

            <!--Title-->
            <div @title_action="resetPage" class="col-span-2">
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

                <!--Filter-->
                <div class="flex items-center gap-1">
                    <div class="bg-gray-200 p-2 shadow-xs rounded text-gray-600">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z" />
                        </svg>                              
                    </div>
                    <div class="w-full sm:w-60">
                        <select class="input px-2" @change="filterSemproStatus" x-model="query.data.status">
                            <option value="" selected x-text="__('all')"></option>
                            <option value="ongoing" x-text="__('ongoing')"></option>
                            <option value="upcoming" x-text="__('upcoming')"></option>
                            <option value="expired" x-text="__('expired')"></option>
                        </select>
                    </div>
                </div>

                <!--Filter-page-->
                <div @refresh="fetchSempro">
                    <x-themes.basic.forms.filter-view :query="'query'"/>
                </div>
                                
            </div>

            <!--Empty-list-->
            <div x-cloak x-show="!semproData?.data?.data?.length">
                <x-themes.basic.empty-state/>
            </div>

            <!--Content-->
            <div x-cloak x-show="semproData?.data?.data?.length" class="rounded-lg col-span-2 md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">

                <template x-for="data in semproData?.data?.data">

                    <div class="col-span-1 md:col-span-1 card flex flex-col ">
                        
                        <!--brosur-->
                        <div  @click.prevent="detailSempro(data)" :class="data.brosur_preview?'bg-cover bg-center':'items-center'" :style="`background-image:url(${data.brosur_preview?data.brosur_preview:''})`" class="h-56 relative lg:h-80 hover:cursor-pointer flex justify-center">
                            <img x-cloak x-show="!data.brosur_preview" :src="app.defaultCamera" class="w-16" alt="">
                            
                            <div class="bottom-0 w-full shadow absolute">

                                <div
                                    :class="[
                                    data?.schedule === 'upcoming' ? 'text-indigo-950 bg-indigo-100' :
                                    data?.schedule === 'ongoing' ? 'text-green-900 bg-green-100' :
                                    'text-red-900 bg-red-100'
                                    ]"
                                    class="flex items-center justify-end gap-1 p-3">
                                        <svg
                                            :class="[
                                           data?.schedule === 'upcoming' ? 'text-indigo-400/60' :
                                            data?.schedule === 'ongoing' ? 'text-green-400/60' :
                                            'text-red-400/60'
                                            ]" 
                                            class="w-3 h-3 fill-current"
                                            viewBox="0 0 8 8"
                                            xmlns="http://www.w3.org/2000/svg"
                                        >
                                        <circle cx="4" cy="4" r="4" />
                                        </svg>
                                    <p class="text-sm "  x-text="__(data?.schedule)" ></p>
                                </div>
                            </div>

                        </div>
                        
                        <!--label-->
                        <div class="relative p-2">
                            <p class="bg-white rounded-r-full text-gray-600 shadow  font-semibold absolute left-0 -top-6 p-2 px-6" x-text="data.jenis_label"></p>
                        </div>
                        
                        <!--Detail-->
                        <div class="p-2 flex flex-grow flex-col gap-2">

                            <!--Judul-->
                            <div>
                                <a class="font-semibold text-gray-600 hover:underline" href="#" @click.prevent="detailSempro(data)" x-text="Str.capitalize(Str.limit(data.judul,100))"></a>

                                <div class="flex gap-1 items-center justify-end border-b  border-gray-200 py-1">

                                    <div x-cloak x-show="data?.kouta" class="flex gap-1 items-center p-1 border font-semibold bg-gray-500 text-white">
                                        <p x-text="__('only_participant',{'total':data?.kouta})"></p>
                                    </div>

                                </div>
                            </div>
            
                            <div class="flex flex-col gap-1 text-gray-500">

                                <!--vendor-->
                                <div class="flex gap-1" :class="data?.asosiasi_label.length<100?'items-center':'items-start'">
                                    <x-themes.basic.avatar :image="'data.asosiasi_logo?data.asosiasi_logo:app.organisationImage'"/>
                                    <p x-text="Str.capitalize(data?.asosiasi_label)"></p>
                                </div>

                                <!--Resume-->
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
                                        <div class="text-sm font-semibold flex gap-1">
                                            <p x-text="data?.total_peserta"></p>
                                            <p x-text="__('participant')"></p>
                                        </div>
                                    </div>

                                    <div class="flex gap-1 items-start">
                                        <span class="text-gray-400 ">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
                                              </svg>
                                        </span>
                                        <div class="text-sm">
                                            <p class="font-semibold" x-text="__('pricing')"></p>
                                            <div class="flex flex-col gap-1">
                                                <div class="grid grid-cols-2 gap-1">
                                                    <p x-text="__('form.field.member')"></p>
                                                    <p class="p-1 font-bold text-indigo-950" x-text="Str.currency(data?.member,true)"></p>
                                                </div>
                                                <div class="grid grid-cols-2 gap-1">
                                                    <p x-text="__('form.field.non_member')"></p>
                                                    <p class="p-1 font-bold text-indigo-950" x-text="Str.currency(data?.non_member,true)"></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                        
                        <!--Joins-->
                        <div class="flex items-center rounded-b px-4 justify-end h-18 bg-gray-100">
                            <div class="w-full gap-1 flex justify-end">

                                <!--Button-join-->
                                <div  x-cloak x-show="data?.schedule=='ongoing' && !data?.datapeserta">
                                    <button :disabled="load.joinNowAction && selectedJoin==data?.id" class="button-primary-indigo" @click="joinNow(data)">
                                        <div x-cloak x-show="load.joinNowAction && selectedJoin==data?.id" class="loading loading-sm loading-spinner"></div>
                                        <span  x-text="___(['join','now'])"></span>
                                        <svg x-cloak x-show="!load.joinNowAction || selectedJoin!==data?.id" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                            <path fill-rule="evenodd" d="M8.22 5.22a.75.75 0 0 1 1.06 0l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L11.94 10 8.22 6.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </div>

                                <!--Label-status-->
                                <div x-cloak x-show="data?.datapeserta" class="flex items-center gap-1 text-blue-600">
                                    <svg x-cloak x-show="data?.datapeserta?.status!='verified'" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                      </svg> 

                                      <svg x-cloak x-show="data?.datapeserta?.status=='verified'" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                      </svg>
                                    
                                    <p class="text-sm font-semibold " x-text="__('peserta_status.'+data?.datapeserta?.status)"></p>
                                </div>

                            </div>
                        </div>
                    </div>

                </template>

            </div>

            <!--Pagination-->
            <div x-cloak x-show="semproData?.data?.data?.length"  class="border-t border-gray-300 my-2">
                <x-themes.basic.pagination :data="'semproData?.data'" :nav="'userNav'"/>
            </div>

        </div>

        <!--Detail-->
        <div x-cloak x-show="panel.is('detail') && _o.keys(semproDetail).length" x-transition:enter="transition-opacity duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" >

            <!--Back-->
            <button @click="panel.to('show')" class="back-button-content">
                <x-themes.basic.forms.back-button/>
            </button>

            <!--Header-->
            <div class="detail-header">
                <!--Title-->
                <div class="flex flex-col">
                    <!--Group-1-->
                    <div class="flex flex-col">
                        <h2 class="text-3xl font-bold text-gray-800" x-text="Str.capitalize(semproDetail?.judul)"></h2>
                        <div class="flex gap-2 my-2">
                            <p x-text="semproDetail?.kode" class="px-2 py-1 bg-gray-900 text-sm font-semibold text-white w-fit"></p>
                            <p x-text="semproDetail?.jenis_label"></p>
                        </div>
                        <div class="flex gap-1 text-gray-600 my-2" :class="semproDetail?.asosiasi_label?.length<100?'items-center':'items-start'">
                            <x-themes.basic.avatar :image="'semproDetail?.asosiasi_logo?semproDetail?.asosiasi_logo:app.organisationImage'"/>
                            <p x-text="Str.capitalize(semproDetail?.asosiasi_label)"></p>
                        </div>
                        <div class="flex mx-2 gap-1 text-gray-600">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                              </svg>                              
                            <span class="flex gap-2 px-2 bg-blue-600 text-white font-semibold">
                                <p x-text="Str.dateIndo(semproDetail?.tgl_buka)"></p>
                                <p>-</p>
                                <p x-text="Str.dateIndo(semproDetail?.tgl_selesai)"></p>
                            </span>
                        </div>
                    </div>

                    <!--Group-2-->
                    <div class="my-4 flex flex-col gap-1 lg:max-w-2xl"> 
                        <!--C-1-->
                        <div class="">
                            <p class="font-semibold text-gray-600" x-text="__('detail')"></p>
                            <div class="grid mx-2 my-1">
                                <div class="grid grid-cols-1 md:grid-cols-6 text-gray-500/80">
                                    <p class="font-semibold col-span-1" x-text="__('form.field.kontak')"></p>
                                    <div class="col-span-5" x-cloak x-show="semproDetail?.kontak">
                                        <x-themes.basic.pages.wa :kontak="'semproDetail?.kontak'" />
                                    </div>
                                    <p x-clak x-show="!semproDetail?.kontak">-</p>
                                </div>
                                <template x-for="c_one in ['lokasi','narahubung','rekening']">
                                    <div class="grid grid-cols-1 md:grid-cols-6 text-gray-500/80">
                                        <p class="font-semibold col-span-1" x-text="__('form.field.'+c_one)"></p>
                                        <p class="col-span-5 whitespace-pre-line" x-text="Str.capitalize(semproDetail?.[c_one]||'-')"></p>  
                                    </div>
                                </template>
                            </div>
                        </div>
                        <!--C-2-->
                        <div class="">
                            <p class="font-semibold text-gray-600" x-text="__('pricing')"></p>
                            <div class="grid grid-cols-1 sm:grid-cols-1 gap-1 mx-2 my-1">
                                <template x-for="c_two in ['member','non_member']">
                                    <div class="grid grid-cols-3 md:grid-cols-6  text-gray-500/80">
                                        <p class="font-semibold col-span-1 sm:col-span-1" x-text="__('form.field.'+c_two)"></p>
                                        <div class="sm:col-span-5 ">
                                            <p class="w-fit p-1 font-bold text-indigo-950" x-text="Str.currency(semproDetail?.[c_two],true)"></p>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                        <!--C-3-->
                        <div x-cloak x-show="semproDetail?.url_grup_wa">
                            <p class="font-semibold text-gray-600" x-text="__('guide')"></p>
                            <div class="grid grid-cols-1 sm:grid-cols-1  gap-1 mx-2 my-1">
                                <div class="grid grid-cols-1 md:grid-cols-6  text-gray-500/80">
                                    <p class="font-semibold col-span-1" x-text="__('form.field.url_grup_wa')"></p>
                                    <div>
                                        <x-themes.basic.pages.wa-grup :url="'semproDetail?.url_grup_wa'"/>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>

                    <!--Separator-->
                    <div x-cloak x-show="semproDetail?.datapeserta?.status!=null" class="my-2 border-t border-gray-200 -mx-6"></div>

                    <!--Joins-->
                    <div class="flex flex-col gap-1 max-w-md">

                        <div>
 
                            <div  x-cloak x-show="semproDetail && semproDetail.schedule=='ongoing' && !semproDetail?.datapeserta">
                                <button :disabled="load.joinNowAction && selectedJoin==semproDetail?.id" class="button-primary-indigo" @click="joinNow(semproDetail)">
                                    <div x-cloak x-show="load.joinNowAction && selectedJoin==semproDetail?.id" class="loading loading-sm loading-spinner"></div>
                                    <span  x-text="___(['join','now'])"></span>
                                    <svg x-cloak x-show="!load.joinNowAction || selectedJoin!==semproDetail?.id" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                        <path fill-rule="evenodd" d="M8.22 5.22a.75.75 0 0 1 1.06 0l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L11.94 10 8.22 6.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </div>
                            
                            <div x-cloak x-show="semproDetail && semproDetail?.datapeserta" class="flex items-center gap-1 text-blue-600">
                                <svg x-cloak x-show="semproDetail && semproDetail?.datapeserta?.status!='verified'" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg> 
                                
                                <svg x-cloak x-show="semproDetail && semproDetail?.datapeserta?.status=='verified'" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                                
                                <p class="text-sm font-semibold " x-text="__('peserta_status.'+semproDetail?.datapeserta?.status)"></p>  
                            </div>
                        </div>

                        <!--Proof-->
                        <div class="flex flex-col gap-2" x-cloak x-show="semproDetail && ( semproDetail?.datapeserta?.status=='payment_verification' || semproDetail?.datapeserta?.status=='waiting_payment' )">


                            <div class="border border-gray-300 rounded-lg p-2 max-w-xs bg-white">
                                <p class="font-semibold text-gray-600" x-text="__('total_payment')"></p>
                                <div class="flex justify-end">
                                    <p class="p-1 font-bold text-white bg-green-900 w-fit" x-text="Str.currency(semproDetail?.datapeserta?.amount,true)"></p>
                                </div>
                            </div>
                            
                            <div class="flex gap-2 items-center">
                                <button @click="showDialogUpload(true)" class="button-primary" x-text="__('upload')"></button>
                                <p class="text-xs text-green-800" x-text="__('proof_document')"></p>
                            </div>
                            
                            <div class="flex flex-col gap-1" x-cloak x-show="semproDetail && semproDetail?.datapeserta?.status=='payment_verification'" >
                                <div class="flex gap-1 flex-col">
                                    <p class="font-semibold text-gray-600" x-text="__('detail')"></p>
                                    <p class="text-sm" x-text="semproDetail?.datapeserta?.payment_detail||'-'"></p>
                                </div>
                                <div class="flex gap-1 flex-col">
                                    <p class="font-semibold text-gray-600" x-text="__('image')"></p>
                                    <div class="border border-gray-200 rounded w-fit">
                                        <img class="w-32" :src="Str.imageUrl(semproDetail?.datapeserta?.payment_document,app.image.preview)" alt="">
                                    </div>
                                </div>
                            </div>
                            
                        </div>

                    </div>


                </div>
            </div>
            
            <!--Detail-->
            <div class="my-2 p-2">
                <div class="flex items-center justify-center">
                    <img class="w-32" x-cloak x-show="!semproDetail?.brosur_preview" :src="app.defaultCamera" alt="" srcset="">
                    <img class="hover:cursor-pointer" @click="magnify(semproDetail?.brosur)" :src="semproDetail?.brosur_preview" alt="" srcset="">
                </div>

                <div class="my-4 p-4 sm:p-6">

                    <div x-cloak x-show="semproDetail?.deskripsi">
                        <x-themes.basic.markdown-viewer :data="'semproDetail?.deskripsi'"/>
                    </div>
    
                    <!--Empty-list-->
                    <div x-cloak x-show="semproDetail?.deskripsi==null">
                        <x-themes.basic.empty-state/>
                    </div>
    
                </div>
            </div>

            <div class="back-button-nav">
                <!--Back-->
                <button class="back-button-content" @click="panel.to('show')">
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
    document.addEventListener('alpine:init',()=>{
        Alpine.data('semproAccount',()=>({
            routes:{
                "account.sempro.index":"/api/v1/sempro",
                "account.sempro-join":"/api/v1/account/sempro-join",
                "account.sempro-payment-proof":"/api/v1/account/sempro-payment-proof",
                "sempro.index":"/api/v1/sempro"
            },
            init(){
                this.fetchSempro(true)  
            },
            mySempro()
            {
                this.query.set('mysempro',1,true)
                this.fetchSempro(true)
            },
            resetPage()
            {
                this.query.reset()
                this.page.init('sempro')
                this.fetchSempro(true)
            },
            load:Loader(['initial','sempro.index','joinNowAction','uploadProofAction']),
            selectedJoin:'',
            joinNow(data){

                this.selectedJoin=data.id
                                           
                this.load.toggle('joinNowAction')
                api.get(`${this.routes['account.sempro-join']}/${data.id}`)
                    .then(e=>{
                        const status = {
                            202:()=>{
                                notif.warning(e.data['message'])
                            },
                            204:()=>{
                                notif.warning(__('data_already'))
                            },
                            201:()=>{
                                notif.success(__('join_success'))
                                this.fetchActionSempro(data)
                                this.fetchSempro(true)
                            }
                        }

                        try{status[e.status]()}
                        catch(e){}
                    })
                    .finally(()=>this.load.toggle('joinNowAction'))
            },
            semproData:null,
            semproDetail:null,
            dialogs:{
                content:'',
            },
            fetchActionSempro(data)
            {
                api.get(`${this.routes['account.sempro.index']}?id=${data.id}`)
                    .then(Res.statusCode(200,(e)=>{                        
                            this.detailSempro(e.data.data[0])
                    }))
            },
            filterSemproStatus()
            {
                if(this.query.data.status==''){

                    this.query.remove('status')
                }else{

                    this.query.set('status',this.query.data.status,true)
                } 

                this.fetchSempro(true)
            },
            forms:FormRequest(['payment_detail','image']),
            showDialogUpload(show=false)
            {
                this.documents=null;
                this.documentPreview='';
                this.dialogs.content=show?'uploadProofDialog':''
                dialog.toggle()
            },
            cancelUploadProof()
            {
                this.forms.reset()
                this.$refs.uploadProofRef.reset();
                this.showDialogUpload()
                
            },
            uploadProofNow()
            {
                this.forms.bind(this.$refs.uploadProofRef)

                const schema = z.object({
                    payment_detail:savedSchema.defaultString.optional(),
                    image:savedSchema.imageLargeSchema
                })
                .strict();

                this.forms.field.image = this.documents;

                this.forms.bindSchema(schema);

                this.forms.execute()
                .then(data=>{ 
                    
                    this.load.toggle('uploadProofAction')
                    
                    api.post(`${this.routes['account.sempro-payment-proof']}/${this.semproDetail.id}`,data,{
                        headers:{
                        'Content-Type': 'multipart/form-data'
                        }
                    })
                    .then(Res.statusCode(201,()=>{
                        this.fetchSempro(true)
                        this.cancelUploadProof()
                        this.panel.to('show')
                    }))
                    .finally(()=>this.load.toggle('uploadProofAction'))  
                })
            },
            search(query){
                this.searchKey = query
                this.fetchSempro(true)
            },
            page:Page(['sempro']),
            searchKey:'',
            query:Query(['mysempro','status']),
            detailSempro(sempro)
            {
                this.panel.to('detail')
                this.semproDetail = sempro;
            },
            documents:null,
            documentPreview:'',
            documentProofAction(el)
            {
                
                file = el.target.files[0]

                const schema =z.object({
                    image:savedSchema.imageLargeSchema
                })
                .strict();

                const result = schema.safeParse({image:file})

                const {success,data} =result

                if(!success){
                    
                    return this.forms.checkResponse(result.error.flatten().fieldErrors)
                }
                
                this.forms.error = null;

                this.documentPreview=URL.createObjectURL(file);

                this.documents = file;
                
            },
            fetchSempro(initial=false)
            {
                let params = new URLSearchParams()

                if(initial)
                {   
                    this.page.init('sempro')
                }

                params.append('page',this.page.value('sempro'))

                if(this.searchKey!='')
                {
                    params.append('search',this.searchKey)
                }

                this.query.valued().forEach(e=>{
                   params.append(e.key,e.value) 
                }) 

                 this.load.init(initial,'sempro.index')
                 api.get(`${this.routes['account.sempro.index']}?${params}`)
                 .then(Res.statusCode(200,e=>{this.semproData = e             
                 }))
                .finally(()=>this.load.init(initial,'sempro.index'))
            },
            panel:Panels,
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
        }))
    })
</script>