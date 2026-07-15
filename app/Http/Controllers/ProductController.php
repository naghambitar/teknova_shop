<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view("", compact("products"));

        }

        public function create()
        {
            return view("create");
        }


public function store(Request $request){
    product::create(['name' => $request->input('name'),
    'description' => $request->input('description'),
    'price'=> $request->input('price'),
    'quantity' => $request->input('quantity'),

    ]);
    return redirect()->back();
}
public function edit($id){
    $proudect = product::findOrFail($id);
    return  view('edit',['proudect'=> $proudect]);
}

public function update(Request $request, $id){
    product::findOrFail($id)->update(['name'=> $request->input('name'),
    'description'=> $request->input('description'),
    'price'=> $request->input('price'),
    'quantity'=> $request->input('quantity')]);
return redirect()->route('proudects.index');
}

}


