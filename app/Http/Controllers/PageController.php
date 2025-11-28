<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Mahasiswa;
use App\Models\Product;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    // public function index()
    // {
    //     return view('dashboard.index');
    // }

    public function index() 
    { 
        $totalCustomers = Customer::count(); 
        $totalMahasiswa = Mahasiswa::count(); 
        $totalProducts = Product::count(); 
         
 
        return view('dashboard.index', compact( 
            'totalCustomers',
            'totalMahasiswa',
            'totalProducts' 
        )); 
    }
}
