<div x-data>
    <ul x-cloak x-show="{{$field}}!=''"  id="rules" class="flex flex-col gap-1 p-3 text-sm">
    <template x-for="(rule, key) in cz.passwordRequirement" :key="key">
        <li :class="$store.realtimeValidation.ruleClass($store.realtimeValidation.checkRule(rule,{{$field}}))">
          <span x-text="$store.realtimeValidation.icon($store.realtimeValidation.checkRule(rule,{{$field}}))"></span>
          <span x-text="__('form.password.'+key) ?? key"></span>
        </li>
    </template>
    </ul>
</div>