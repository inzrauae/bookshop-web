<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\OrderStatusUpdated;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Throwable;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $term = trim((string) $request->query('q', ''));
        $orders = Order::withCount('items')
            ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s))
            ->when($term !== '', fn ($q) => $q->where(function ($w) use ($term) {
                $like = '%' . $term . '%';
                $w->where('order_number', 'like', $like)
                    ->orWhere('customer_name', 'like', $like)
                    ->orWhere('phone', 'like', $like)
                    ->orWhere('email', 'like', $like);
            }))
            ->latest()->paginate(25)->withQueryString();

        $counts = Order::selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status');

        return view('admin.orders.index', compact('orders', 'counts'));
    }

    public function show(Order $order)
    {
        return view('admin.orders.show', ['order' => $order->load('items.book', 'user')]);
    }

    public function invoice(Order $order)
    {
        return view('admin.orders.invoice', ['order' => $order->load('items')]);
    }

    public function update(Request $request, Order $order, OrderService $service)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
            'payment_status' => ['required', Rule::in(array_keys(Order::PAYMENT_STATUSES))],
            'tracking_number' => ['nullable', 'string', 'max:100'],
            'admin_note' => ['nullable', 'string', 'max:2000'],
            'notify' => ['nullable', 'boolean'],
        ]);

        if ($order->status === 'cancelled' && $data['status'] !== 'cancelled') {
            return back()->with('error', 'A cancelled order cannot be reopened (its stock was already returned). Please create a new order instead.');
        }

        $statusChanged = $order->status !== $data['status'];

        if ($data['status'] === 'cancelled' && $order->status !== 'cancelled') {
            $service->cancel($order);
            $order->refresh();
        }

        $order->update([
            'status' => $data['status'],
            'payment_status' => $data['payment_status'],
            'tracking_number' => $data['tracking_number'] ?? null,
            'admin_note' => $data['admin_note'] ?? null,
        ]);

        if ($statusChanged && $request->boolean('notify')) {
            try {
                Mail::to($order->email)->send(new OrderStatusUpdated($order));
            } catch (Throwable $e) {
                Log::warning('Status mail failed: ' . $e->getMessage());

                return back()->with('success', 'Order updated, but the email to the customer could not be sent.');
            }
        }

        return back()->with('success', 'Order updated.');
    }
}
