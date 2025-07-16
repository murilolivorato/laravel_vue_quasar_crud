<?php

namespace App\Http\Filter;

class TicketFilter extends QueryFilter
{
    public function title($value)
    {
        $this->builder->where('title', 'like', '%' . strtolower($value) . '%');
    }

    public function status($value)
    {
        $this->builder->where('status', $value);
    }

    public function category_id($value)
    {
        $this->builder->where('category_id', $value);
    }

    public function created_by($value)
    {
        $this->builder->where('created_by', $value);
    }
}
