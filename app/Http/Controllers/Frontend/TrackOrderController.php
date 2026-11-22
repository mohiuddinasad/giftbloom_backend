<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Backend\Order\Order;
use Illuminate\Http\Request;

class TrackOrderController extends Controller
{
    public function index(Request $request)
    {
        return view('frontend.orderTrack', [
            'order_code' => $request->query('order_code'),
        ]);
    }

    public function track(Request $request)
    {
        $data = $request->validate([
            'order_code' => 'required|string|max:50',
            'phone' => 'required|string|max:20',
        ]);

        $order = Order::with('items')
            ->where('order_code', trim($data['order_code']))
            ->first();

        if (! $order || $this->normalize($order->phone) !== $this->normalize($data['phone'])) {
            return back()->withInput()->withErrors([
                'order_code' => 'No order found with these details. Please check your order code and phone number.',
            ]);
        }

        return view('frontend.orderTrack', [
            'order' => $order,
            'steps' => $this->buildSteps($order),
            'order_code' => $order->order_code,
        ]);
    }

    /** 8801712345678, +8801712345678 ar 01712345678 shob 01712345678 hobe */
    protected function normalize(string $phone): string
    {
        return substr(preg_replace('/\D+/', '', $phone), -11);
    }

    protected function buildSteps(Order $order): array
    {
        $flow = [
            'pending' => ['Order Placed', 'We have received your order.'],
            'processing' => ['Processing', 'Your gift is being prepared.'],
            'shipped' => ['Shipped', 'Your order is on its way.'],
            'delivered' => ['Delivered', 'Your order has been delivered.'],
        ];

        $cancelled = $order->status === 'cancelled';
        $current = array_search($order->status, array_keys($flow));
        $steps = [];
        $i = 0;

        foreach ($flow as $key => [$title, $desc]) {
            if ($cancelled) {
                $state = $i === 0 ? 'done' : 'pending';
            } elseif ($current !== false && $i < $current) {
                $state = 'done';
            } elseif ($i === $current) {
                $state = $order->status === 'delivered' ? 'done' : 'current';
            } else {
                $state = 'pending';
            }

            // Separate history table nai, tai shudhu placed time (created_at)
            // ar current step-er time (updated_at) dekhano jay.
            $time = null;
            if ($i === 0) {
                $time = $order->created_at;
            } elseif (! $cancelled && $i === $current) {
                $time = $order->updated_at;
            }

            $steps[] = [
                'key' => $key,
                'title' => $title,
                'desc' => $desc,
                'time' => $time,
                'state' => $state,
            ];
            $i++;
        }

        return $steps;
    }
}
