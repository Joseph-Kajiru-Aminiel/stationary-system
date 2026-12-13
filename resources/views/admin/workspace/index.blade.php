@extends('admin.layout')
@section('title',$title)
@section('content')
<x-page-header :title="$title" eyebrow="{{ $role==='cashier'?'Sehemu ya Cashier':($role==='stock_keeper'?'Sehemu ya Stock Keeper':'Usimamizi wa biashara') }}"/>
@if($section==='price-search')
<label for="quick-price-filter" class="sr-only">Tafuta bidhaa</label><input id="quick-price-filter" type="search" placeholder="Tafuta kwa jina au barcode..." class="mt-5 h-12 w-full max-w-xl rounded-xl border-slate-200 dark:border-slate-700 dark:bg-slate-900" oninput="filterRows(this.value)">
@endif
<section class="mt-6 rounded-[12px] border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
    @if(count($columns))
    <x-data-table><thead class="bg-slate-50 text-xs uppercase text-slate-500 dark:bg-slate-800"><tr>@foreach($columns as $column)<th class="p-3 {{ in_array($column,['Jumla','Lipa','Stoo','Kiasi','Bei ya kununua','Thamani ya stoo'])?'text-right':'' }}">{{ $column }}</th>@endforeach</tr></thead><tbody>
    @forelse($rows as $row)<tr class="workspace-row border-b last:border-0 dark:border-slate-800" data-filter="{{ strtolower(implode(' ',$row)) }}">@foreach($row as $value)<td class="p-3">{{ $value }}</td>@endforeach</tr>@empty<tr><td colspan="{{ count($columns) }}"><x-empty-state/></td></tr>@endforelse
    </tbody></x-data-table>
    @else
    <x-empty-state title="Sehemu inaandaliwa" text="Muundo na ruhusa ziko tayari; hatua za uendeshaji zitaongezwa hapa."/>
    @endif
</section>
<script>function filterRows(q){q=q.toLowerCase();document.querySelectorAll('.workspace-row').forEach(row=>row.hidden=!row.dataset.filter.includes(q))}</script>
@endsection
