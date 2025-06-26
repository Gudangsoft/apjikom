<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Contracts\ActionablePermission;
use App\Contracts\ActivityRecordable;
use App\Contracts\Identiable;
use App\Contracts\UseTextEditor;
use App\Enum\LogAction;
use App\Facades\Utils;
use App\Http\Requests\AdminRequest;
use App\Traits\HasActionablePermission;
use App\Traits\HasActivityRecord;
use App\Traits\HasPicture;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Str;

class User extends Authenticatable implements ActionablePermission,UseTextEditor,Identiable,ActivityRecordable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable,HasUlids,HasApiTokens,HasActionablePermission,HasPicture,HasActivityRecord;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'role_id',
        'password',
        'avatar'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'created_at',
        'updated_at',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'two_factor_confirmed_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public const ADMIN_DEFAULT_PASSWORD = 'admin';

    protected static function booted():void
    {
        static::updated(function($model){

            $changed = $model->getDirty();

            if(array_key_exists('password',$changed))
            {
                $model->logWrite(LogAction::UPDATE_PASSWORD->value,Auth::user());
            }

            $allowed = ['name','avatar'];

            if(array_intersect($allowed,array_keys($changed)))
            {
                $model->logWrite('updated',Auth::user());
            }
        });
    }

    /** Relationship */

    public function log(): MorphMany
    {
        return $this->morphMany(ActivityRecord::class,'subject');
    }

    public function role():BelongsTo
    {
        return $this->belongsTo(Role::class,'role_id');
    }

    public function article():MorphMany
    {
        return $this->morphMany(Article::class,'author');
    }

    public function image():MorphMany
    {
        return $this->morphMany(Image::class,'imageable');
    }

    public function asosiasi():BelongsToMany
    {
        return $this->belongsToMany(Asosiasi::class,'admin_asosiasi','user_id','asosiasi_id');
    }

    public function configuration():HasMany
    {
        return $this->hasMany(UserConfiguration::class,'user_id','id');
    }

    /** Function */

    public function logPath():string
    {
        return storage_path('app/logs/'.$this->storagePath().'/laravel.log');
    }

    public function hasRole(string $role) :bool
    {
        return $this->role?->name == $role;
    }

    public function logLogin()
    {
        $this->logWriteContext(LogAction::LOGIN_USER->value,['ua'=>request()->userAgent(),'ip'=>request()->ip()],$this);
    }

    public function createArticle($data)
    {
        return $this->article()
                    ->create($data);
    }

    public function getIdentity()
    {

        if($this->hasRole('administrator'))
        {
            $asosiasi = $this->asosiasi()
                        ->select(['id','nama'])
                        ->wherePivot('user_id',$this->id)
                        ->oldest('asosiasi.created_at')
                        ->get();

            $asosiasi->makeHidden('pivot');

            $this->asosiasi = $asosiasi;
        }

        $this->makeHidden('role');

        return $this;
    }

    public function saveConfiguration($data)
    {
        return $this->configuration()
            ->updateOrCreate(
                [
                    'user_id'=>$this->id,
                    'key'=>$data['key']
                ],
                [
                    'value'=>$data['value']
                ]
                );
    }

    public function saveWebConfiguration($data,Asosiasi $asosiasi)
    {
        $config = WebConfiguration::upsert($data,['key']);

        if($config)
        {
            $asosiasi->logWrite(LogAction::SET_MAIN_ASOSIASI->value,Auth::user());
        }

        return $config;
    }

    public function getConfiguration($key)
    {
        return $this->configuration()
                    ->where('user_id',$this->id)
                    ->where('key',$key)
                    ->first();
    }

    public function removeConfiguration($key)
    {
        return $this->configuration()
                        ->where('user_id',$this->id)
                        ->where('key',$key)
                        ->delete();
    }

    public function updateAvatar($image):?string
    {

        $savedAvatar = $this->updatePicture($image,'avatar');

        if(!$savedAvatar->exists)return null;

        $update = $this->update([
            'avatar'=>$savedAvatar->url
        ]);

        return $update ? $savedAvatar->url : null;

    }

    public function superuser()
    {
        return $this->query()->where(['role_id'=>(new Role())->roleId('superuser')])->first();
    }

    public function super()
    {
        return $this->hasRole('superuser');
    }

    public function saveInGalery($path)
    {
        $disk = Image::disk();

        $fileName = basename($path);
        $fullImagePath = $this->storagePath().DIRECTORY_SEPARATOR.$fileName;

        if(!$disk->copy($path,$fullImagePath))
        {
            return null;
        }

        $thumbnail = Utils::imageThumbnail($disk->path($path));

        return Utils::saveGraphicToAsset($thumbnail,$this->storagePath(),Image::THUMBNAIL.$fileName)
                    ? $this->savedImage($fullImagePath,'user_upload')
                    : null;
    }

    /**
     * @param string $path
     * Fullpath of disk
     */

    public function savedImage(string $path,?string $category=null)
    {
        $data = [
            'path'=>$path,
            'upload_by'=>$this->id
        ];

        if($category)
        {
            $data['category']=$category;
        }

        $this->image()->create($data);

        return $this;
    }

    /**
     * @return string
     * Fullpath of disk
     */

    public function storagePath():string
    {
        return 'user'.DIRECTORY_SEPARATOR.$this->id;
    }

    public function createdDefaultAdmin(AdminRequest $request): User
    {
        $data = $request->validated();

        $data['role_id']=(new Role)->roleId('administrator');

        $data['password']=User::ADMIN_DEFAULT_PASSWORD;

        return User::create($data); 
    }

    public function logoutAllSession()
    {
        $this->tokens()->delete();

        DB::table('sessions')->where('user_id',$this->id)->delete();

        return $this;
    }

    /** Scope Query */

    public function scopeRoleAdmin($query)
    {
        $adminId = (new Role())->roleId('administrator');

        return $query->where('role_id',$adminId);
    }

    public function scopeSearch($query,$key)
    {
        return $query->where('username','like','%'.$key.'%')
                ->orWhere('name','like','%'.$key.'%');
    }

    /** Accessors & Mutators */

    public function setUsernameAttribute($value)
    {
        return $this->attributes['username'] = strtolower($value);
    }

    public function setNameAttribute($value)
    {
        return $this->attributes['name'] = strtolower($value);
    }

    public function getFullNameAttribute()
    {
        return Str::headline($this->name);
    }

    public function getProfilePathAttribute()
    {
        if($this->hasRole('superuser'))
        {
            return route('super.profiles');
        }

        return route('admin.profiles');
    }
}
