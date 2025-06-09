@once
@push('scripts')
<script src="{{ asset('assets/js/Sortable.min.js') }}"></script>
@endpush
@endonce
<x-layouts.default>
<div x-data="sortable">
  <div class="max-w-md m-auto">
    <div x-ref="rendermenu">

    </div>

    <div>
      <button class="button-primary" @click='saveOrder'> save</button>
    </div>
  </div>
</div>
</x-layouts.default>
<script>
  document.addEventListener('alpine:init',()=>{
    Alpine.data('sortable',()=>({
      routes:{
        "admin.menu-asosiasi": "/api/admin/menu-asosiasi",
        "admin.menu-asosiasi-reorder": "/api/admin/menu-asosiasi-reorder"

      },
      init()
      {        

        const asosiasi = '01jwzet93g4mgkjm835qherksn';

        api.get(`${this.routes['admin.menu-asosiasi']}/${asosiasi}`)
          .then(e=>{
            this.menus=e.data.nested
            this.$nextTick(()=>{
              this.initSortable(this.$refs.menuList);
            })
          })
        // const sortable = Sortable.create(this.$refs.items)
      },
      initSortable(el)
      {

        m = this.traverse(this.menus)        

        this.$refs.rendermenu.appendChild(m)

        for(x=1;x<this.x;x++)
      {

        Sortable.create(document.getElementById(`menu-${x}`),{
          onEnd:()=>{
            this.updateOrder()
          }
        })
      }
        

      },
      x:1,
      traverse(items)
      {
        const ul = document.createElement('ul');
                    ul.setAttribute('class','flex flex-col gap-2')
                    ul.setAttribute('id',`menu-${this.x++}`)
        
        items.forEach(item => {
          const li = document.createElement('li');
          li.setAttribute('class','p-2 border hover:cursor-move')
          li.setAttribute('data-id', item.id);
          li.setAttribute('data-title', item.title);
          
          const titleDiv = document.createElement('div');
          titleDiv.textContent = item.title;
          
          li.appendChild(titleDiv);
          
          if (Array.isArray(item.children) && item.children.length > 0) {
            const childrenUl = this.traverse(item.children); // recursive call
            li.appendChild(childrenUl);
          }
          
          ul.appendChild(li);
        });
        
        return ul;
        
      },
      flattenOrder(nested, parentId = null, flat = []) {
        nested.forEach((item, index) => {
          const li = this.$refs.rendermenu.querySelector(`li[data-id="${item.id}"]`);
          const title = li ? li.dataset.title : '';
          
          flat.push({
            id: item.id,
            parent_id: parentId,
            sort_order: index,
            title
          });
          
          if (item.children?.length) {
            this.flattenOrder(item.children, item.id, flat);
          }
        });
        
        return flat;
      },
      flatMenu:[],
      updateOrder()
      {
        const getOrder = (ul, parentId = null) => {
          return Array.from(ul.children)
          .filter(el => el.tagName === 'LI')
          .map((li, index) => {
            const id = li.dataset.id;
            const title = li.dataset.title
            const childUL = li.querySelector(':scope > ul');            
            return {
              id,
              title,
              parent_id: parentId,
              sort_order: index,
              children: childUL ? getOrder(childUL, id) : []
            };
          });
        };
        
        var nested = getOrder(document.getElementById('menu-1'));
        this.flatMenu = this.flattenOrder(nested);


        console.log(this.flatMenu);
        
        
      },
          
      saveOrder() {
                const asosiasi = '01jwzet93g4mgkjm835qherksn';
    
                api.post(`${this.routes['admin.menu-asosiasi-reorder']}/${asosiasi}`, {
                    order: this.flatMenu
                })
                .then(() => alert('Menu order saved!'))
                .catch(e => alert('Failed to save menu order: ' + e.message));
            },
      menus:[]
    }))
  })
</script>