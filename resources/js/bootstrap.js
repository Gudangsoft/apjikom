import axios from 'axios';

window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
window.axios.defaults.withCredentials = true
window.axios.defaults.withXSRFToken = true;

class AxiosWrapper {
    
    constructor(){
        const instance = axios.create({
            headers: {
                'Content-Type': 'application/json',
            }
        })
        
        instance.defaults.headers.common['X-Requested-With']='XMLHttpRequest';
        instance.defaults.withCredentials = true;
        instance.defaults.withXSRFToken=true;
        
        this.instance = instance
        this.defaultErrorHandler = (error)=>{
            
            if(error.response?.status == 401|| error.response?.status==403)
            {
                notification('',error.response.data.message,'alert')
            } 

            if(error.response?.status == 422)
            {

                notification('',error.response.data.message,'alert')
                
                return Promise.reject(error.response)      
            }

            if(error.response?.status == 429)
            {   
                let retry_after = ''

                if(error.response?.data.retry_after)
                {
                    retry_after = error.response?.data.retry_after
                }  

                notification('Info',__('form.too_many_request')+' '+retry_after,'warning')  
                
                return       
            }

           if(error.code === 'ERR_CANCELED')
           {
            return Promise.reject(error)
           }
            
            
            if(error.response?.status < 500){
                
                return Promise.reject(error)      
            }
        }
    }
    
    request(method, url, data, config = {}) {        
        const methodsWithData = ['post', 'put', 'patch'];

        if (methodsWithData.includes(method.toLowerCase())) {
          // Methods that accept (url, data, config)
          return this.instance[method](url, data, config)
            .catch(this.defaultErrorHandler)
            .finally(() => this._removeInterceptor());
        } else {
          // Methods like GET, DELETE accept (url, config)
          return this.instance[method](url, config)
            .catch(this.defaultErrorHandler)
            .finally(() => this._removeInterceptor());
        }
    }

    get(url, config) { return this.request('get', url, null, config); }

    post(url, data, config) { return this.request('post', url, data, config); }

    patch(url, data, config) { return this.request('patch', url, data, config); }

    put(url, data, config) { return this.request('put', url, data, config); }

    delete(url, config) { return this.request('delete', url, null, config); }
    
    _removeInterceptor() {        
        if (this.tempInterceptorId !== undefined) {
            this.instance.interceptors.response.eject(this.tempInterceptorId);
            this.tempInterceptorId = undefined;
        }
    }
}

const api = new AxiosWrapper();

window.api = api;

const response = {
    statusCode:(status,callback =null)=>(response)=>{        
        if(response.status === status && callback!==null && typeof callback == 'function'){
          callback(response)
        }
        return response
      },
    errorValidation:(callback)=>(error)=> {

        if(error.status==422 && typeof callback == 'function')
        {
            callback(error.data)
        }
    }
}

window.Res = response
