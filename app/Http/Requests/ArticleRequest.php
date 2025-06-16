<?php

namespace App\Http\Requests;

use App\Enum\ArticleStatus;
use App\Facades\Utils;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ArticleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'=>['required',...Utils::defaultFormLength()],
            'category_id'=>['sometimes','exists:article_categories,id'],
            'published'=>['sometimes',Rule::enum(ArticleStatus::class)],
            'deskripsi'=>['sometimes',...Utils::defaultMarkdown()],
        ];
    }
}
