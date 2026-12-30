<?php

namespace App\Support;

/**
 * Payments are on as soon as both Stripe keys are in .env.
 * Without the keys nobody can pay, so nobody is asked to.
 */
class Payments
{
    /**
     * Ways to pay that are not offered: the money takes days to arrive, so the team would stay unpaid meanwhile.
     */
    const SLOW = ['bacs_debit'];

    public static function areOn()
    {
        return filled(config('services.stripe.key')) && filled(config('services.stripe.secret'));
    }

    public static function areTest()
    {
        return strpos((string) config('services.stripe.key'), 'pk_test_') === 0;
    }

    /**
     * Stripe counts in pence.
     */
    public static function pence($pounds)
    {
        return (int) round((float) $pounds * config('fantasy.currency.default.denomination'));
    }

    public static function currency()
    {
        return strtolower(config('fantasy.currency.default.format'));
    }
}
