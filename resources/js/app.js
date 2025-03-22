import './bootstrap';
import.meta.glob([
    '../images/**',
  ]);
import Alpine from 'alpinejs';
import Joi from "joi";
import i18next from 'i18next';
import LanguageDetector from 'i18next-browser-languagedetector';

/** TRANSLATIONS */

i18next.use(LanguageDetector).init({
  detection:{
    order:['htmlTag']
  },
  fallbackLng:['en','id'],
  supportedLngs:['en','id'],
  resources:{
    en:{
      translation:{
        "hello":"Hello",
        "create":"Create",
        "add":"Add",
        "save":"Save",
        "edit":"Edit",
        "update":"Update",
        "delete":"Delete",
        "cancel":"Cancel",
        "username":"Username",
        "fullname":"Full Name",
        "profile":{
          "_":"Profile",
          "desc":"{{action}} Administrator account"
        },
        "validation_error":"Check your submitted data again!",
        "string.alphaDash":"{{field}} field must only contain letters, numbers, dashes, and underscores.",
        "string.fullName":"The {{field}} only letter and space allowed.",
        "created_success":"Data {{name}} has been successfully added to the database.",
        "action_failed":"An error occurred while saving data. Please try again.",
        "nav_show":"Showing {{from}} to {{to}} of {{total}} results.",
        "previous":"Previous",
        "next":"Next",
        "search":"Search",
        "clear":"Clear",
        "empty":"Opps!! data not found"
      }
    },
    id:{
      translation:{
        "string.empty":"{{field}} tidak boleh kosong",
        'hello':'Halo',
        "create":"Buat",
        "add":"Tambah",
        "save":"Simpan",
        "edit":"Ubah",
        "update":"Perbarui",
        "delete":"Hapus",
        "cancel":"Batal",
        "username":"Username",
        "fullname":"Nama Lengkap",
        "profile":{
          "_":"Profil",
          "desc":"{{action}} akun Administrator"
        },
        "validation_error":"Periksa isian anda kembali",
        "string.alphaDash":"{{field}} hanya boleh huruf, angka, dash(-), dan underscore(_).",
        "string.fullName":"Data {{field}} hanya huruf dan spasi yang diperbolehkan.",
        "created_success":"Data {{name}} berhasil ditambahkan ke database.",
        "action_failed":"Terjadi kesalahan saat menyimpan data. Silakan coba lagi.",
        "nav_show":"Menampilkan {{from}} hingga {{to}} dari {{total}} hasil.",
        "previous":"Sebelumnya",
        "next":"Selanjutnya",
        "search":"Cari",
        "clear":"Bersihkan",
        "empty":"Opps!! Data tidak ditemukan"
      }
    }
  }
})

window.__ = (word,option={})=>i18next.t(word,option)

/** FORM VALIDATION */

let customJoi = Joi.defaults((schema)=>{  

  if(i18next.language!="en"){

    return schema.messages({
      "string.empty":__('string.empty',{field:"{{#label}}"})
    })
  }

  return schema
  
})

customJoi = customJoi.extend((joi)=>({
  type:"string",
  base:joi.string(),
  messages:{
    "string.alphaDash":__('string.alphaDash',{field:"{{#label}}"}),
    "string.fullName":__('string.fullName',{field:"{{#label}}"})
  },
  rules:{
    alphaDash:{
      validate(value,helpers){
        if(!/^[A-Za-z0-9_-]+$/.test(value)){
          return helpers.error("string.alphaDash")
        }
        return value
      }
    },
    fullName:{
      validate(value,helpers){
        if(!/^(?! )[A-Za-z ]+(?<! )$/.test(value)){
          return helpers.error("string.fullName")
        }
        return value
      }
    }
  }
}))

window.Joi = customJoi

/** FORM REQUEST */

class FormsRequest{
  constructor(properties){
      this.field ={}

      properties.forEach((prop)=>{
          this.field[prop]=''
      })
      this.errorForm = null;
  }
  getError(err){
      return this.errorForm!=null && (err in this.errorForm) ? 'errorForm' : ''
  }
  check(err){
      let e = {}

      err.forEach(el=>{
          e[el.context.key]=el.message
      })

      this.errorForm = e
  }
  checkResponse(err){
    let e = {}

    for(let key of Object.keys(err)){
      e[key]=err[key][0]
    }
    this.errorForm = e

    
  }
  reset(){
    this.errorForm = null
    for(let key of Object.keys(this.field)){
      this.field[key] = ''
    }
  }
  done(value){
    this.errorForm = null
    let form = new FormData;

    for(let key of Object.keys(value))
    {
      form.append(key,value[key])
    }

    return form
  }
}

window.FormRequest = (args)=>new FormsRequest(args)


/** LOADER */

class LoadingControl{
  constructor(loading){
      loading.forEach(el=>{
          this[el]=false
      })
  }
  toggle(name){
      this[name]=!this[name]
  }
}

window.Loader = (loader)=>new LoadingControl(loader)

/** ALPINE */

window.Alpine = Alpine

Alpine.store('notification',{
  show:false,
  type:'success',
  title:'',
  message:'',
  action(title,message,type='success'){
    this.toggle()
    this.title = title
    this.message = message
    this.type =type
  },
  toggle(){
    this.show = !this.show
    setTimeout(() => {
      this.show = !this.show
    }, 2000);
  }
})

Alpine.store('dialog',{
    show:false,
    toggle(){      
      this.show=!this.show
    }
})

window.notification = (title,message,type)=>Alpine.store('notification').action(title,message,type)

window.dialog = Alpine.store('dialog')

Alpine.start()
