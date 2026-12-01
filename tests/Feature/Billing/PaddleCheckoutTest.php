<?php

use App\Http\Controllers\BillingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

it('builds a Paddle checkout URL when enabled', function () {
    config()->set('services.paddle.enabled', true);
    config()->set('services.paddle.monthly_checkout_id', 'test-monthly');
    config()->set('services.paddle.yearly_checkout_id', 'test-yearly');

    $user = new stdClass();
    $user->email = 'paddle@example.com';
    $user->id = 42;

    Auth::shouldReceive('user')->andReturn($user);
    Auth::shouldReceive('id')->andReturn($user->id);

    $request = Request::create('/en/subscribe', 'POST', ['plan' => 'monthly']);
    $request->setUserResolver(fn () => $user);

    $controller = new BillingController();
    $response = $controller->subscribe($request);

    expect($response->getTargetUrl())->toContain('https://sandbox-buy.paddle.com/checkout/test-monthly');
    expect($response->getTargetUrl())->toContain('guest_email=' . urlencode($user->email));
});
