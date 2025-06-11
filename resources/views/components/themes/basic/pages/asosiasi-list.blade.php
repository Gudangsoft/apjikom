<div x-data class="relative">

    <!--Loading-index-->
    <div x-cloak x-show="load['asosiasi.index']"><x-themes.basic.loading-content/></div>

    <!--Title-->
    <div @title_action="$dispatch('refresh')" class="col-span-2">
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

        <!--Empty-list-->
        <div x-cloak x-show="!dataAsosiasi.data?.length">
            <x-themes.basic.empty-state/>
        </div>

        <!--Content-->
        <div x-cloak x-show="dataAsosiasi.data?.length" class="rounded-lg col-span-2 md:col-span-2 grid grid-cols-1 md:grid-cols-2 my-2 gap-4">
    
            <template x-for="data in dataAsosiasi.data">
    
                <div class="col-span-1 card flex flex-col gap-1">
    
                    <!--Title-asosiasi-->
                    <div class="flex mx-4 mt-4 flex-col sm:flex-row sm:items-center gap-1 justify-between">
                        <button class="flex items-center order-2 sm:order-1 gap-1 min-h-12">
                            <x-themes.basic.pages.avatar-default :image="'data.logo'" :default="'app.organisationImage'" :title="'data.nama'">
                                @slot('content')
                                    <p  class="text-gray-600 text-start  xl:text-xl leading-none" x-text="Str.capitalize(data.nama)"></p>
                                @endslot
                            </x-themes.basic.pages.avatar-default>
                        </button>
                    </div>
    
                    <!--Detail-->
                    <div class="flex mx-4 h-full flex-col">
                        <div class="flex flex-col sm:flex-row justify-between">
                            <p class="text-sm px-2 my-1 order-2 sm:order-1 font-semibold text-gray-600 w-fit" x-text="data.kode"></p>
                            <a x-cloak x-show="data.website" target="_blank"  :href="data.website" class="flex order-1 sm:order-2 items-center gap-1">
                                <span class="underline text-blue-500" x-text="data.website">
                                </span>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
                                    <path fill-rule="evenodd" d="M4.25 5.5a.75.75 0 0 0-.75.75v8.5c0 .414.336.75.75.75h8.5a.75.75 0 0 0 .75-.75v-4a.75.75 0 0 1 1.5 0v4A2.25 2.25 0 0 1 12.75 17h-8.5A2.25 2.25 0 0 1 2 14.75v-8.5A2.25 2.25 0 0 1 4.25 4h5a.75.75 0 0 1 0 1.5h-5Z" clip-rule="evenodd" />
                                    <path fill-rule="evenodd" d="M6.194 12.753a.75.75 0 0 0 1.06.053L16.5 4.44v2.81a.75.75 0 0 0 1.5 0v-4.5a.75.75 0 0 0-.75-.75h-4.5a.75.75 0 0 0 0 1.5h2.553l-9.056 8.194a.75.75 0 0 0-.053 1.06Z" clip-rule="evenodd" />
                                </svg>
                            </a>
                        </div>
                        <p class="border w-fit rounded px-1.5 bg-green-100 border-green-300 font-semibold text-green-900/70" x-text="Str.capitalize(data.pemilik)"></p>
                        <div class="text-gray-500 text-sm my-1">
                            <div class="flex items-center gap-1">
                                <x-themes.basic.pages.kontak :kontak="'data?.kontak'"/>
                            </div>
                            <p class="w-fit px-1" x-text="data.tipe_asosiasi_label"></p>
    
                        </div>
                    </div>

                    <!--Navigation-->
                    @if(isset($content))
                    {{$content}}
                    @endif

                </div>
                
            </template>
    
        </div>

        <!--Pagination-->
        <x-themes.basic.pagination :data="'dataAsosiasi'" :nav="'asosiasiNav'"/>
    </div>


</div>