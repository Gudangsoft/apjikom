import './bootstrap';
import Alpine from 'alpinejs';
import i18next from 'i18next';
import LanguageDetector from 'i18next-browser-languagedetector';
import {z,setErrorMap,ZodIssueCode} from 'zod';
import _o from 'lodash/object';
import MarkdownIt from 'markdown-it';
import en from '../locales/en'
import id from '../locales/id'
import Fuse from 'fuse.js';
import { focus } from '@alpinejs/focus';

Alpine.plugin(focus);

window._o = _o

/** GLOBAL CONFIGURATION */

const app ={
      maxWordMarkdown:10000,
      maxImageFile:2,
      maxImageLarge:5,
      logo:"/assets/logo.jpg",
      organisationImage:"/assets/organisation.png",
      defaultCamera:"/assets/camera.svg",
      defaultUser:"/assets/user.png",
      defaultActivity:"/assets/placeholders/activity.svg",
      timezone:"Asia/Jakarta",
      image:{
        thumbnail:"thumb-",
        preview:"preview-"
      },
      prefix:{
        oa:"account",
        ua:"admin",
        su:"super"
      },
      semproStatus:{
        "upcoming":"upcoming",
        "ongoing":"ongoing",
        "expired":"expired"
      },
      pesertaStatus:{
        "notjoin":"notjoin",
        "joined":"joined"
      },
      articleStatus:{
        "DRAFT":1,
        "PENDING":2,
        "PUBLISHED":3,
        "ARCHIEVED":4
      },
      static:"/assets/static/",
      socmedShare:{
        "facebook":"https://www.facebook.com/sharer/sharer.php?u=",
        "twitter":"https://twitter.com/intent/tweet?url=",
        "linkedin":"https://www.linkedin.com/sharing/share-offsite/?url=",
        "whatsapp":"https://wa.me/?text=",
        "telegram":"https://t.me/share/url?url="
      }
}

window.activity =(activity)=>{
  return __('activity.'+activity)
}

window.copy = {
  text:(str)=>{
    navigator.clipboard.writeText(str).then(() => notif.success(__('copied_text')))
  }
}

window.app = app;

/** READING TIME */

window.readingTime = (text)=>{
  const wordsPerMinute = 200;
  const wordCount = text.trim().split(/\s+/).length;
  const minutes = Math.ceil(wordCount / wordsPerMinute);

  const number = new Intl.NumberFormat(document.documentElement.lang).format(minutes);

  const unitMap = {
    'en': 'min read',
    'id': 'menit baca',
  };

  const unit = unitMap[document.documentElement.lang] || 'min read';

  return `${number} ${unit}`
}

/** Searching */

window.Fuse = Fuse

/** MARKDOWN VIEWER */

const md = new MarkdownIt({
  html:true
})

window.md = md

/** TRANSLATIONS */

i18next.use(LanguageDetector).init({
  detection:{
    order:['htmlTag'],
    caches:[]
  },
  debug:false,
  fallbackLng:['en','id'],
  supportedLngs:['en','id'],
  resources:{
    en:{
      translation:en
    },
    id:{
      translation:id
    }
  }
})

window.__ = (word,option={})=>i18next.t(word,option);

function concate(arr)
{
  const str = arr.map(e=>{
    if(!/[a-zA-Z0-9]$/.test(e))
    {
      return e;
    }
    return __(e)
  })

  return str.join(" ")
  
}

window.___ =(arr)=>concate(arr)


window.lang = i18next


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
  requiredIf:(condition, fields) =>{
    const result = {};

    for (const key in fields) {
      result[key] = condition ? fields[key] : fields[key].optional();
    }
  
    return result;
    
  },
  createImageSchema:(width,height,size=app.maxImageLarge)=>
  {
    return z.object({
      image:z
        .instanceof(File)
        .refine((file)=>new Promise((resolve)=>{
            const img = new Image();
            const objectUrl=URL.createObjectURL(file);
            img.onload=()=>{              
              const isValid=img.width === width && img.height=== height && file.size <= size*1024*1024;
              URL.revokeObjectURL(objectUrl);
              resolve(isValid)
            };
            img.onerror=()=>{
              URL.revokeObjectURL(objectUrl)
              resolve(false)
            };
            img.src=objectUrl

        }),{
          message:`Image must be ${width} x ${height} px or size below ${size} mb`
        })
    })
    
  },
  }

window.savedSchema  = {
  defaultString:z.string().min(3).max(255),
  boolValue: z.string().transform(val=>val==1?1:0),
  booleans:z.boolean().transform(val=>val?1:0),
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
  imageLargeSchema: z
  .instanceof(File)
  .refine(file => ['image/jpeg', 'image/png', 'image/jpg'].includes(file.type), {
      message: __('zod.allowed_image_type'),
  })
  .refine(file => file.size <= app.maxImageLarge * 1024 * 1024, {
      message: __('zod.max_image_size',{size:app.maxImageLarge}),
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
    capitalizeFirst:(text)=>{
      return  text.charAt(0).toUpperCase() + text.slice(1).toLowerCase();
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
    },
    imageUrl:(str,prefix)=>{
      if(str ==undefined)
      {
        return '';
      }
      const url = new URL(str)
      const segments = url.pathname.split("/");
      const filename = segments.pop();
      const newFilename = `${prefix}${filename}`;
      
      segments.push(newFilename);
      
      const newPathname = segments.join("/");
      return `${url.origin}${newPathname}`;
      
    },
    dateIndo(date)
    {
      try{
        return dayjs(date,'DD-MM-YYYY').format('DD MMMM YYYY')
      }catch(e)
      {
        
      }
    },
    currency(str,sign=false)
    {
      let amount = ''

      if(str!='' && str!=null && str!=undefined)
      {
        amount= str.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
      }

      return sign ? 'Rp. '+amount : amount;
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
  checkSchema(schema,field)
  {
    const result = schema.safeParse(field)

    if(!result.success)                        
    {
      let err = {
        success:false,
        data:{
          key:'',
          value:''
        }
      }

      const  r = result.error.flatten().fieldErrors

      _o.keys(r).forEach(e=>{
        err.data.key=e
        err.data.value=r[e][0]
      })

      return err
    }

    return result;

  }
  onlyError(schema)
  {
      let err = schema.error.flatten().fieldErrors;

      return {
        key:_o.keys(err)[0],
        value:err[_o.keys(err)[0]][0]
      }
      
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

    this.data={}

    this.onlyKey =[]

    keys.forEach(e=>{
      this.data[e]=''
    })
    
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
  remove(key)
  {
    const query = this.get(key);

    if (query) {
      this.queries = this.queries.filter(q => q.key !== key);
      _o.set(this.data, key, '');
      return;
    }
  
    const rangedQuery = this.queries.find(q => _o.has(q, 'range') && q.range === key);
    
    if (rangedQuery && typeof rangedQuery.value === 'object' && rangedQuery.value !== null) {
      _o.keys(rangedQuery.value).forEach(fieldKey => {
        if (_o.has(this.data, fieldKey)) {
          _o.set(this.data, fieldKey, '');
        }
      });
    }
    this.queries = this.queries.filter(q => !(_o.has(q, 'range') && q.range === key));  
  }
  get(key) {
    return this.queries.find(q => q.key === key);
  }
  reset()
  {
    this.queries=[]
    
    _o.keys(this.data).forEach(key=>this.data[key]='')
  }
  set(key, value,onlyKey=false) {

    if(onlyKey)
    {
      this.onlyKey.push(key)
    }
    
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
      val.forEach(e=>{
        if(e.value!='')
        {
          result.push(e)
        }
      })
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

class ComboStatic{
constructor(key){

  this.store={}

  key.forEach(e=>{
    this.store[e]={
      data:[],
      value:''
  }})
}
setData(e,arr)
{
  
  if(this.exists(e))  {
    this.store[e].data=arr
    
  }
}
exists(e)
{
  return _o.keys(this.store).includes(e)
}
getData(e)
{
  if(this.exists(e))
  {
    return this.store[e] 
  }
}
getValue(e)
{
  if(this.exists(e))  {
    return this.store[e].value
  }
}
setValue(e,value)
{
    if(this.exists(e))
    {
      this.store[e].value=value
    }
}
}

window.Combo = (arr)=> new ComboStatic(arr)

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

/** PANELS */

window.Panels = {
  views:'show',
  is(view)
  {
    return this.views==view
  },
  to(view)
  {
    this.views=view
  },
  startWith(view)
  {
    return this.views.split('.')[0]==view
  },
  label()
  {
    return this.views.split('.')[1]
  }
}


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

window.util = {
  eventis:(start,end)=>
  {
    let status = '';
    
    if (end.isBefore(Date(), 'day')) {
      status = 'expired';
    } else if (start.isAfter(Date(), 'day')) {
      status = 'upcoming';
    } else {
      status = 'ongoing';
    }

    return status;
    
  }
}



/** PROMPTER */

Alpine.store('prompter',{
  show:false,
  value:null,
  config:null,
  _resolve: null,
  _reject: null,
  lock:false,
  agree(){
    this.lock = true
    this.value = true
    this._resolve?.(true)
  },
  close()
  {
    this.value = false
    this.show=false
    this.lock = false;
    this._cleanup()
  },
  cancel(){
    this.value = false
    this.show = false
    this._resolve?.(false)
    this._cleanup()
  },
  _cleanup() {
    this._resolve = null
    this._reject = null
    dialog.toggle()
  },
  configure:{
    save:{
      title:__('save_data'),
      text:__('save_description')
    },
    delete:{
      title:__('delete_data'),
      text:__('delete_description')
    }
  },
  get title()
  {
    if(typeof this.config==='string' && _o.keys(this.configure).includes(this.config))
    {
      return this.configure[this.config]['title'];
    }

    return this.config?.title;

  },
  get text()
  {
    if(typeof this.config==='string' && _o.keys(this.configure).includes(this.config))
      {
        return this.configure[this.config]['text'];
      }
  
      return this.config?.text;
  },
  get iconDanger()
  {
    return (this.config=='delete') 
  }
})

window.prompter = {
  show:(config)=>{
    Alpine.store('prompter').show = true
    Alpine.store('prompter').config = config
    dialog.toggle()
    return new Promise((resolve, reject) => {
      Alpine.store('prompter')._resolve = resolve
      Alpine.store('prompter')._reject = reject
    })
  },
  custom:(title,description)=>{
    Alpine.store('prompter').show = true;
    Alpine.store('prompter').config ={
      title:title,
      text:description
    };
    dialog.toggle()
    return new Promise((resolve, reject) => {
      Alpine.store('prompter')._resolve = resolve
      Alpine.store('prompter')._reject = reject
    })
  },
  close(){
    Alpine.store('prompter').close()
  },
  lock()
  {
    Alpine.store('prompter').lock = true

  }
}

/** POPUP */

Alpine.store('popup',{
  show:false,
  title:'',
  text:'',
  close()
  {
    this.show = false
    this.title=''
    this.text=''
    dialog.toggle()
  }
})

window.popup = {
  show:(message,title)=>{
    Alpine.store('popup').show=true
    Alpine.store('popup').title=title||__('information')
    Alpine.store('popup').text=message
    dialog.toggle()
    
    setTimeout(() => {
      Alpine.store('popup').close()      
    }, 2000);
  }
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

window.dialog = Alpine.store('dialog')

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

window.notif ={
  success(message){
    notification('',message)
  },
  warning(message){
    notification('',message,'warning')
  },
  alert(message)
  {
    notification('',message,'alert')
  }
}

Alpine.store('sample',{
  async select(url)
  {
    return (await api.get(url)).data;
  },
  reset()
  {
    return {open:false,search:'',combo:null}
  }
})

Alpine.store('comboButton',{
  select(url,search)
  {
      let query = ''
      
      if(search!=='')
        {
        
        query = `?q=${search}`
        
        return api.get(`${url}${query}`);
      }    

      return Promise.reject();
  },
  reset()
  {
    return {open:false,search:'',combo:null}
  }
})

Alpine.store('users',{
  routes:{
    "share.profile":"/api/share/profile"
  },
  data:{},
  fetchUser()
  {
      api.get(this.routes['share.profile'])
      .then(e=>{
          this.data=e.data                
      })
  },
  setAsosiasi(asosiasi)
  {
    this.data['asosiasi']=asosiasi;
  },
  isMember(id)
  {
    if(this.data?.asosiasi?.length)
    {
      return !!this.data?.asosiasi?.filter(e=>e.id==id).length;
    }
  },
  memberStatus(id)
  {
    if(this.data?.asosiasi?.filter(e=>e.id==id).length)
    {

      return this.data?.asosiasi?.filter(e=>e.id==id)[0]['member_status_label'];
    }
  },
  isJoined(sempro)
  {
      if(!this.data.peserta.length)
      {
        return false
      }

     return !!this.data.peserta.find(obj=>obj.sempro_id==sempro.id);
  },
  sempro(sempro)
  {
    if(!_o.keys(this.data.peserta).length || sempro==null)
    {
        return false
    }
    
    return this.data?.peserta.find(obj=>obj.sempro_id==sempro.id)
  },
  fetch()
  {
    return api.get(this.routes['share.profile']);
  }
})

Alpine.store('webApp',{
    get lang()
    {
      return document.documentElement.lang;
    },
    get isDarkTheme()
    {
      return localStorage.getItem('app.isDark')=='true';
    },
    changeTheme(el)
    {
      localStorage.setItem('app.isDark',el.target.checked)
      document.documentElement.setAttribute('data-theme',el.target.checked ? 'dark' : 'light')
      
    },
    changeLang(lang)
    {
      const form = new FormData;

      form.append('locale',lang)
      
      api.post(`/api/share/set-language`,form)
      .then(Res.statusCode(204,()=>{
        localStorage.setItem('app.lang',lang)
        window.location.reload()

      }))
    }
})

window.users = ()=>Alpine.store('users')

Alpine.store('magnify',{
  show:false,
  url:'',
  action(url)
  {
    this.show = true
    this.url=url
    dialog.toggle()
  },
  close(){    
    this.show = false
    this.url=''
    dialog.toggle()
  }
})

window.magnify =(url)=>{
  Alpine.store('magnify').action(url)
}

Alpine.start()
