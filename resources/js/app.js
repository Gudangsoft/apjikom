import './bootstrap';
// import.meta.glob([
//     '../images/**',
//   ]);
import Alpine from 'alpinejs';
import i18next from 'i18next';
import LanguageDetector from 'i18next-browser-languagedetector';
import {z,setErrorMap,ZodIssueCode} from 'zod';
import _o from 'lodash/object';
import MarkdownIt from 'markdown-it';

window._o = _o

/** GLOBAL CONFIGURATION */

const app ={
      maxWordMarkdown:10000,
      maxImageFile:20,
      organisationImage:"/assets/organisation.png",
      timezone:"Asia/Jakarta"
}

window.app = app;

/** MARKDOWN VIEWER */

const md = new MarkdownIt({
  html:true
})

window.md = md

/** TRANSLATIONS */

i18next.use(LanguageDetector).init({
  detection:{
    order:['htmlTag']
  },
  debug:false,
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
        "all":"All",
        "repeat":"Repeat",
        "sent":"Send it",
        "upload":"Upload",
        "galery":"Galery",
        "image":"Image",
        "back":"Back",
        "active":"Active",
        "deactivated":"Deactivated",
        "list":"List",
        "crop":"Crop",
        "schedule":"Schedule",
        "filter":"Filter",
        "apply":"Apply",
        "type":{
          "success":"Success",
          "alert":"Alert",
          "warning":"Warning"
        },
        "asosiasi":"Association",
        form:{
          field:{
            "username":"Username",
            "name":"Full Name",
            "email":"Email",
            "password":"Password",
            "captcha":"Captcha",
            "password_confirmation":"Password Confirmation",
            "nama":"Name",
            "pemilik":"Owner",
            "kontak":"Contact",
            "tipe_asosiasi_id":"Type of Association",
            "narahubung":"Contact Person",
            "website":"Website",
            "deskripsi":"Description",
            "image":"Image"
          },
          password:{
            "lowercase":"Must include a lowercase letter",
            "uppercase":"Must include an uppercase letter",
            "number": "Must include a number",
            "symbol": "Must include a symbol",
            "length": "At least 8 characters",
            "short": "Password must be at least 8 characters and include uppercase, lowercase, number, and symbol",
          },
          "empty":"Opps!! data not found",
          "search":"Search",
          "clear":"Clear",
          "too_many_request":"Too many request, please try again later",
          "sign_in":"Sign in",
          "sign_out":"Sign Out",
          "register":"Register",
        },
        pagination:{
          "previous":"Previous",
          "next":"Next",
          "nav_show":"Showing {{from}} to {{to}} of {{total}} results.",
        },
        register:{
          "title":"Create your account now!",
          "subtitle":"Already has account ?",
          "option":"Or continue with",
          "disclaimer":"Use your Google account",
          "disclaimer_desc":"Quick and easy no need to verify email or create a new password."
        },
        login:{
          "title":"Sign in using account",
          "subtitle":"Dont have account ? ",
          "option":"Or continue using",
          "register_now":"Register Now",
          "remember_me":"Remember me",
          "forgot_password":"Forgot password?",
          "info":"If you have got any trouble, please call Administrator "
        },
        profile:{
          "_":"Profile",
          "desc":"{{action}} Administrator account"
        },
        forgot_password:{
          "title":"Forgot your Password !",
          "subtitle":"Enter the email associated with your account we'll send you password reset instruction"
        },
        reset_password:{
          "title":"Reset your Password !",
          "subtitle":"Use strong Password for authentication",
          "reset":"Reset password",
        },
        verify_email:{
          "notification":"Please verify your email address or",
          "link":"Send again"
        },
        zod:{
          "invalid_type_received_undefined":"required.",
          "alphaDash":"field must only contain letters, numbers, dashes, and underscores.",
          "alphaSpace":"field only contain letter and space allowed",
          "fullName":"only letter and space allowed.",
          "fullNameTitle":"only letter and space allowed comma(,) and period (.).",
          "password_confirmation":"Pasword do not macth",
          "allowed_image_type":"File must be an image (jpg, jpeg, or png)",
          "max_image_size":"Image must be less than {{size}} MB"
        },
        "validation_error":"Check your submitted data again!",
        "created_success":"Data {{name}} has been successfully added to the database.",
        "delete_success":"Data successfully deleted.",
        "updated_data":"Data successfully updated.",
        "action_failed":"An error occurred while saving data. Please try again.",
        "permission":"Permission",
        "configuration":"Configuration",
        "restriction":"Restriction",
        "account_created":"Account successfully created !",
        "account_greeting":"Now you can sign in with your account",
        "account_updated":"Account successfully updated !",
        "return_to":"Return to",
        "email_sended":"Email was sended",
        "check_email":"Please check your email, we send you link for verify",
        "markdown_char_alert":"only {{char}} allowed",
        "croppie_caption_image":"Drag & drop files here or click to browse.Image with size {{width}}x{{height}} px."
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
        "all":"Semua",
        "repeat":"Ulangi",
        "sent":"Kirim",
        "upload":"Unggah",
        "galery":"Galeri",
        "image":"Gambar",
        "back":"Kembali",
        "active":"Aktif",
        "deactivated":"Nonaktif",
        "list":"Daftar",
        "crop":"Ambil",
        "schedule":"Jadwal",
        "filter":"Kriteria",
        "apply":"Terapkan",
        "type":{
          "success":"Sukses",
          "alert":"Terjadi kesalahan",
          "warning":"Perhatian !"
        },
        "asosiasi":"Asosiasi",
        form:{
          field:{
            "username":"Username",
            "name":"Nama Lengkap",
            "email":"Email",
            "password":"Password",
            "captcha":"Captcha",
            "password_confirmation":"Ulangi password",
            "nama":"Nama",
            "pemilik":"Pemilik",
            "kontak":"Telepon/Handphone/Whatsapp",
            "tipe_asosiasi_id":"Jenis Asosiasi",
            "narahubung":"Narahubung/Kontak Person",
            "website":"Website",
            "deskripsi":"Deskripsi",
            "image":"Gambar",
            "judul":"Judul",
            "jenis":"Jenis",
            "asosiasi_id":"Asosiasi dan Penyelenggara",
            "tgl_buka":"Tanggal buka",
            "tgl_selesai":"Tanggal selesai",
            "lokasi":"Lokasi",
            "kontak":"Kontak",
            "narahubung":"Narahubung",
            "rekening":"Rekening",
            "pemakalah_dosen":"Pemakalah umum",
            "pemakalah_mahasiswa":"Pemakalah mahasiswa",
            "pemakalah_umum":"Pemakalah umum",
            "peserta":"Biaya Peserta (Non-Pemakalah)",
            "url_panduan":"URL Panduan",
            "url_template":"URL template",
            "url_grup_wa":"URL grup WA",
            "url_terbit_jurnal":"URL terbitkan di jurnal"
          },
          password:{
            "lowercase": "Harus mengandung huruf kecil",
            "uppercase": "Harus mengandung huruf besar",
            "number": "Harus mengandung angka",
            "symbol": "Harus mengandung simbol",
            "length": "Minimal 8 karakter",
            "short":"Password harus minimal 8 karakter dan mengandung huruf besar, huruf kecil, angka, dan simbol."
          },
          "empty":"Opps!! Data tidak ditemukan",
          "search":"Cari",
          "clear":"Bersihkan",
          "too_many_request":"Terlalu banyak permintaan, coba lagi dengan jeda waktu",
          "sign_in":"Masuk",
          "sign_out":"Keluar",
          "register":"Registrasi"
        },
        pagination:{
          "previous":"Sebelumnya",
          "next":"Selanjutnya",
          "nav_show":"Menampilkan {{from}} hingga {{to}} dari {{total}} hasil.",
        },
        register:{
          "title":"Buat akun anda sekarang!",
          "subtitle":"Sudah punya akun ?",
          "option":"Atau buat akun dengan",
          "disclaimer":" Gunakan akun Google",
          "disclaimer_desc":"Mudah dan cepat tidak perlu verifikasi email atau membuat kata sandi baru."
        },
        login:{
          "title":"Masuk ke sistem dengan Akun",
          "subtitle":"Tidak punya akun ? ",
          "option":"Atau masuk dengan",
          "register_now":"Daftar Sekarang",
          "remember_me":"Ingat saya",
          "forgot_password":"Lupa password?",
          "info":"Jika terkendala dengan akun anda, segera hubungi Administrator "
        },
        profile:{
          "_":"Profil",
          "desc":"{{action}} akun Administrator"
        },
        forgot_password:{
          "title":"Lupa password Anda !",
          "subtitle":"Masukan email yang terkait dengan akun anda, kami akan kirimkan instruksi link reset password",
        },
        reset_password:{
          "title":"Atur ulang Password !",
          "subtitle":"Gunakan karakter unik untuk Password",
          "reset":"Ubah password",        
        },
        verify_email:{
          "notification":"Silahkan verifikasi email anda atau",
          "link":"Kirim ulang"
        },
        zod:{
          "password_confirmation":"Pasword tidak sama, silahkan coba lagi",
          "invalid_type_received_undefined":"tidak boleh kosong.",
          "invalid_string":{
            "email":"Format {{validation}} tidak valid"
          },
          "too_small":{
            "string":{
              "not_inclusive":"minimal {{minimum}} karakter."
            }
          },
          "too_big":{
            "string":{
              "not_inclusive":"tidak boleh lebih dari {{maximum}} karakter."
            }
          },
          "alphaDash":"Hanya boleh huruf, angka, dash(-), dan underscore(_).",
          "alphaSpace":"Hanya diperbolehkan karakter huruf dan spasi",
          "fullName":"Data hanya huruf dan spasi yang diperbolehkan.",
          "fullNameTitle":"Data hanya huruf dan spasi yang diperbolehkan koma (,) dan titik(.).",
          "allowed_image_type":"File hanya diperbolehkan (jpg, jpeg, atau png)",
          "max_image_size":"Ukuran gambar tidak boleh melebihi {{size}} MB"
        },
        "validation_error":"Periksa isian anda kembali",
        "created_success":"Data {{name}} berhasil ditambahkan ke database.",
        "deleted_success":"Data berhasil dihapus.",
        "updated_data":"Data berhasil diperbarui.",
        "action_failed":"Terjadi kesalahan saat menyimpan data. Silakan coba lagi.",
        "permission":"Perizinan",
        "configuration":"Konfigurasi",
        "restriction":"Penangguhan",
        "account_created":"Akun berhasil dibuat",
        "account_greeting":"Sekarang anda bisa login dengan akun anda",
        "account_updated":"Akun berhasil diperbarui !",
        "return_to":"Kembali ke",
        "email_sended":"Email sudah terkirim",
        "check_email":"Silahkan cek email untuk verifikasi akun anda",
        "markdown_char_alert":"hanya {{char}} karakter yang diperbolehkan",
        "croppie_caption_image":"Letakkan file Anda di sini atau klik untuk unggah.Gambar dengan ukuran {{width}}x{{height}} px."
      }
    }
  }
})

window.__ = (word,option={})=>i18next.t(word,option)

function concate(arr)
{
  const str = arr.map(e=>{
    return __(e)
  })

  return __(str.join(" "))
  
}

window.___ =(arr)=>concate(arr)
/** FORM VALIDATION */

setErrorMap((issue, ctx) => {
  
  let fieldName = {
    defaultValue:ctx.defaultError
  }   
  
  if(issue.code == ZodIssueCode.invalid_type && issue.received =='undefined')
    {                
    return {message:__('zod.invalid_type_received_undefined',{...fieldName})}   
  }

  if(issue.code == ZodIssueCode.custom && issue.path=='password_confirmation')
  {
    return {message:__('zod.password_confirmation')}
  }
  
  if(i18next.language=='id')
    {
    
    if(issue.code == ZodIssueCode.too_small && !!issue.inclusive)
      {
      return {message:__('zod.too_small.string.not_inclusive',{...fieldName,minimum:issue.minimum})}
    }
    
    if(issue.code==ZodIssueCode.too_big && !!issue.inclusive)
      {
      return {message:__('zod.too_big.string.not_inclusive',{...fieldName,maximum:issue.maximum})}
      
    }
    
    if(issue.code == ZodIssueCode.invalid_string && issue.validation == 'email')
      {
      return {message:__('zod.invalid_string.email',{validation:issue.validation})}
    }

  }
  
  return {message:ctx.defaultError}
  
});

window.z = z
window.cz = {
  alphaDash:{
    check:(val)=>/^[A-Za-z0-9_-]+$/.test(val),
    error:() => ({message:__('zod.alphaDash')}
  )},
  fullName:{
    check:(val)=>/^(?! )[A-Za-z ]+(?<! )$/.test(val),
    error:()=>({message:__('zod.fullName')})
  },
  alphaSpaces:{
    check:(val)=>/^[A-Za-z ]+$/.test(val),
    error:()=>({message:__('zod.alphaSpace')})
  },
  fullNameTitle:{
    check:(val)=>/^[A-Za-z\',\. ]+$/.test(val),
    error:()=>({message:__('zod.fullNameTitle')})
  },
  passwordRequirement:{
    "lowercase":/[a-z]/,
    "uppercase":/[A-Z]/,
    "number":/[0-9]/,
    "symbol":/[^a-zA-Z0-9]/,
    "length": (val) => val.length >= 8,
  },
}

window.savedSchema  = {
  defaultString:z.string().min(3).max(255),
  usernameSchema:z.string().min(2).max(50).refine(..._o.values(cz.alphaDash)),
  nameSchema:z.string().max(100).refine(..._o.values(cz.fullName)),
  captchaSchema:z.string().max(5),
  emailSchema:z.string().email().max(255),
  passwordSchema: z.string()
  .refine((val) => {                            
    return _o.entries(cz.passwordRequirement).every(([key, rule]) => {
      return typeof rule === 'function' ? rule(val) : rule.test(val)
    })
  }, {
    message:
    __('form.password.short'),
  }),
  passwordConfirmationSchema:((data, ctx) => {
    if (data.password !== data.password_confirmation) {
      ctx.addIssue({
        path: ['password_confirmation'],
        code: z.ZodIssueCode.custom,
      });
    }}),
  markdownSchema:z.string().min(10).max(app.maxWordMarkdown),
  imageSchema: z
  .instanceof(File)
  .refine(file => ['image/jpeg', 'image/png', 'image/jpg'].includes(file.type), {
      message: __('zod.allowed_image_type'),
  })
  .refine(file => file.size <= app.maxImageFile * 1024 * 1024, {
      message: __('zod.max_image_size',{size:app.maxImageFile}),
  }),
  amountLimit:(min,max)=>z.coerce.number()
  .optional()
  .refine(val => {
    const num = Number(val)
    return num >= min && num <= max
  }, {
    message: `Nilai harus antara ${min} dan ${max}`,
  }),
  validNumber: z
  .string()
  .optional()
  .refine(val => val === undefined || val.trim() === '' || !isNaN(Number(val)), {
    message: 'Hanya karakter angka',
  })
  .refine(val => {
    if (val === undefined || val.trim() === '') return true
    const num = Number(val)
    return num >= 1000 && num <= 10000000
  }, {
    message: 'Nilai harus antara 1000 dan 10000000',
  }),
  dateIndo:z.string()
  .regex(/^\d{2}-\d{2}-\d{4}$/, { message: 'Format must be DD-MM-YYYY' })
  .refine(val => {
    const [d, m, y] = val.split('-').map(Number)
    const date = new Date(y, m - 1, d)
    return (
      date.getFullYear() === y &&
      date.getMonth() === m - 1 &&
      date.getDate() === d
    )
  }, { message: 'Invalid calendar date' })
}

/** String function */

window.Str = {
    capitalize:(e)=>{
      return e?.replace(/\b\w/g, char => char.toUpperCase());
    },
    truncate:(text,length)=>{
      if(text==undefined)return '';
      return text.length > length ? text.substring(0, length) + '...' : text;
    },
    limit:(str,maxLength)=>{

      const words = str.split(' ');
      let result = '';
    
      for (const word of words) {
        if ((result + word).length > maxLength) {
          return result.trim() + ' ...';
        }
        result += word + ' ';
      }
    
      return result.trim(); 
    },
    date:(str)=>{
      const [day,month,year]=str.split('-').map(Number);

      return new Date(year,month-1,day)
    }
}

/** Actionable for group */

const Actionable = (actions,key)=>key!==undefined && key.length
    ? key.forEach(el=>_o.keys(actions).includes(el) && actions[el]()) 
    : _o.keys(actions).forEach(el=>actions[el]())

window.Actionable = Actionable

/** FORM REQUEST */

class FormsRequest{
  constructor(properties){

      this.field ={};

      this.formRef=null;

      this.schema=null;

      properties.forEach((prop)=>this.field[prop]='')

      this.filled = false

      this.fullFilled=(value)=>{        
          return !!!_o.values(value).filter(f=>f=='').length          
      }

      this.defaultOption={
        formatted:true,
        showError:false
      }

      this.errorForm = null;
  }
  bind(form)
  {
    this.formRef = form
  }
  bindSchema(schema)
  {
    this.schema = schema
  }
  check(err=[]){

    this.formRef!==null && (this._reset_input_error(),this._inputs().map(el=>!_o.keys(err).includes(el.id)||el.setAttribute('data-error',true)))

    this.errorForm = _o.mapKeys(err,(v,k,o)=>{            
      return o[0]=__(`form.field.${k}`,{defaultValue:Str.capitalize(k)})
    })
        
  }
  checkResponse(err)
  {    
    this.errorForm = _o.mapKeys(err,(v,k)=>__(`form.field.${k}`,{defaultValue:Str.capitalize(k)}))
  }
  execute(options)
  {
    const optionUsage = options==undefined ? this.defaultOption 
              : _o.mapValues(this.defaultOption,(val,key)=>key in options ? options[key] : val)

    return new Promise((res,rej)=>{

      let result = this.schema.safeParse(this.cleanField())
      
      if(result.success)return optionUsage.formatted ? res(this.done(result.data)) 
        : res(result.data)   
      
      this.check(result.error.flatten().fieldErrors)

      if(optionUsage.showError) return rej(result.error.flatten().fieldErrors)    
    })
  }
  customSchema(schema,fieldTest)
  {
    const result = schema.safeParse(fieldTest)

    return result.success
  }
  group(field)
  {
    let fieldTest = null
    
    let filterField = _o.pick(this.field,field)

    fieldTest = _o.pickBy(filterField,e=>e !== '' && e !== 'null' && e != null);

    const filterSchema = _o.pick(this.schema.shape,field)    

    const result = z.object(filterSchema).safeParse(fieldTest)
    
    return new Promise((res,rej)=>{
      
      if(!result.success)
      {
        this.check(result.error.flatten().fieldErrors)
        return 
      }
      
      this.check()

      this.errorForm = null

      return res(result.data)
    })

  }
  _inputs(){
    if(this.formRef!=null)
    {
        return _o.keys(this.field).map(id=>this.formRef.querySelector(`#${id}`))
    }
  }
  _reset_input_error(){
    if(typeof this._inputs() == 'undefined')return
    this._inputs().map(el=>el.removeAttribute('data-error'))
  }
  reset(key){
    const actions = {
      resetInput:()=>this._reset_input_error(),
      resetError:()=>this.errorForm=null,
      resetProp:()=>_o.keys(this.field).map(k=>this.field[k]='')
    }
    
    Actionable(actions,key)

  }
  showError()
  {
    this.showErrors = true
  }
  done(value){
    this.reset(['resetInput','resetError'])
    let form = new FormData;
    _o.keys(value).forEach(k=>form.append(k,value[k]))
    return form
  }
  customError(key,value)
  {
      this.check({
        [key]:[[value]]
    })   
  }
  cleanField()
  {
    
    return _o.pickBy(this.field,e=>e !== '' && e !== 'null' && e != null);
    
  }
}

window.FormRequest = (args)=>new FormsRequest(args)

/** FORM QueryBuilder */

class QueryBuilder{
  constructor(keys=[]) {
    this.queries =[]
    this.data = keys.map(key => ({ key, value: '' }));
  }
  bindData(name)
  {
    if(!this.data.length)return
    
    return this.data.filter(e=>e.key==name)[0]
  }
  setRange(name,value){

    let format={
      range:name,
      value
    }

    if(!this.queries.length)
    {
      return this.queries.push(format)
    }

    if(this.queries.length && !this.checkRange().length)
    {
      return this.queries.push(format)
    }

    if(!this.existsRange(name))
    {
      return this.queries.push(format)
    }
    
    this.replaceRange(name,format)
  }
  replaceRange(name,format)
  {    
     this.queries = this.queries.map(f=>(_o.has(f,'range') && f.range ==name) ? format : f)      
  }
  existsRange(name)
  {
    return !!this.checkRange().filter(e=>e.range==name).length
  }
  checkRange()
  {
    return this.queries.filter(e=>_o.has(e,'range'))
  }
  isRange(obj)
  {
    return _o.has(obj,'range')
  }
  removeRange(name)
  {
    if(this.existsRange(name))
    {
      this.queries.filter(e=>_o.has(e,'range') && e.range==name)
    }
    
  }
  remove(key)
  {
    let k = this.get(key)
    
    if(k)
    {
      this.queries = this.queries.filter(e=>e.key !==key)
      this.data = this.data.map(e=>{        
        if(e.key==key)
        {
          e.value=''
        }
        return e
      })
      
      return
    }

    let selectedQuery = this.queries.filter(e=>_o.has(e,'range') && e.range==key);

    let keyFound = _o.keys(selectedQuery[0].value);
    
    this.data = this.data.map(e=>{      
      if(keyFound.includes(e.key))
      {
         e.value='' 
      }
      return e
    })
    
    this.queries = this.queries.filter(e=>!(_o.has(e,'range') && e.range==key))    
    
  }
  get(key) {
    return this.queries.find(q => q.key === key);
  }
  
  set(key, value) {
    const entry = this.queries.find(q => q.key === key);
    if (entry) {
      entry.value = value;
    } else {
      this.queries.push({ key, value });
    }
  }
  valued()
  {
    let val = this.queries.filter(e=>!this.isRange(e));      
    let range = this.checkRange();

    let result=[]

    if(val.length)
    {
      val.forEach(e=>result.push(e))
    }

    if(range.length)
    {
      range.forEach(e=>{
        _o.keys(e.value).forEach(f=>{
          result.push({key:f,value:e.value[f]});
        })
      })
    }

    return result    
  }
}


window.Query =(arr)=> new QueryBuilder(arr);

/** FORM UTILITY */

class ComboControl{
  constructor(url,key,value)
  {
    this.url = url,
    this.bind={
      key:[key],
      value:[value]
    }
    this.search=''
    this.selected=null
    this.isSelect=false
  }
  valued(key,value){
    this.isSelect=true
    this.search = value
    this.selected={
      [this.bind.key]:key,
      [this.bind.value]:value
    }
  }
  reset()
  {
    this.selected =null
    this.isSelect=false
    this.search=''
  }
}

window.ComboBox = (url,key,value)=>new ComboControl(url,key,value)

/** FORM TEXT EDITOR */

class TextEditor{
constructor(galery='',upload='',copy='')
{
  this.routes = {}

  this.routes.galery = galery
  this.routes.upload = upload
  this.routes.copy = copy

  this.easyMDE = null  
  this.value=''
}
setUpload(url)
{
  this.routes['upload']=url
}
setCopy(url)
{
  this.routes['copy']=url
}
setValue(value)
{
  window.easyMDE.value(value)
  this.easyMDE = window.easyMDE
  if(!window.easyMDE.isPreviewActive())
  {
    window.easyMDE.togglePreview()
  } 
}
getValue()
{
  return this.easyMDE.value()
}
reset()
{
  this.value=''
  this.easyMDE=null
  if(window.easyMDE)
  {
    window.easyMDE.value('');
  }
}
}

window.TextEditor = (galery,upload,copy)=>new TextEditor(galery,upload,copy)

/** FORM GROUPS */

class FormGroup{
  constructor(groups)
  {
    this.current = 1
    this.last_page = groups.length
    this.groups =groups    
  }
  field()
  {
    return this.groups.flat()
  }
  inc()
  {
    this.current++
  }
  dec()
  {
    this.current--
  }
  page(num)
  {
    return this.current ==num
  }
  isFirst()
  {
    return this.current!=1
  }
  isLast()
  {
    return this.current<this.last_page
  }
  group(index)
  {
    return this.groups[index-1]
  }
  reset()
  {
    this.current =1
  }
}

window.FormGroup =(groups)=> new FormGroup(groups)

/** UPLOAD PROGRESS */
class Uploader{
  constructor()
  {
    this.progress={}
    this.init()

  }
  init()
  {
    this.progress={
      percent:0,
      abortSignal:new AbortController()
    }
  }
  percentage(value)
  {
    this.progress.percent = Math.round((value.loaded * 100) / value.total);
  }
  signal()
  {
    return this.progress.abortSignal.signal
  }
}

window.uploadInit =()=>new Uploader()

/** PAGINATION */

class Pagination{
  constructor(obj)
  {
    this.data={}

    obj.forEach(e=>{
      this.data[e]={
          page:1
      }
      
    })
  }
  exists(page)
  {
    if(!_o.keys(this.data).includes(page))
      {
        throw new Error('page not found')
      }
  }
  init(page)
  {
    this.exists(page)
    this.data[page].page=1
  }
  value(page)
  {
    this.exists(page)
    return this.data[page].page
  }
  dec(page)
  {
    this.exists(page)
    if(this.data[page].page==1)return
    this.data[page].page--;
    
  }
  inc(page)
  {
    this.exists(page)
    this.data[page].page++
  }
}

window.Page = (arr)=>new Pagination(arr)
  
/** LOADER */

class LoadingControl{
  constructor(loading){
      loading.forEach(el=>this[el]=false)
  }
  toggle(name){
      this[name]=!this[name]
  }
  init(initializer,name)
  {    
    if(!!initializer)
    {
      this.toggle('initial')
      
    }else
    {
      this.toggle(name)
    }
    
  }
}

window.Loader = (loader)=>new LoadingControl(loader)

/** UTILITY */

window.truncate = (text,length)=>{  
  if(text==undefined)return '';
  return text.length > length ? text.substring(0, length) + '...' : text;
}

window.up =()=>{
  window.scrollTo({
    top: 0,
    behavior: 'smooth'
});  
}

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
    content:'',
    show:false,
    toggle(content=null){
      if(content!=null && this.content=='')
      {
          this.content = content
      }
      if(content!=null && this.content!=='')
      {
        this.content = ''
      }      
      this.show=!this.show
    }
})

Alpine.store('realtimeValidation',{
  checkRule(rule,password) {
      if (typeof rule === 'function') {
          return rule(password);
      }
      return rule.test(password);
  },

  ruleClass(isValid) {
      return isValid ? 'text-green-600' : 'text-red-600';
  },
  icon(isValid) {
      return isValid ? '✅' : '❌';
  },
})

window.notification = (title,message,type)=>Alpine.store('notification').action(title,message,type)

window.dialog = Alpine.store('dialog')

Alpine.start()
