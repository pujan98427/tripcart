<?php

namespace App\Enums;

enum PaymentGatewayType: string
{
    case PAYPAL = 'paypal';
    case STRIPE = 'stripe';
    case BOOK_NOW_AND_PAY_LATER = 'book_now_and_pay_later';
    case BANK_TRANSFER = 'bank_transfer';
    case CYBERSOURCE = 'cybersource';
    case NABIL_BANK = 'nabil_bank';
    case AUTHORIZE_NET = 'authorize_net';
    case XENDIT = 'xendit';
    case HIMALAYAN_BANK = 'himalayan_bank';
    case CUSTOM_BOOKING_LINK = 'custom_booking_link';
    case GLOBAL_IME = 'global_ime';
    case RAZOR_PAY = 'razor_pay';
    case REVOLUT = 'revolut';
    case MIDTRANS = 'midtrans';
    case GETNET = 'getnet';
}
