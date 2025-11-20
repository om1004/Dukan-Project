<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helper\Data;
class SupplierController extends Controller
{
    protected $dataHelper;
    public function __construct(Data $helperData)
    {
        $this->dataHelper = $helperData;
    }

    public function index(){
        return view('supplier');
    }

    public function saveSupplier(Request $req){
        $returnData = $this->dataHelper->checkSupplier($req->input('firstName'), $req->input('lastName'));
        if(array_key_exists('error',$returnData)){
        return [
            'status' => 'error',
            ];
        }
        else{

            return [
                'status' => 'success',
                'data'  => $returnData
            ];
        }
    }

    public function getSuppliers(Request $req){
        $returnData = $this->dataHelper->getSuppliers();
        return $returnData;
    }
}
