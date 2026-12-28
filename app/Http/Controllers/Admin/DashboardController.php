<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Sellers\GeneratePayoutsAction;
use App\Enums\ApprovalStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\Seller;
use App\Models\SellerPayout;
use App\Models\User;
use App\Services\SalesReport;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function index(SalesReport $report): View
    {
        return view('admin.index', [
            'stats' => $report->platform(),
            'daily' => $report->daily(),
            'topProducts' => $report->topProducts(),
            'waiting' => [
                'sellers' => Seller::query()->where('status', ApprovalStatus::Pending)->count(),
                'products' => Product::query()->where('status', ApprovalStatus::Pending)->count(),
                'reviews' => Review::query()->where('is_approved', false)->count(),
            ],
        ]);
    }

    public function orders(): View
    {
        return view('admin.orders', ['orders' => Order::query()->with(['user', 'subOrders.seller'])->latest()->latest('id')->paginate(25)]);
    }

    public function users(Request $request): View
    {
        $term = trim($request->string('q')->toString());

        return view('admin.users', [
            'users' => User::query()->withCount('orders')
                ->when($term !== '', fn ($query) => $query->where(fn ($q) => $q->whereLike('name', "%{$term}%")->orWhereLike('email', "%{$term}%")))
                ->latest('id')->paginate(25)->withQueryString(),
        ]);
    }

    public function exportOrders(): StreamedResponse
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w') ?: throw new \RuntimeException('Çıktı açılamadı.');
            fwrite($out, "\xEF\xBB\xBF"); // Excel Türkçe karakterleri doğru açsın.
            fputcsv($out, ['Sipariş No', 'Müşteri', 'E-posta', 'Ara Toplam', 'İndirim', 'Kargo', 'Toplam', 'İade', 'Ödeme Durumu', 'Tarih'], ';', '"', '');

            foreach (Order::query()->with('user')->lazyById(200) as $order) {
                fputcsv($out, array_map($this->csvSafe(...), [
                    $order->order_number, $order->user->name, $order->user->email, $order->subtotal, $order->discount,
                    $order->shipping, $order->total, $order->refunded_total, $order->payment_status->label(), $order->created_at?->format('d.m.Y H:i'),
                ]), ';', '"', '');
            }
            fclose($out);
        }, 'arma-siparisler.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Adını "=FORMÜL" yapan bir kullanıcı Excel'de kod çalıştıramasın. */
    private function csvSafe(?string $value): string
    {
        return preg_match('/^[=+\-@\t\r]/', (string) $value) ? "'".$value : (string) $value;
    }

    public function payouts(): View
    {
        return view('admin.payouts', ['payouts' => SellerPayout::query()->with('seller')->orderByDesc('period')->orderBy('seller_id')->paginate(30)]);
    }

    public function generatePayouts(Request $request, GeneratePayoutsAction $action): RedirectResponse
    {
        $data = $request->validate(['period' => ['required', 'date_format:Y-m', 'before_or_equal:'.now()->format('Y-m')]]);
        $count = $action->execute(CarbonImmutable::createFromFormat('!Y-m', $data['period']));

        return back()->with('success', "{$count} hakediş hesaplandı.");
    }

    public function payPayout(SellerPayout $payout): RedirectResponse
    {
        $payout->update(['paid_at' => $payout->paid_at ?? now()]);

        return back()->with('success', 'Hakediş ödendi olarak işaretlendi.');
    }
}
