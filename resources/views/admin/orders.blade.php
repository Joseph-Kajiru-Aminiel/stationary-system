@extends('admin.layout')
@section('title','Oda za mtandaoni')
@section('content')
<h1 class="text-3xl font-black">Oda za mtandaoni</h1><div class="mt-6 overflow-x-auto rounded-2xl border bg-white"><table class="w-full text-sm"><thead><tr class="border-b text-left"><th class="p-4">Oda</th><th>Mteja</th><th>Simu</th><th>Jumla</th><th>Hali</th><th></th></tr></thead><tbody>@foreach($orders as $order)<tr class="border-b"><td class="p-4 font-bold">{{ $order->order_number }}</td><td>{{ $order->customer_name }}</td><td>{{ $order->phone }}</td><td>Tsh {{ number_format($order->total) }}</td><td><span class="rounded-full bg-yellow-100 px-2 py-1 text-yellow-800">{{ $order->status }}</span></td><td><a class="text-blue-700" href="{{ route('admin.orders.pdf',$order) }}">PDF</a></td></tr>@endforeach</tbody></table></div>
@endsection
