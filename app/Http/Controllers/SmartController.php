<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SmartController extends Controller
{
    public function dashboard() { return view('dashboard'); }
    public function products(Request $request) { return view('products.index'); }
    public function stock() { return view('stock.index'); }
    public function sales() { return view('sales.index'); }
    public function customers() { return view('customers.index'); }
    public function expenses(Request $request) { return view('expenses.index'); }
    public function settings() { return view('settings.index'); }
    public function reports(Request $request) { return view('reports.index'); }
}
