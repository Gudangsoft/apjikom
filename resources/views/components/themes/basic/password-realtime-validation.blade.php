<div x-data="realtimeValidation" x-ref="mainElement" x-init="setBinder($refs.mainElement)">

    <ul x-cloak x-show="password!=''"  id="rules" class="flex flex-col gap-1 p-3 text-sm">
        <template x-for="(rule, key) in cz.passwordRequirement" :key="key">
            <li :class="ruleClass(checkRule(rule))">
              <span x-text="icon(checkRule(rule))"></span>
              <span x-text="__('form.password.'+key) ?? key"></span>
            </li>
          </template>
    </ul>
</div>
<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('realtimeValidation',()=>({
            init(){                
            },
            password: '',
            setBinder(el) {                
                this.password = el.previousElementSibling.value;
                
                el.previousElementSibling.addEventListener('input', (e) => {
                    this.password = e.target.value;
                });
            },
            checkRule(rule) {
                if (typeof rule === 'function') {
                    return rule(this.password);
                }
                return rule.test(this.password);
            },

            ruleClass(isValid) {
                return isValid ? 'text-green-600' : 'text-red-600';
            },
            icon(isValid) {
                return isValid ? '✅' : '❌';
            },
        }))
    })
</script>