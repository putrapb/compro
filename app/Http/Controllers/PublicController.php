<?php

namespace App\Http\Controllers;

use App\Models\MasterHead;
use App\Models\Service;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function index()
    {
        return view('pages.fe.index');
    }

    public function getData(Request $request)
    {
        $masterHead = MasterHead::select('title','subtitle','image')->latest()->first();
        $data = [
            'masterHead' => $masterHead,
        ];
        return response()->json($data);
    }
}
