<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Shipment::query();

        // Search
        $search = $request->query('search', '');

        if ($search) {
            $query->where('tracking_number', 'LIKE', '%' . $search . '%');
        }

        $shipments = $query
            ->orderBy('shipment_date', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('shipments.index', [
            'shipments' => $shipments,
            'search'    => $search,
        ]);
    }


    public function show(Shipment $shipment): View
    {
        // Eager-load
        $shipment->load('statusLogs');

        return view('shipments.show', [
            'shipment' => $shipment,
        ]);
    }
}
