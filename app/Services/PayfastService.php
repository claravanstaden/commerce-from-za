<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Log;

class PayfastService
{
    protected array $config;

    public function __construct()
    {
        $mode = config('payfast.mode', 'sandbox');
        $this->config = config("payfast.{$mode}");
    }

    /**
     * Generate the payment form data for Payfast.
     */
    public function generatePaymentData(Order $order, string $returnUrl, string $cancelUrl, string $notifyUrl): array
    {
        $data = [
            // Merchant details
            'merchant_id' => $this->config['merchant_id'],
            'merchant_key' => $this->config['merchant_key'],
            'return_url' => $returnUrl,
            'cancel_url' => $cancelUrl,
            'notify_url' => $notifyUrl,

            // Customer details
            'name_first' => $this->getFirstName($order->shipping_name),
            'name_last' => $this->getLastName($order->shipping_name),
            'email_address' => $order->shipping_email,

            // Transaction details
            'm_payment_id' => $order->id,
            'amount' => number_format($order->total, 2, '.', ''),
            'item_name' => 'Order #' . $order->id,
            'item_description' => $this->getItemDescription($order),
        ];

        // Generate signature
        $data['signature'] = $this->generateSignature($data);

        return $data;
    }

    /**
     * Get the Payfast URL to redirect to.
     */
    public function getPayfastUrl(): string
    {
        return $this->config['url'];
    }

    /**
     * Generate MD5 signature for the payment data.
     */
    public function generateSignature(array $data, ?string $passphrase = null): string
    {
        // Create parameter string
        $pfOutput = '';
        foreach ($data as $key => $val) {
            if ($val !== '') {
                $pfOutput .= $key . '=' . urlencode(trim($val)) . '&';
            }
        }

        // Remove last ampersand
        $getString = substr($pfOutput, 0, -1);

        // Add passphrase if set
        $passphrase = $passphrase ?? $this->config['passphrase'];
        if (!empty($passphrase)) {
            $getString .= '&passphrase=' . urlencode(trim($passphrase));
        }

        return md5($getString);
    }

    /**
     * Validate ITN (Instant Transaction Notification) from Payfast.
     */
    public function validateItn(array $data, string $host = ''): bool
    {
        // Strip signature from data
        $pfData = $data;
        $pfParamString = '';
        unset($pfData['signature']);

        foreach ($pfData as $key => $val) {
            if ($key !== 'signature') {
                $pfParamString .= $key . '=' . urlencode($val) . '&';
            }
        }
        $pfParamString = substr($pfParamString, 0, -1);

        // Verify signature
        $passphrase = $this->config['passphrase'];
        if (!empty($passphrase)) {
            $pfParamString .= '&passphrase=' . urlencode(trim($passphrase));
        }

        $signature = md5($pfParamString);

        if ($signature !== $data['signature']) {
            Log::warning('Payfast ITN: Invalid signature', [
                'expected' => $signature,
                'received' => $data['signature'],
            ]);
            return false;
        }

        // Verify source IP (Payfast server IPs)
        $validHosts = [
            'www.payfast.co.za',
            'sandbox.payfast.co.za',
            'w1w.payfast.co.za',
            'w2w.payfast.co.za',
        ];

        $validIps = [];
        foreach ($validHosts as $pfHostname) {
            $ips = gethostbynamel($pfHostname);
            if ($ips !== false) {
                $validIps = array_merge($validIps, $ips);
            }
        }
        $validIps = array_unique($validIps);

        $referrerIp = $host ?: ($_SERVER['REMOTE_ADDR'] ?? '');

        if (!empty($referrerIp) && !in_array($referrerIp, $validIps)) {
            // In sandbox mode, be more lenient
            if (config('payfast.mode') !== 'sandbox') {
                Log::warning('Payfast ITN: Invalid source IP', ['ip' => $referrerIp]);
                return false;
            }
        }

        // Verify payment status
        if (!isset($data['payment_status']) || $data['payment_status'] !== 'COMPLETE') {
            Log::info('Payfast ITN: Payment not complete', ['status' => $data['payment_status'] ?? 'unknown']);
            return false;
        }

        return true;
    }

    /**
     * Get item description from order.
     */
    protected function getItemDescription(Order $order): string
    {
        $items = $order->items->map(function ($item) {
            return $item->product ? $item->product->name : 'Product';
        })->take(3)->implode(', ');

        if ($order->items->count() > 3) {
            $items .= ' and more...';
        }

        return substr($items, 0, 255);
    }

    /**
     * Extract first name from full name.
     */
    protected function getFirstName(?string $fullName): string
    {
        if (empty($fullName)) {
            return 'Customer';
        }

        $parts = explode(' ', trim($fullName));
        return $parts[0];
    }

    /**
     * Extract last name from full name.
     */
    protected function getLastName(?string $fullName): string
    {
        if (empty($fullName)) {
            return '';
        }

        $parts = explode(' ', trim($fullName));
        array_shift($parts);
        return implode(' ', $parts);
    }
}
