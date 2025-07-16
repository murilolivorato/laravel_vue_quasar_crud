<?php

namespace App\Http\Filter;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class QueryFilter
{

    protected $builder;
    protected $request;

   public function __construct(Request $request)
    {
        $this->request = $request;
    }

    protected function filter($arr) {
        foreach($arr as $key => $value) {
            if (method_exists($this, $key)) {
                $this->$key($value);
            }
        }

        return $this->builder;
    }
    
    // NOW ARE APPLING THE POSSIBILITY TO SEARCH AND BRING THE INCLUDE THAT WE WANT  
    public function include($value) {
        // WE WILL MAKE THE REQUEST WITH THE INCLUDE SEPARATED BY COMA
        $sortAttributes = explode(',', $value);
        $list = collect([]);
        foreach($sortAttributes as $sortAttribute) {
            // IF DOES HAVE THE RELATION 
            if (in_array($sortAttribute, $this->includeOption['relations'])) {
                // ADD THE INCLUDE 
                $list->push($sortAttribute);
            }
        }
        $this->builder->with($list->all());
    }

    public function apply(Builder $builder) {
        $this->builder = $builder;

        foreach($this->request->all() as $key => $value) {
            if (method_exists($this, $key)) {
                $this->$key($value);
            }
        }
        $this->builder->orderBy('created_at', 'desc');

        return $builder;
    }
}