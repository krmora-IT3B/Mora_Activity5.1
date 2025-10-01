<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function productlist(){
        return view ('product');
    }
    
     public function productinfo(){
        return view('product', [
            'productid'=>'001', 
            'productname'=>'Perfume', 
            'productcategory'=>'Category A',
            'productquantity' => '1',
            'productprice' => '250.00']);
    }

     public function productarray(){
        $data = ['productlist' => [
            ['productid'=>'001', 'productname'=>'Perfume', 'productcategory'=>'Category A', 'productquantity' => '5', 'productprice' => '250.00'],
            ['productid'=>'002', 'productname'=>'Lipstick', 'productcategory'=>'Category B', 'productquantity' => '3', 'productprice' => '150.00'],
            ['productid'=>'003', 'productname'=>'Blush On', 'productcategory'=>'Category C', 'productquantity' => '4', 'productprice' => '200.00'], 
            ['productid'=>'004', 'productname'=>'Bag', 'productcategory'=>'Category D', 'productquantity' => '1', 'productprice' => '100.00'],
            ['productid'=>'005', 'productname'=>'Tumbler', 'productcategory'=>'Category E', 'productquantity' => '6', 'productprice' => '300.00']
        ]];
  
        return view('product', $data);
    }

     public function productWith(){
        $product = [
            ['productid'=>'001', 'productname'=>'Perfume', 'productcategory'=>'Category A', 'productquantity' => '5', 'productprice' => '250.00'],
            ['productid'=>'002', 'productname'=>'Lipstick', 'productcategory'=>'Category B', 'productquantity' => '3', 'productprice' => '150.00'],
            ['productid'=>'003', 'productname'=>'Blush On', 'productcategory'=>'Category C', 'productquantity' => '4', 'productprice' => '200.00'], 
            ['productid'=>'004', 'productname'=>'Bag', 'productcategory'=>'Category D', 'productquantity' => '1', 'productprice' => '100.00'],
            ['productid'=>'005', 'productname'=>'Tumbler', 'productcategory'=>'Category E', 'productquantity' => '6', 'productprice' => '300.00']
        ];
    
        return view ('product')->with('productlist', $product);
    }

    public function productcompact(){
         $productlist = [
            ['productid'=>'001', 'productname'=>'Perfume', 'productcategory'=>'Category A', 'productquantity' => '5', 'productprice' => '250.00'],
            ['productid'=>'002', 'productname'=>'Lipstick', 'productcategory'=>'Category B', 'productquantity' => '3', 'productprice' => '150.00'],
            ['productid'=>'003', 'productname'=>'Blush On', 'productcategory'=>'Category C', 'productquantity' => '4', 'productprice' => '200.00'], 
            ['productid'=>'004', 'productname'=>'Bag', 'productcategory'=>'Category D', 'productquantity' => '1', 'productprice' => '100.00'],
            ['productid'=>'005', 'productname'=>'Tumbler', 'productcategory'=>'Category E', 'productquantity' => '6', 'productprice' => '300.00']
        ];
        return view ('product', compact('productlist'));
    }

    public function productmasterlist(Request $request){
        $productlist = $request->session()->get('products',[]);

        $search = $request->input('search'); 
        
        if (!empty($search)) {
            $filtered = [];

        foreach ($productlist as $product) {
            if (strpos(strtolower($product['name']), strtolower($search)) !== false) {
                $filtered[] = $product;
            }
        }

        $productlist = $filtered;
    }
        return view('product', compact('productlist'));
    }

     public function addproduct(Request $request){
        $request->validate([
            'productid'=>'required',
            'productname' =>'required',
            'productcategory' =>'required',
            'productquantity' =>'required',
            'productprice' =>'required'
        ]);

        $productlist = $request->session()->get('products',[]);

        $productlist[]= [
            'productid' => $request ->productid,
            'productname' =>$request ->productname,
            'productcategory' => $request->productcategory,
            'productquantity' => $request->productquantity,
            'productprice' => $request->productprice
        ];
        $request->session()->put('products', $productlist);

        return redirect()->route('product.list');
    }

    public function editproduct(Request $request, $index) {
        $productlist = $request->session()->get('products', []);

        if (!isset($productlist[$index])) {
            return redirect()->route('product.list')->with('error', 'Product not found.');
        }

        $product = $productlist[$index];
        return view('product_edit', compact('product', 'index'));
    }

    public function updateproduct(Request $request, $index) {
        $request->validate([ 
            'productid'=>'required',
            'productname' =>'required',
            'productcategory' =>'required',
            'productquantity' =>'required',
            'productprice' =>'required'
        ]);
        
        $productlist = $request->session()->get('products', []); 
        
        if (isset($productlist[$index])) {
            $productlist[$index] = [
                'productid' => $request ->productid,
                'productname' =>$request ->productname,
                'productcategory' => $request->productcategory,
                'productquantity' => $request->productquantity,
                'productprice' => $request->productprice
            ];
            $request->session()->put('products', $productlist);
        }

        return redirect()->route('product.list')->with('success', 'Product updated successfully.');
    }
    
     public function deleteproduct(Request $request, $index) {
        $productlist = $request->session()->get('products', []);

        if (isset($productlist[$index])) { 
            unset($productlist[$index]);
            $request->session()->put('products', array_values($productlist)); // reindex array
        }

        return redirect()->route('product.list')->with('success', 'roduct deleted successfully.');
    }
}