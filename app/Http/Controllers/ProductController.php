<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

/**
 * Product Controller
 * 
 * Beheert alle productgerelateerde acties in de applicatie.
 * 
 * @package App\Http\Controllers  
 * @author Arend van Hattem
 * @date 05-01-2026
 */
class ProductController extends Controller
{
    /**
     * Toon een overzicht van alle producten.
     * Dit implementeert de "1 tabel uitlezen" functionaliteit.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Haal alle producten op uit de database
        $products = Product::all();
        
        // Toon de producten in de view
        return view('products.index', compact('products'));
    }

    /**
     * Toon details van een specifiek product.
     *
     * @param  int  $id  Het ID van het product
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        // Zoek product of geef 404 error als niet gevonden
        $product = Product::findOrFail($id);
        
        return view('products.show', compact('product'));
    }
}