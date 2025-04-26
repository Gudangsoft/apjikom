<x-layouts.default>
  <div x-data="userLibrary" class="max-w-md m-auto h-64 overflow-auto">

    <div class="grid grid-cols-4 gap-2 p-4">
      <template x-for="data in users">
        <div class="border col-span-2">
          <p class="h-32 w-full" x-text="data.name"></p>
          <!-- <img class="h-32 w-full object-cover object-center" :src="'/sample?rand='+data" alt=""> -->
        </div>
      </template>
    </div>

    <p x-text="page"></p>
    <p x-text="lastPage"></p>

    <button class="button-accent-indigo w-full" x-cloak x-show="page<=lastPage" @click="fetchUser">Load more</button>

  </div>
</x-layouts.default>
<script>
  document.addEventListener('alpine:init',()=>{
    Alpine.data('userLibrary',()=>({
        init()
        {
          this.fetchUser()
        },
        users:null,
        page:1,
        lastPage:0,
        fetchUser()
        {
          
          api.get(`/api/sample?page=${this.page}`)
          .then(Res.statusCode(200,e=>{

            this.lastPage =e.data.last_page

          if(this.users==null)
          {
            this.users = e.data.data
            
          }else{
            this.users = [...this.users,...e.data.data]
          }

          this.page++

          }))

        }
    }))
  })
</script>