<?php

namespace App\Models;

use App\Contracts\ActivityRecordable;
use App\Contracts\TextEditor;
use App\Enum\ArticleStatus;
use App\Enum\LogAction;
use App\Facades\Utils;
use App\Traits\HasActivityRecord;
use App\Traits\HasPicture;
use App\Traits\HasTextEditor;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class Article extends Model implements TextEditor,ActivityRecordable
{
    use HasUlids,HasFactory,HasTextEditor,HasPicture,SoftDeletes,HasActivityRecord;

    protected $guarded = [];

    protected $hidden = [
        'author_type',
        'author_id',
        'deleted_at',
        'created_at',
        'updated_at'
    ];

    protected static $logEvents=['created','updated'];

    protected static $customEvents=['creating','updating'];

    protected static function booted():void
    {
        foreach(static::$customEvents as $event)
        {
            static::$event(function($article)use($event){

                if($event=='creating')
                {
                    if(empty($article->slug))
                    {
                        $article->slug = static::generateUniqueSlug($article);
                    }
                }

                if($event=='updating')
                {
                    if(array_key_exists('title',$article->getDirty()))
                    {
                        $article->slug = static::generateUniqueSlug($article,true);
                    }

                    if(array_key_exists('status',$article->getDirty()))
                    {
                        if($article->status == ArticleStatus::PUBLISHED->value)
                        {
                            $article->logWrite(LogAction::PUBLISHED_ARTICLE->value,Auth::user());
                        }
                    }
                }
            });
        }
    }

    protected static function generateUniqueSlug($page,$update=false):string
    {
        $baseSlug = Str::slug($page->title);
        $slug = $baseSlug;
        $count =1;

        while(static::query()->when($update,fn($q)=>$q->where('id','!=',$page->id))->where('asosiasi_id',$page->asosiasi_id)->where('slug',$slug)->exists())
        {
            $slug ="{$baseSlug}-{$count}";
            $count++;
        }

        return $slug;
    }

    /** Relationship */

    public function category():BelongsTo
    {
        return $this->belongsTo(ArticleCategory::class);
    }

    public function author():MorphTo
    {
        return $this->morphTo('author');
    }

    public function log(): MorphMany
    {
        return $this->morphMany(ActivityRecord::class,'subject');
    }

    public function asosiasi():BelongsTo
    {
        return $this->belongsTo(Asosiasi::class,'asosiasi_id');
    }

    /** Functions */

    public function updateThumbnail($image)
    {
        $contentImage = Utils::imageResizeWidth($image->getRealPath());

        $savedThumbnail = null;

        if($contentImage)
        {
            $savedThumbnail = $this->updatePictureString($contentImage,$image->hashName(),'article.thumbnail');
        }else
        {
            $savedThumbnail = $this->updatePicture($image,'article.thumbnail');
        }

        if(!$savedThumbnail->exists)return null;

        $savedData = $this->update(['thumbnail'=>$savedThumbnail->url]);

        return $savedData ? $savedThumbnail->url :null;       
    }

    public function updateArticle($data)
    {
        if(array_key_exists('published',$data))
        {
            if($data['published']==ArticleStatus::PUBLISHED->value)
            {
                $data['published_at'] = now();
            }

            change_key($data,'published','status');
        }

        return $this->update($data);
    }

    public function statusReader()
    {
        return ArticleStatus::from($this->status)->label();
    }

    public function isOwner()
    {
        if($this->author_id !== Auth::user()->id)
        {
            abort(401,__('auth.unauthorized'));
        }
    }

    public function resolveRouteBinding($value,$field = null)
    {
        return Str::isUlid($value)
                ? $this->where('id',$value)->firstOrFail()
                : $this->where('slug',$value)->firstOrFail();
    }

    public function link(string $website)
    {
        $parts = parse_url($website);

        $base = $parts['scheme'] . '://' . $parts['host'];

        return $website ? $base.'/'.$this->urlSlug : '#';
    }

    public function storagePath()
    {
        return 'article'.DIRECTORY_SEPARATOR.$this->id;
    }

    public function logPath():string
    {
        return storage_path('app/logs/'.$this->storagePath().'/laravel.log');
    }
    
    public function labelReader($model)
    {
        $model->created = $this->created;

        $model->published_label = $this->publishedLabel;

        $model->status_label = $this->statusReader();
    }

    /** Scope Query */

    public function scopeSearch($query,$key)
    {
        return $query->where('title','like','%'.$key.'%');
    }

    public function scopePublishStatus($query,$status)
    {
        return $query->where('status',$status);
    }

    public function scopePublishedArticle($query)
    {
        return $query->with('author')
                    ->with('category')
                    ->where('status',ArticleStatus::PUBLISHED);
    }

    /** Accessor & Mutators */

    public function getUrlSlugAttribute()
    {
        return 'articles/'.$this->slug;
    }

    public function getPublishedLabelAttribute()
    {
        return $this->published_at ? Carbon::parse($this->published_at)->diffForHumans() : null;
    }

    public function getCreatedAttribute()
    {
        return $this->created_at->timezone(config('app.localtimezone'))->format('d M Y H:i');
    }
}
