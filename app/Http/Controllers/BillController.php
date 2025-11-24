<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helper\Data;
use App\Models\Supplier;

class BillController extends Controller
{
    protected $helperData;
    public function __construct(Data $helperData){
        $this->helperData = $helperData;
    }

    public function index(){
        return view('bill');
    }
    public function saveBill(Request $req){
        $supplier = $req->input('supplier');
        $supp = explode(' ',$supplier);
        $gstin = $supp[count($supp)-1];
        $billno = $req->input('billno');
        $date = $req->input('date');
        $item = $req->input('item');
        $amt5 = $req->input('amt5');
        $amt12 = $req->input('amt12');
        $amt18 = $req->input('amt18');
        $amt28 = $req->input('amt28');
        $returnData = $this->helperData->saveBill($gstin,$billno,$date,$item,$amt5,$amt12,$amt18,$amt28);
        
        return $returnData;
    }
}