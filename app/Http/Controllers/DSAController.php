<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\DSA\Pattern\TrianglePattern;

class DSAController extends Controller
{
    public function trianglePattern($n)
    {
        $triangle = new TrianglePattern();
        $result = $triangle->generate($n);

        return response()->json([
            'pattern' => $result
        ]);
    }
}
