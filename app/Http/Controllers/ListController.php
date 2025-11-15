<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pemesanan;

class ListController extends Controller
{
    public function index(Request $request)
    {
        $no_hp = $request->query('no_hp');
        $search = $request->query('search');
        $status = $request->query('status');
        $sort = $request->query('sort', 'newest');

        // Validate status input
        $validStatuses = ['menunggu', 'terima', 'tolak', null];
        if (!in_array($status, $validStatuses)) {
            $status = null;
        }

        $query = Pemesanan::with('details.menu')
            ->when($no_hp, function ($query) use ($no_hp) {
                $query->where('no_hp', $no_hp);
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_pemesan', 'like', "%{$search}%")
                        ->orWhere('id', 'like', "%{$search}%");
                });
            });

        // Apply sorting
        switch ($sort) {
            case 'oldest':
                $query->oldest();
                break;
            case 'newest':
            default:
                $query->latest();
                break;
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('order.list', compact('orders', 'no_hp', 'status', 'search', 'sort'));
    }
}