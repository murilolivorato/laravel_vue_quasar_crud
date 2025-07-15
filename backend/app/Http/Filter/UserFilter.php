<?php

namespace App\Http\Filter;

class UserFilter extends QueryFilter
{
    public function name($value)
    {
        $this->builder->where('name', 'like', '%' . $value . '%');
    }
}