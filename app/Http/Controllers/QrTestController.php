<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrTestController extends Controller
{
    public function show(string $text)
    {
        $png = QrCode::format('png')->size(800)->margin(1)->generate($text);
        return response($png)->header('Content-Type', 'image/png');
    }
}
