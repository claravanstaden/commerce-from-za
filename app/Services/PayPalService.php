<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PayPalService
{
    private function getConfig(): array
    {
        $mode = config('paypal.mode');
        return config("paypal.{$mode}");
    }

    public function getAccessToken(): string
    {
        return Cache::remember('paypal_access_token', 28800, function () {
            $config = $this->getConfig();

            $response = Http::withBasicAuth($config['client_id'], $config['client_secret'])
                ->asForm()
                ->post("{$config['api_url']}/v1/oauth2/token", [
                    'grant_type' => 'client_credentials',
                ]);

            if (!$response->successful()) {
                Log::error('PayPal token request failed', ['response' => $response->body()]);
                throw new \Exception('Failed to obtain PayPal access token');
            }

            return $response->json('access_token');
        });
    }

    public function createOrder(Order $order): string
    {
        $config = $this->getConfig();
        $token = $this->getAccessToken();

        $items = $order->items->map(function ($item) {
            return [
                'name' => $item->product->name,
                'quantity' => (string) $item->quantity,
                'unit_amount' => [
                    'currency_code' => config('paypal.currency'),
                    'value' => number_format($item->price, 2, '.', ''),
                ],
            ];
        })->toArray();

        $payload = [
            'intent' => 'CAPTURE',
            'purchase_units' => [
                [
                    'reference_id' => (string) $order->id,
                    'amount' => [
                        'currency_code' => config('paypal.currency'),
                        'value' => number_format($order->total, 2, '.', ''),
                        'breakdown' => [
                            'item_total' => [
                                'currency_code' => config('paypal.currency'),
                                'value' => number_format($order->total, 2, '.', ''),
                            ],
                        ],
                    ],
                    'items' => $items,
                ],
            ],
        ];

        $response = Http::withToken($token)
            ->post("{$config['api_url']}/v2/checkout/orders", $payload);

        if (!$response->successful()) {
            Log::error('PayPal create order failed', [
                'order_id' => $order->id,
                'response' => $response->body(),
            ]);
            throw new \Exception('Failed to create PayPal order');
        }

        $paypalOrderId = $response->json('id');

        $order->update(['paypal_order_id' => $paypalOrderId]);

        return $paypalOrderId;
    }

    public function captureOrder(string $paypalOrderId): array
    {
        $config = $this->getConfig();
        $token = $this->getAccessToken();

        $response = Http::withToken($token)
            ->withBody('', 'application/json')
            ->post("{$config['api_url']}/v2/checkout/orders/{$paypalOrderId}/capture");

        if (!$response->successful()) {
            Log::error('PayPal capture order failed', [
                'paypal_order_id' => $paypalOrderId,
                'response' => $response->body(),
            ]);
            throw new \Exception('Failed to capture PayPal payment');
        }

        return $response->json();
    }
}
