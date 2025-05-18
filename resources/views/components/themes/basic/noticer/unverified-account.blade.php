<div x-data="verifyAccount">    
    <div class="bg-red-100/70 outline-1 outline-red-200 p-3 rounded ">
        <p class="text-red-900">
            <span x-text="__('verify_email.notification')"> </span>
            <button @click="resendVerify" class="button-optional underline text-red-900!" x-text="__('verify_email.link')"></button>
        </p>
    </div>
</div>
<script>
    document.addEventListener('alpine:init',()=>{
        Alpine.data('verifyAccount',()=>({
            routes:{
                "verification.send":"/email/verification-notification"
            },
            resendVerify()
            {
                api.post(this.routes['verification.send'])
                .then(Res.statusCode(202,()=>{
                    notification(__('email_sended'),__('check_email'))
                }))
            }
        }))
    })
</script>