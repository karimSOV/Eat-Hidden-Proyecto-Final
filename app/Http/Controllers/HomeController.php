<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Restaurant;

class HomeController extends Controller
{
    public function index()
    {
        $restaurants = Restaurant::where('active', true)
            ->withCount('dishes')
            ->take(6)
            ->get();

        $pedidosRecientes = Order::with('client')
            ->latest()
            ->take(5)
            ->get();

        $ingresosDia = Order::whereDate('created_at', today())
            ->where('status', 'delivered')
            ->sum('total');

        $pendientes = Order::whereIn('status', ['pending', 'confirmed'])
            ->count();

        $preparando = Order::where('status', 'preparing')
            ->count();

        $listos = Order::where('status', 'ready')
            ->count();

        return view('home', compact(
            'restaurants',
            'pedidosRecientes',
            'ingresosDia',
            'pendientes',
            'preparando',
            'listos'
        ));
    }

    public function menu()
    {
        $restaurants = Restaurant::where('active', true)
            ->withCount('dishes')
            ->get();

        return view('menu', compact('restaurants'));
    }

    public function about()
    {
        return view('about');
    }
}