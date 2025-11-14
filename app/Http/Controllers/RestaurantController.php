<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class RestaurantController extends Controller
{
    public function index(){
        $response=Http::get('https://qresturant.onrender.com/restaurants');
        if($response->successful()){
            $res=$response->json();
        }
        else{
            $res=[];
        }
        return view('index',compact('res'));
    }
    public function menu($id){
         $response=Http::get("https://qresturant.onrender.com/restaurants/menu?restaurant={$id}");
        if($response->successful()){
            $menu=$response->json();
        }
        else{
            $menu=[];
        }
        return view('menu',compact('menu'));
    }
}
