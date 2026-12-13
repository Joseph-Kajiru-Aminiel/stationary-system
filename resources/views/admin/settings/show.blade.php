@extends('admin.layout')
@section('title',$page['title'])
@section('content')
<x-page-header :title="$page['title']" eyebrow="Settings"/>
<p class="mt-2 max-w-2xl text-sm text-slate-500 dark:text-slate-400">{{ $page['description'] }}</p>
@if($editable)<nav class="mt-5 flex flex-wrap gap-2" aria-label="Mipangilio"><a href="{{ route('admin.settings.store') }}" class="settings-tab">Taarifa za Duka</a><a href="{{ route('admin.settings.sales') }}" class="settings-tab">Mauzo na Malipo</a><a href="{{ route('admin.settings.stock') }}" class="settings-tab">Stoo</a><a href="{{ route('admin.settings.notifications') }}" class="settings-tab">Notifications</a><a href="{{ route('admin.settings.users') }}" class="settings-tab">Watumiaji</a><a href="{{ route('admin.settings.roles') }}" class="settings-tab">Majukumu</a><a href="{{ route('admin.settings.security') }}" class="settings-tab">Backup na Usalama</a></nav>@else<a href="{{ route('stock.dashboard') }}" class="mt-5 inline-flex rounded-lg bg-blue-50 px-3 py-2 text-sm font-bold text-blue-700 dark:bg-blue-950/30 dark:text-blue-300">Rudi Stoo</a>@endif
<section class="mt-6 max-w-3xl rounded-[12px] border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
    @if(in_array($section,['users','roles'],true))
        <p class="text-sm text-slate-600 dark:text-slate-300">{{ $page['description'] }}</p>
        @if($section==='users')<a href="{{ route('admin.users.index') }}" class="mt-4 inline-flex rounded-xl bg-blue-700 px-4 py-2.5 text-sm font-bold text-white">Fungua usimamizi wa watumiaji</a>@endif
    @else
    @if(!$editable)
        <dl class="space-y-4">@foreach($page['fields'] as $key=>[$label,$type])<div><dt class="text-xs font-bold uppercase text-slate-500">{{ $label }}</dt><dd class="mt-1 text-sm font-semibold">{{ $values[$key] ?? '—' }}</dd></div>@endforeach</dl>
    @else
    @if($section==='notifications')<p class="mb-4 text-sm {{ $apiKeyConfigured?'text-green-700 dark:text-green-300':'text-slate-500' }}">{{ $apiKeyConfigured?'API key imehifadhiwa.':'API key bado haijawekwa.' }} Siri iliyopo haionyeshwi hapa.</p>@endif
    <form method="POST" action="{{ route('admin.settings.update.'.$section) }}" class="space-y-5">@csrf @method('PUT')
        @foreach($page['fields'] as $key=>[$label,$type])
        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-200">{{ $label }}
            @if(str_starts_with($type,'select:'))
                <select name="{{ $key }}" class="mt-1 h-11 w-full rounded-[10px] border-slate-200 dark:border-slate-700 dark:bg-slate-950">
                    @foreach(explode(',',substr($type,7)) as $option)<option value="{{ $option }}" @selected(($values[$key] ?? '')===$option)>{{ $option }}</option>@endforeach
                </select>
            @else
                <input type="{{ $type }}" name="{{ $key }}" value="{{ $type==='password'?'':($values[$key] ?? '') }}" class="mt-1 h-11 w-full rounded-[10px] border-slate-200 dark:border-slate-700 dark:bg-slate-950" @if($type==='password') autocomplete="new-password" placeholder="Weka ili kubadilisha" @endif>
            @endif
            @error($key)<span class="mt-1 block text-xs text-red-600">{{ $message }}</span>@enderror
        </label>
        @endforeach
        <button class="rounded-xl bg-blue-700 px-5 py-3 text-sm font-bold text-white">Hifadhi mabadiliko</button>
    </form>
    @endif
    @endif
</section>
@endsection
