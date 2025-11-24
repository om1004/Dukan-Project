<?php

namespace App\Helper;

use Illuminate\Database\RecordNotFoundException;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\RecordsNotFoundException;

class Data
{
    protected $dbIns;
    protected $dbInsBill;
    public function __construct(){
        $this->dbIns = DB::table('supplier');
        $this->dbInsBill = DB::table('bill');
    }

        public function checkSupplier(string $sname, string $sgstin){
            try{
                $supplier = $this->dbIns->where('gstin', '=', $sgstin)->first();
                if($supplier){
                    return [
                        'status_flag' => 2,
                        'presence' => 'already exist',
                        'suppliername' => $supplier->name
                    ] ;
                }
                else{
                    $id = $this->dbIns->insertGetId(
                        [
                            'name'  => $sname,
                            'gstin' => $sgstin,
                            'created_at' => date("Y-m-d H:i:s"),
                            'updated_at' => date("Y-m-d H:i:s")   
                        ]
                        );
                    if($id){
                        return [
                            'status_flag' => 1,
                            'presence' => 'newly added',
                            'suppliername' => $sname
                        ];
                    }
                    else{
                        return [
                            'status_flag' => 0,
                            'presence' => 'something went wrong',
                            'suppliername'  => null
                        ];
                    }
                }
            }catch(RecordNotFoundException $e){
                return [
                    'error' => 'from database'
                ];
            }

        }

        public function getSuppliers(){
            $data = $this->dbIns->get();
            if($data){
                return [
                    'status' => 'success',
                    'suppliers'  => $data
                ];
            }
            else{
                return [
                    'status' => 'failed'
                ];
            }
        }

        public function saveBill(string $gstin,string $billno,string $date,
        string $item,float $amt5,float $amt12,float $amt18,float $amt28){
            $supplier = $this->dbIns->where('gstin', '=', $gstin)->first();
            $suppId =  $supplier->id;
            $bill = $this->dbInsBill->where('billno', '=', $billno)->first();
            if(!$bill){
                $gst5 = ($amt5*0.025);
                $gst12 = ($amt12*0.06);
                $gst18 = ($amt18*0.09);
                $gst28 = ($amt28*0.14);
                
                $id = $this->dbInsBill->insertGetId(
                    [

                        'supplier_id' => $suppId,
                        'date'  =>  $date,
                        'billno'    =>  strtoupper($billno),
                        'items' =>  $item,
                        'amt5'  =>  $amt5,
                        'cgst5' =>  $gst5,
                        'sgst5' =>  $gst5,
                        'amt12'  =>  $amt12,
                        'cgst12' =>  $gst12,
                        'sgst12' =>  $gst12,
                        'amt18'  =>  $amt18,
                        'cgst18' =>  $gst18,
                        'sgst18' =>  $gst18,
                        'amt28'  =>  $amt28,
                        'cgst28' =>  $gst28,
                        'sgst28' =>  $gst28,
                        'total' =>  ($amt5+ $gst5+ $gst5+ $amt12+ $gst12+ $gst12+ $amt18+ $gst18+ $gst18+ $amt28+ $gst28+ $gst28),
                        'created_at' => date("Y-m-d H:i:s"),
                        'updated_at' => date("Y-m-d H:i:s")
                        ]
                    );
                    if($id){
                        return [
                            'status' => "success",
                            'message' => "New Bill added"
                        ];
                    }
                    else{
                        return [
                            'status' => "fail",
                            'message' => "Something went wrong"
                        ];
                    }
            }
            else{
                return [
                            'status' => "fail",
                            'message' => "Already Exist Bill"
                        ];
            } 
        }
}