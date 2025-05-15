
<x-layouts.default>

<div x-data="staticData" class="max-w-md m-auto">
  
  <div>
    <input x-model="field" type="text" class="input">
    <button @click="add" class="button-primary">Add</button>
  </div>
  
  <div>
      <template x-for="(val,index) in data" :key="index">
        <div>
          <p x-text="val"></p>
          <button @click="remove(index)">x</button>
        </div>
      </template>
  </div>

  <div>
    <button @click="save">simpan</button>
  </div>
  
</div>

</x-layouts.default>

<script>
  document.addEventListener('alpine:init',()=>{
    Alpine.data('staticData',()=>({
      init(){
        api.get(`${app.static}ilmu.json`)
        .then(e=>{
          z = e.data.data.map(f=>{
            return f.toLocaleLowerCase()
          })

          this.data = z

        })
      },
      field:'',
      data:[],
      add()
      {
          if(this.field!==''&& !this.data.includes(this.field.toLocaleLowerCase()))
          {
            this.data.push(this.field)
            this.field = ''
            return
          }

          notification('','data sudah ada','info')
      },
      remove(x)
      {
        this.data.splice(x,1)
      },
      save()
      {

        let form = new FormData;
        
        f = JSON.stringify(this.data)


        const file = new File(
          [JSON.stringify(this.data, null, 2)], // pretty-printed JSON
          'data.json',
          { type: 'application/json' }
        );

        form.append('file',file)

        console.log(form);
        
      }
    }))
  })
</script>