<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Trait\ApiResponse;

class PaymentController extends Controller
{
    use ApiResponse;

    /**
     * Mock payment for booking
     * POST /api/v1/bookings/{booking}/payment
     */
    public function store(Booking $booking)
    {
        // Ensure customer owns booking
        if ($booking->user_id !== auth()->id()) {
            return $this->error('Unauthorized action', 403);
        }

        // Prevent duplicate payments
        if ($booking->payment) {
            return $this->error('Payment already completed', 400);
        }

        $amount = $booking->ticket->price;

        $payment = Payment::create([
            'booking_id'     => $booking->id,
            'amount'         => $amount,
            'status'         => 'success',
            'payment_method' => 'mock_gateway',
        ]);

        return $this->success($payment, 'Payment successful', 201);
    }

    /**
     * Get payment details
     * GET /api/v1/payments/{payment}
     */
    public function show(Payment $payment)
    {
        return $this->success(
            $payment->load('booking.ticket.event'),
            'Payment details fetched'
        );
    }
}
