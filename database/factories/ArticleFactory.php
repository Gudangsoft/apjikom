<?php

namespace Database\Factories;

use App\Enum\ArticleStatus;
use Illuminate\Database\Eloquent\Factories\Factory;
use ILluminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->words(3,true);

        return [
            'asosiasi_id'=>'default',
            'title'=>$title,
            'slug'=>Str::slug($title),
            'author_type'=>'default',
            'author_id'=>'default',
            'status'=>ArticleStatus::DRAFT->value
        ];
    }

    public function withAuthor($author=null)
    {
        return $this->state(function($attribute)use($author){
            return [
                'author_type'=>get_class($author),
                'author_id'=>$author->id
            ];
        });
    }
}
