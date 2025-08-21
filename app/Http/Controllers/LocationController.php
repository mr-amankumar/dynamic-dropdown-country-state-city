<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\models\Country;
use App\models\State;
use App\models\City;

class LocationController extends Controller
{
    public function index(){
        $countries = Country::get();
        return view('location',compact('countries'));
    }
   
   public function getState($country_id)
    {
        $states = State::where('country_id',$country_id)->get();
        return response()->json($states);

    }

    public function getCity($state_id){
           $city = City::where('state_id',$state_id)->get();
           return response()->json($city);
    }
    
}
