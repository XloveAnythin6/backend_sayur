<?php

namespace App\Http\Controllers;

use App\Traits\ApiResponse;
use Illuminate\Routing\Controller as BaseController; // Standard Laravel Controller
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;

abstract class Controller extends BaseController // Extend BaseController directly or standard layout
{
    use AuthorizesRequests, ValidatesRequests, ApiResponse;
}
