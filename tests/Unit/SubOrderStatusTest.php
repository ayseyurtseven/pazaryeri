<?php

use App\Enums\SubOrderStatus;

test('geçerli durum geçişlerine izin verilir', function (SubOrderStatus $from, SubOrderStatus $to) {
    expect($from->canTransitionTo($to))->toBeTrue();
})->with([
    [SubOrderStatus::Pending, SubOrderStatus::Preparing],
    [SubOrderStatus::Preparing, SubOrderStatus::Shipped],
    [SubOrderStatus::Shipped, SubOrderStatus::Delivered],
    [SubOrderStatus::Pending, SubOrderStatus::Cancelled],
]);

test('geçersiz durum geçişleri engellenir', function (SubOrderStatus $from, SubOrderStatus $to) {
    expect($from->canTransitionTo($to))->toBeFalse();
})->with([
    [SubOrderStatus::Delivered, SubOrderStatus::Preparing],
    [SubOrderStatus::Pending, SubOrderStatus::Delivered],
    [SubOrderStatus::Shipped, SubOrderStatus::Cancelled],
    [SubOrderStatus::Cancelled, SubOrderStatus::Preparing],
]);
