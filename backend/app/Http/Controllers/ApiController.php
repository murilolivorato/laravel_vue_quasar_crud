<?php

namespace App\Http\Controllers;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
class ApiController extends Controller
{
    use ApiResponse;
    protected $pagination = 10;
    public function __construct(Request $request)
    {
    }
}