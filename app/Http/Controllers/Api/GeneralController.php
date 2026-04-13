<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;
use App\http\Resources\UserResource;
use App\http\Resources\ProductResource;
use App\http\Resources\LicenceResource;

class GeneralController extends Controller
{
    public function users(){
        return UserResource::collection(user::all());

    }
    public function products(){
        return ProductResource::collection(Product::all());

    }
      public function userLicenses(User $user){
        return LicenceResource::collection($user->licenses);
      }
    }

