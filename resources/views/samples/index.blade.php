
<x-layouts.default>

<div x-data="staticData" class="max-w-md m-auto">
  <div x-cloak x-show="asosiasi" class="flex flex-col gap-1">
      <template x-for="data in asosiasi">
            <div class="border p-2">
              <p x-text="data.nama"></p>
              <div @a="alert('asas')">
                  <x-themes.basic.forms.sample :url="'configuration.url'" :key="'configuration.key'"  />
              </div>
            </div>
      </template>
  </div>
  
</div>

</x-layouts.default>

<script>
  document.addEventListener('alpine:init',()=>{
    Alpine.data('staticData',()=>({
        init()
        {
          api.get("/api/sample")
          .then(e=>{
            console.log(e);
            this.asosiasi = e.data
          })
        },
        fetchUser(asosiasi,admin)
        {
          console.log(asosiasi,admin);
          
        },
        configuration:{
          url:'/api/user',
          key:'name',
        },
        asosiasi:null
    }))
  })
</script>