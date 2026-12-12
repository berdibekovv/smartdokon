<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
class SmartController extends Controller {
 public function dashboard(){return view('dashboard',['cards'=>[['Bugungi savdo','0 so‘m','fa-sack-dollar'],['Bugungi sof foyda','0 so‘m','fa-arrow-trend-up'],['Xarajatlar','0 so‘m','fa-wallet'],['Mahsulotlar','0 tur','fa-boxes-stacked']], 'daily'=>[], 'monthly'=>[], 'low'=>collect()]);}
 public function products(Request $request){return view('products.index');}
 public function productStore(Request $request){return back()->with('ok','Mahsulot saqlandi');}
 public function productDelete(int $id){return back()->with('ok','Mahsulot o‘chirildi');}
 public function stock(){return view('stock.index');}
 public function stockMove(Request $request){return back()->with('ok','Ombor saqlandi');}
 public function sales(){return view('sales.index');}
 public function saleStore(Request $request){return back()->with('ok','Savdo saqlandi');}
 public function customers(){return view('customers.index');}
 public function customerStore(Request $request){return back()->with('ok','Mijoz saqlandi');}
 public function customerPay(Request $request,int $id){return back()->with('ok','Qarz to‘lovi saqlandi');}
 public function expenses(Request $request){return view('expenses.index');}
 public function expenseStore(Request $request){return back()->with('ok','Xarajat saqlandi');}
 public function settings(){return view('settings.index');}
 public function settingsStore(Request $request){return back()->with('ok','Sozlamalar saqlandi');}
 public function reports(Request $request){return view('reports.index');}
}
