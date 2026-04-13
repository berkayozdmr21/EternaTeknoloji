<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\OrderRequest;
use App\Models\License;
USE App\Jobs\SendLicenseEmailJob;
use Illuminate\Support\Facades\DB;
class OrderContoller extends Controller
{
    //sipariş oluşturma
    public function store(OrderRequest $request){
        return DB::transaction(function () use ($request){
            $license = License::where('product_id',$request->product_id)
            ->whereNull('user_id')
            ->lockForUpdate()
            ->first();
    //istenilen ürün stokta yoksa 422 unprocessable entity döndür.
            if(!$license){
                return response()->json([
                    'status'=>'error',
                    'message'=>'Seçilen ürün için stokta lisans bulunamadı.',
                ],422);
            }
            $license->update(['user_id'=> $request->user_id]);
            SendLicenseEmailJob::dispatch($license);
            return response()->json([
                'message' => 'Satın alma işlemi başarı ile tamamlandı ve lisans atandı',
                'license_key'=> $license->key
            ],201);
        });
    }
}
