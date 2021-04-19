<?php

namespace App\Filters;

use App\Filters\BaseFilter;

class PostFilter extends BaseFilter
{
    protected $filters = ['title','category_id'];

    public function name($value)
    {
        return $this->builder->where('title', 'LIKE', "%{$value}%");
    }

    public function categoryId($value)
    {
        return $this->builder->where('category_id', $value);
    }
}
