@extends('layouts.admin')

@section('content')
<form class="toolbar" method="get" action="{{ route('admin.reports.index') }}">
  From <input type="date" name="from" value="{{ $from }}">
  To <input type="date" name="to" value="{{ $to }}">
  <button class="btn btn-sm">Apply</button>
  <span class="grow"></span>
  <a class="btn btn-sm btn-ghost" href="{{ route('admin.reports.index', ['export' => 'orders', 'from' => $from, 'to' => $to]) }}">Export orders CSV</a>
  <a class="btn btn-sm btn-ghost" href="{{ route('admin.reports.index', ['export' => 'customers']) }}">Customers CSV</a>
  <a class="btn btn-sm btn-ghost" href="{{ route('admin.reports.index', ['export' => 'stock']) }}">Stock CSV</a>
</form>

<div class="cards">
  <div class="kpi"><span>Revenue</span><b>{{ money($sum['rev']) }}</b></div>
  <div class="kpi"><span>Orders</span><b>{{ $sum['n'] }}</b><small>{{ $sum['n'] ? 'Avg ' . money($sum['rev'] / $sum['n']) : '' }}</small></div>
  <div class="kpi"><span>Discounts given</span><b>{{ money($sum['disc']) }}</b></div>
  <div class="kpi"><span>Shipping collected</span><b>{{ money($sum['ship']) }}</b></div>
  <div class="kpi"><span>Cancelled / returned</span><b>{{ $cancel }}</b></div>
</div>

<div class="cols">
  <div class="panel">
    <h3>Top products</h3>
    <div class="table-wrap"><table class="table">
      <tr><th>Product</th><th>Size</th><th>Units</th><th>Revenue</th></tr>
      @forelse ($byProd as $r)
        <tr><td>{{ $r->name }}</td><td>{{ $r->size_label }}</td><td>{{ (int)$r->q }}</td><td>{{ money($r->rev) }}</td></tr>
      @empty
        <tr><td colspan="4" class="muted">No sales in this period.</td></tr>
      @endforelse
    </table></div>
  </div>
  <div class="panel">
    <h3>By category</h3>
    <div class="table-wrap"><table class="table">
      <tr><th>Category</th><th>Units</th><th>Revenue</th></tr>
      @foreach ($byCat as $r)
        <tr><td>{{ $r->cname }}</td><td>{{ (int)$r->q }}</td><td>{{ money($r->rev) }}</td></tr>
      @endforeach
    </table></div>
    <h3 style="margin-top:20px">Top cities</h3>
    <div class="table-wrap"><table class="table">
      <tr><th>City</th><th>Orders</th><th>Revenue</th></tr>
      @foreach ($byCity as $r)
        <tr><td>{{ $r->city }}</td><td>{{ (int)$r->n }}</td><td>{{ money($r->t) }}</td></tr>
      @endforeach
    </table></div>
  </div>
</div>

<div class="panel">
  <h3>Daily sales</h3>
  <div class="table-wrap"><table class="table">
    <tr><th>Date</th><th>Orders</th><th>Revenue</th></tr>
    @forelse ($byDay as $r)
      <tr><td>{{ date('D, d M Y', strtotime($r->d)) }}</td><td>{{ (int)$r->n }}</td><td>{{ money($r->t) }}</td></tr>
    @empty
      <tr><td colspan="3" class="muted">No sales in this period.</td></tr>
    @endforelse
  </table></div>
</div>
@endsection
