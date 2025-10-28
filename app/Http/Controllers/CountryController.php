<?php

namespace App\Http\Controllers;

use App\Models\country;
use Http;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CountryController extends Controller
{
   public function index(Request $request){

    $countries = Http::get("https://restcountries.com/v2/all?fields=name,capital,region,population,flag,currencies")->json();
    $rate = Http::get("https://open.er-api.com/v6/latest/USD")->json();
    country::truncate();
    foreach ($countries as $country) {   
        if(isset($country['currencies'][0]['code'])){
           $currency = $country['currencies'][0]['code'];
        }
        else{
            $currency = 0;
        }
        $exchange_rate = $rate['rates'][$currency] ?? 1;
        $data = new country();
        $data->name = $country['name'];
        $data->capital = $country['capital'] ?? null;
        $data->region = $country['region'] ?? null;
        $data->population = $country['population'];
        $data->currency_code = $currency;
        $data->exchange_rate = $exchange_rate;
        $data->estimated_gdp = $country['population'] * random_int(1000, 2000) / $exchange_rate;
        $data->flag_url = $country['flag'];
        $data->save();

    }
    return "Done";
}
    public function show(Request $request){
        $query = country::query();

        if($request->has("region")){
            $query->where("region", $request->region);
        }
        if($request->has("currency")){
            $query->where("currency_code", $request->currency);
        }
        $sort = $request->query("sort");
        if($sort === 'desc'){
            $query->orderBy('estimated_gdp','desc');
        }
        else{
            $query->orderBy('estimated_gdp','asc');
        }

       $country = $query->get();

        dd($country);
   
}

public function showone($name){
    // dd($name);
    $country = country::where('name', $name)->first();

    dd($country);
}

public function status(){
    $country = country::count();
    dd($country);
}
}