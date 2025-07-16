<?php

namespace App\Http\Filter;

class TicketCategoryFilter extends QueryFilter
{
    protected $sortable = [
        'createdAt' => 'created_at',
    ];
    
    public function name($value)
    {
        $this->builder->where('name', 'like', '%' . $value . '%');
    }
    
    public function created_by($value)
    {
        $this->builder->where('created_by', $value);
    }
}