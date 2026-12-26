@extends('layouts.admin')

@section('title', 'داشبورد')

@section('content')
  <h1>داشبورد فروشگاه</h1>

  <div class="grid cols-4" style="margin-bottom:20px">
    <div class="card stat"><b>{{ fa_num($ordersCount) }}</b><span class="muted">کل سفارش‌ها</span></div>
    <div class="card stat"><b>{{ fa_num($pendingCount) }}</b><span class="muted">در انتظار تأیید</span></div>
    <div class="card stat"><b>{{ toman($sales) }}</b><span class="muted">فروش (تومان)</span></div>
    <div class="card stat"><b>{{ fa_num($productsCount) }}</b><span class="muted">محصول</span></div>
  </div>

  <h2>آخرین سفارش‌ها</h2>
  <table>
    <thead><tr><th>شماره</th><th>مشتری</th><th>مبلغ</th><th>وضعیت</th><th>تاریخ</th><th></th></tr></thead>
    <tbody>
      @forelse ($orders as $order)
        <tr>
          <td dir="ltr">{{ $order->number }}</td>
          <td>{{ $order->customer_name }}</td>
          <td>{{ toman($order->total) }}</td>
          <td><span class="pill {{ $order->status }}">{{ $order->status_label }}</span></td>
          <td class="muted">{{ $order->created_at->format('Y-m-d H:i') }}</td>
          <td><a class="btn btn-sm" href="{{ route('admin.orders.show', $order) }}">دیدن</a></td>
        </tr>
      @empty
        <tr><td colspan="6" class="muted">هنوز سفارشی ثبت نشده است.</td></tr>
      @endforelse
    </tbody>
  </table>

  <h2 style="margin-top:24px">مدیریت محتوا</h2>
  <div class="grid cols-2">
    @foreach (config('admin.resources') as $key => $res)
      <a class="card" href="{{ route('admin.resources.index', $key) }}">
        <b>{{ $res['label'] }}</b>
        <div class="muted">{{ fa_num($res['model']::count()) }} مورد</div>
      </a>
    @endforeach
  </div>
@endsection
