<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller; 
use App\Models\NewsLetter;
class LinksController extends Controller
{
    public function index()
    {
         return view('dashboards.admin.index');
    }
    public function show_add_product_screen()
    {
        return view('dashboards.admin.Products.add');

    }
    public function     showorders()
    {
        return view('dashboards.admin.orders');
    }
    public function     showTransactions()
    {
        return view('dashboards.admin.Transactions');
    }
     public function     showNewsLetter()
    {
        $NewsLetter=NewsLetter::select('email','name')->distinct('name')->paginate(10);
        return view('dashboards.admin.NewsLetter')->with('NewsLetter', $NewsLetter);
    }
    
    
    
    
}
