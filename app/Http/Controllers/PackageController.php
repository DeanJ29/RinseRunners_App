<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function show(Vehicle $vehicle)
    {
        $packages = Package::all();
        return view('packages.show', compact('packages', 'vehicle'));
    }
}
