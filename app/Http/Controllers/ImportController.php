<?php

namespace App\Http\Controllers;

use App\Imports\ZipCodeImport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ImportController extends Controller 
{
    public function uploadZipCodes(Request $request) 
    {
        // dd($request);

        Excel::import(new ZipCodeImport, request()->file('zipCodeUpload'));
        
        dd('Ok done');

        // return redirect('/')->with('success', 'All good!');
    }
}