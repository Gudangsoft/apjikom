<x-themes.basic.dashboard :menu="$menu">
<div x-data="trashController">

    <!--Content-dashboard-->
    <section class="content-dashboard m-0! mb-8!">

        <div class="p-2">
            <!--Title-->
            <div class="flex items-center gap-1 mx-2">
                <div class="text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                    </svg>
                    
                </div>
                <div>
                    <h2 class="text-xl font-semibold my-2 text-gray-600" x-text="__('manage_trash')"></h2>
                </div>
            </div>

            <!--Navigation-->
            <div class="m-2 mx-6" >
                <div x-data="{open:false}" class="relative">
                    <div @click="open=!open" @click.outside="open=false" class="p-1 border hover:cursor-pointer flex gap-1 w-fit whitespace-nowrap rounded border-gray-300 text-gray-500 font-semibold w-32" >
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m6 4.125 2.25 2.25m0 0 2.25 2.25M12 13.875l2.25-2.25M12 13.875l-2.25 2.25M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                          </svg>
                        <div class="pl-2 pr-6" x-text="selected||__('choose_data')"></div>
                        <div class="flex flex-col">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="4" stroke="currentColor" class="size-3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 15.75 7.5-7.5 7.5 7.5" />
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="4" stroke="currentColor" class="size-3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>                             
                        </div>
                    </div>
                    <ul x-cloak x-show="open" class="flex flex-col z-20 absolute bg-white gap-1 border border-gray-300 rounded-lg mt-1">
                        <template x-for="(data,index) in actions">
                            <li class="w-full flex items-start justify-start block">
                                <button @click="onAction(index)" class="hover:bg-gray-200 text-gray-600 text-start w-full p-1 px-3 hover:cursor-pointer" x-text="data.text"></button>
                            </li>
                        </template>
                    </ul>
                </div>
            </div>

            <!--Data-->
            <div class="relative">

            <!--Loading-->
            <div x-cloak x-show="load['index']">
                <x-themes.basic.loading-content/>
            </div>


            <!--empty-->
            <div x-cloak x-show="!trash?.data.length && !load['index']">
                <x-themes.basic.empty-state/>
            </div>

            <div x-cloak x-show="trash?.data">
                <table class="sm:mx-6 divide-y divide-gray-300 flex flex-col gap-2">
                    <template x-for="data in trash?.data">
                        <div class="p-2 text-gray-500 bg-gray-50 shadow rounded-lg">
                            <template x-for="(field,index) in _o.keys(data)">
                                <tr x-cloak x-show="field!=='deskripsi'" class="flex flex-col sm:table-row">
                                    <td class="font-semibold" x-text="field"></td>
                                    <td class="sm:px-2"  x-text="data[field]||'-'"></td>
                                </tr>
                            </template>
                            <div class="my-2">
                                <button @click="onRestore(data.id)" class="button-accent-indigo" x-text="__('restore')"></button>
                            </div>
                        </div>
                    </template>
                </table>
                <div x-cloak x-show="trash?.data.length">
                    <x-themes.basic.pagination :data="'trash'" :nav="'userNav'"/>
                </div>
            </div>
        </div>
            
        </div>

    </section>

</div>
</x-themes.basic.dashboard>
<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('trashController',()=>({
            init()
            {
        
            },
            selected:'',
            load:Loader(['index']),
            actions:[
                {
                    title:'asosiasi',
                    text:'Asosiasi'
                },
                {
                    title:'sempro',
                    text:'Seminar & Prosiding'
                },
            ],
            trash:null,
            activeAction:'',
            page:Page(['trash']),
            onAction(action)
            {
                this.selected = this.actions[action].text
                let model = this.actions[action].title
                this.activeAction = action

                let params = new URLSearchParams()

                params.append('page',this.page.value('trash'))

                this.load.toggle('index')

                api.get(`/api/super/trash-list/${model}?${params}`)
                .then(e=>{
                    this.trash = e.data
                })
                .finally(()=>this.load.toggle('index'))
            },
            onRestore(id)
            {
                let model = this.actions[this.activeAction].title

                this.load.toggle('index')

                api.get(`/api/super/trash-restore/${model}/${id}`)
                .then(Res.statusCode(204,()=>{
                    this.page.init('trash')
                    this.onAction(this.activeAction)
                }))
                .finally(()=>this.load.toggle('index'))
                                
            },
            userNav:{
                prev(){
                    this.page.dec('trash')
                    this.onAction(this.activeAction)
                },
                next(){
                    this.page.inc('trash')
                    this.onAction(this.activeAction)
                }
            }
        }))
    })
</script>