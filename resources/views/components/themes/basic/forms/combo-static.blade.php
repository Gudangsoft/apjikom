<div x-data="comboStatic({{$data}})" class="relative" @click.outside="reset">
    <div @click="openSearch" class=" hover:cursor-pointer " >
        <input x-model="config.value" type="text" disabled class="input disabled:bg-transparent! pointer-events-none">
    </div>
    <button x-cloak x-show="config.value!=''" @click.prevent="reset,config.value=''" class="absolute hover:cursor-pointer right-0 top-0 mt-[1%] text-gray-600 mx-1 p-1">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-5">
            <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
          </svg>
          
    </button>
    <div x-cloak x-show="open" x-trap="open" class="mt-1 z-10 bg-white absolute rounded border h-44 overflow-scroll  w-full border-gray-300">
        <div class="p-2">
            <input x-ref="search" @keyup="action" type="text" class="input">
        </div>
        <ul x-cloak x-show="match.length"  class=" bg-white flex left-0 flex-col gap-1  my-1 w-full">
            <template x-for="data in match">
                <li @click="setValue(data.item)" class="text-gray-600 hover:bg-gray-100 hover:cursor-pointer p-1 px-2" x-text="data.item"></li>
            </template>
        </ul>
    </div>
</div>
<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('comboStatic',(config)=>({
            config,
            match:[],
            open:false,
            init()
            {
            },
            openSearch(){
                this.open =true
                this.$nextTick(() => {
                    this.$refs.search.focus()
                    this.def()
                })
            },
            setValue(e)
            {
                this.config.value=e
                this.reset()
            },
            def(){

                this.$refs.search.value=''
                
                sample = []

                max = this.config.data.length<5?this.config.data.length:5;

                for(x=0;x<max;x++)
                {
                    sample.push({item:this.config.data[x]})
                }

                this.match = sample
                
            },
            reset()
            {   
                this.$refs.search.value =''
                this.match=[]
                this.open=false
            },
            action(e){

                key = e.target.value
                
                const fuse = new Fuse(this.config.data)

                this.match =fuse.search(key)
            }
        }))
    })
</script>