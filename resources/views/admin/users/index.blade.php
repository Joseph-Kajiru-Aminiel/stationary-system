@extends('admin.layout')
@section('title','Watumiaji')
@section('content')
<x-page-header title="Watumiaji" eyebrow="Admin pekee"/>
@if(session('temporary_password'))<div class="mt-5 rounded-xl border border-yellow-300 bg-yellow-50 p-4 text-sm text-yellow-950" role="status"><b>Nenosiri la muda (lionyeshe mara moja):</b> <code class="ml-2 select-all font-bold">{{ session('temporary_password') }}</code></div>@endif
<section class="mt-6 rounded-[12px] border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
    <h2 class="font-display font-bold">Ongeza mfanyakazi</h2>
    <form method="POST" action="{{ route('admin.users.store') }}" class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">@csrf
        <label class="text-sm font-semibold">Jina<input name="name" required class="mt-1 h-11 w-full rounded-[10px] border-slate-200 dark:border-slate-700 dark:bg-slate-950"></label>
        <label class="text-sm font-semibold">Barua pepe<input type="email" name="email" required class="mt-1 h-11 w-full rounded-[10px] border-slate-200 dark:border-slate-700 dark:bg-slate-950"></label>
        <label class="text-sm font-semibold">Simu<input name="phone" class="mt-1 h-11 w-full rounded-[10px] border-slate-200 dark:border-slate-700 dark:bg-slate-950"></label>
        <label class="text-sm font-semibold">Jukumu<select name="role" required class="mt-1 h-11 w-full rounded-[10px] border-slate-200 dark:border-slate-700 dark:bg-slate-950"><option value="cashier">Cashier</option><option value="stock_keeper">Stock Keeper</option><option value="admin">Admin</option></select></label>
        <button class="self-end rounded-[10px] bg-blue-700 px-4 py-3 text-sm font-bold text-white">Unda akaunti</button>
    </form>
</section>
<section class="mt-6 rounded-[12px] border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
    <x-data-table><thead class="bg-slate-50 text-xs uppercase text-slate-500 dark:bg-slate-800"><tr><th class="p-3">Mfanyakazi</th><th>Jukumu</th><th>Hali</th><th>Aliundwa</th><th>Kitendo</th></tr></thead><tbody>
    @forelse($users as $user)<tr class="border-b dark:border-slate-800"><td class="p-3"><b>{{ $user->name }}</b><p class="text-xs text-slate-500">{{ $user->email }} · {{ $user->phone }}</p></td><td>{{ $user->roles->pluck('name')->map(fn($name)=>match($name){'admin'=>'Admin','cashier'=>'Cashier','stock_keeper'=>'Stock Keeper',default=>$name})->join(', ') }}</td><td><x-badge :tone="$user->is_active?'green':'red'">{{ $user->is_active?'Hai':'Imesimamishwa' }}</x-badge></td><td>{{ $user->created_at->format('d/m/Y') }}</td><td>@if(!$user->is(auth()->user()))<form method="POST" action="{{ route('admin.users.toggle',$user) }}">@csrf @method('PATCH')<button class="rounded-lg border px-3 py-2 text-xs font-bold">{{ $user->is_active?'Simamisha':'Wezesha' }}</button></form>@else<span class="text-xs text-slate-400">Akaunti yako</span>@endif</td></tr>
    @empty<tr><td colspan="5"><x-empty-state/></td></tr>@endforelse
    </tbody></x-data-table>
    <div class="mt-4">{{ $users->links() }}</div>
</section>
@endsection
