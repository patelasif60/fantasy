<?php

namespace Tests\Unit;

use App\Models\Division;
use App\Models\DivisionPaymentDetail;
use App\Models\DivisionTeam;
use App\Models\Package;
use App\Models\PrizePack;
use App\Services\StripePaymentService;
use App\Support\Payments;
use Stripe\PaymentIntent;
use Tests\TestCase;

/**
 * Who pays what, and when a payment counts. Nothing here uses the database or Stripe.
 */
class PaymentRulesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->keys('pk_test_example', 'sk_test_example');
    }

    protected function keys($key, $secret)
    {
        config(['services.stripe.key' => $key, 'services.stripe.secret' => $secret]);
    }

    protected function league($package, $prize = null)
    {
        $league = new Division;
        $league->setRelation('package', (new Package)->forceFill(['price' => $package]));
        $league->setRelation('prizePack', $prize === null ? null : (new PrizePack)->forceFill(['price' => $prize]));

        return $league;
    }

    protected function place($values = [])
    {
        return (new DivisionTeam)->forceFill($values + ['payment_id' => null, 'is_free' => 0]);
    }

    public function testPaymentsNeedBothKeys()
    {
        $this->assertTrue(Payments::areOn());

        $this->keys('pk_test_example', '');
        $this->assertFalse(Payments::areOn());

        $this->keys(null, 'sk_test_example');
        $this->assertFalse(Payments::areOn());
    }

    public function testATeamPaysThePackageAndThePrizePack()
    {
        $this->assertSame(22.5, $this->league('20.00', '2.50')->amountDue($this->place()));
        $this->assertSame(30.0, $this->league('30.00')->amountDue($this->place()));
        $this->assertSame(0.0, $this->league('0.00')->amountDue($this->place()));
    }

    public function testAFreePlaceOnlyPaysThePrizePack()
    {
        $this->assertSame(2.5, $this->league('20.00', '2.50')->amountDue($this->place(['is_free' => 1])));
        $this->assertSame(0.0, $this->league('20.00')->amountDue($this->place(['is_free' => 1])));
    }

    public function testNothingIsDueAfterPayingOrWithoutStripe()
    {
        $league = $this->league('20.00', '2.50');
        $this->assertSame(0.0, $league->amountDue($this->place(['payment_id' => 7])));

        $this->keys('', '');
        $this->assertSame(0.0, $league->amountDue($this->place()));
        $this->assertTrue($league->isPaid());
    }

    public function testPenceAreExact()
    {
        $this->assertSame(2250, Payments::pence('22.50'));
        $this->assertSame(1999, Payments::pence(19.99));
        $this->assertSame(110, Payments::pence(1.1));
    }

    public function testOnlyTheFullAmountFromStripeCounts()
    {
        $service = new StripePaymentService;
        $payment = (new DivisionPaymentDetail)->forceFill(['token' => 'pi_1', 'amount' => '22.50']);
        $intent = function ($changes = []) {
            return PaymentIntent::constructFrom($changes + ['id' => 'pi_1', 'status' => 'succeeded', 'currency' => 'gbp', 'amount_received' => 2250]);
        };

        $this->assertTrue($service->isPaidInFull($payment, $intent()));

        foreach ([['amount_received' => 1], ['status' => 'processing'], ['status' => 'requires_payment_method'], ['currency' => 'usd'], ['id' => 'pi_2']] as $changes) {
            $this->assertFalse($service->isPaidInFull($payment, $intent($changes)), json_encode($changes));
        }
    }
}
