<div x-data="combo(comboData)">
  <div class="relative mt-2">
    <input @click.outside="close" @focus="fetchData" x-model="search" @input.debounce.100ms="fetchData" type="text" class="block w-full rounded-md bg-white py-1.5 pr-12 pl-3 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6" role="combobox" aria-controls="options" aria-expanded="false">
    <button x-cloak x-show="configuration.selected" @click.prevent="reset" class="absolute hover:cursor-pointer inset-y-0 right-0 flex items-center rounded-r-md px-2 focus:outline-hidden">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
            <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
          </svg>
          
    </button>
    <button x-cloak x-show="load['comboboxes']" type="button" class="absolute inset-y-0 right-0 flex items-center rounded-r-md px-2 focus:outline-hidden">
        <div class="loading loading-spinner"></div>
    </button>

    <ul x-cloak x-show="dataOption.length && show" class="absolute z-10 mt-1 max-h-60 w-full overflow-auto rounded-md bg-white py-1 text-base ring-1 shadow-lg ring-black/5 focus:outline-hidden sm:text-sm"  role="listbox">

    <template x-for="data in dataOption">
        <li  class="relative block text-gray-900  flex gap-2 block" role="option" tabindex="-1">
            <button @click.prevent="selectData(data)"   class="flex p-3 hover:bg-gray-100 items-start my-1 w-full hover:cursor-pointer">
                <span class=" truncate" x-text="data[configuration.bind.value]"></span>
            </button>
        </li>
    </template>
    </ul>
  </div>
</div>
<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('combo',(config)=>({
            init()
            {
                this.$watch('configuration',e=>{
                    
                    if(e.isSelect)
                    {
                        this.search = this.configuration.selected[this.configuration.bind.value]
                    }
                })
            },
            reset()
            {
                this.configuration.selected =null
                this.dataOption=[]
                this.configuration.isSelect = false
                this.search = ''
            },
            close()
            {
                this.show=false
                                
                if(!!!this.configuration.selected)
                {
                    this.search = ''
                    this.configuration.isSelect=false
                }
            },
            filled(){
                return this.configuration.isSelect && (this.configuration.selected ? this.configuration.selected[this.configuration.bind.key]:false);
            },
            configuration:config,
            show:false,
            search:'',
            load:Loader(['combobox']),
            selectData(data)
            {
                this.configuration.selected = {
                    [this.configuration.bind.key]:data[this.configuration.bind.key],
                    [this.configuration.bind.value]:data[this.configuration.bind.value]
                }

                this.configuration.isSelect=true                    
                this.search = data[this.configuration.bind.value]
                this.show=!this.show
            },
            dataOption:[],
            fetchData(el)
            {                
                this.configuration.selected=null
                this.configuration.isSelect=false
                this.load.toggle('comboboxes')
                let query = ''
                if(this.search!=='')
                {
                    query = `?q=${this.search}`
                }
                api.get(this.configuration.url+query)
                .then(Res.statusCode(200,e=>{
                    this.dataOption=e.data.message
                    this.show=!this.show
                }))
                .finally(()=>this.load.toggle('comboboxes'))
                
            }
        }))
    })
</script>
