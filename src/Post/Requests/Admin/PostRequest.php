<?php

namespace Hexatex\LaravelPost\Post\Requests\Admin;

use Hexatex\LaravelCategory\CategoryItem\Requests\Admin\CategoryItemRequest;
use Hexatex\LaravelMetadata\Metadata\Requests\Admin\MetadataRequest;
use Hexatex\LaravelMisc\FormRequest;
use Hexatex\LaravelSlug\Slug\Requests\Admin\SlugRequest;
use Hexatex\LaravelTag\TaggedItem\Requests\Admin\TaggedItemRequest;

class PostRequest extends FormRequest
{
    public function rules()
    {
        $rules = [
            'published' => ['required', 'bool'], // Todo need a CanPublish rule that checks permissions. Or maybe handle that somewhere else idk
            'title' => ['required', 'string', 'max:191'],
            'body' => ['required', 'string', 'max:4000'],
            'mainImage.id' => ['nullable', 'exists:images,id'],
        ];

        foreach ((new CategoryItemRequest)->rules() as $key => $rule) {
            $rules['categoryItems.*.' . $key] = $rule;
        }

        foreach ((new TaggedItemRequest)->rules() as $key => $rule) {
            $rules['taggedItems.*.' . $key] = $rule;
        }

        foreach ((new SlugRequest)->rules() as $key => $rule) {
            $rules['slug.' . $key] = $rule;
        }

        foreach ((new MetadataRequest)->rules() as $key => $rule) {
            $rules['metadata.' . $key] = $rule;
        }

        return $rules;
    }

    public function attributes(): array
    {
        $attributes = [
            'mainImage.id' => 'image',
            'categoryItems.*.category.id' => 'category',
        ];

        foreach ((new CategoryItemRequest)->attributes() as $key => $attribute) {
            $attributes['categoryItems.*.' . $key] = $attribute;
        }

        foreach ((new TaggedItemRequest)->attributes() as $key => $attribute) {
            $attributes['taggedItems.*.' . $key] = $attribute;
        }

        return $attributes;
    }
}
