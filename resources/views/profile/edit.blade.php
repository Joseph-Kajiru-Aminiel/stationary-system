@extends('admin.layout')
@section('title',auth()->user()->can('reports.financial')?'Profile':'Profile Yangu')
@section('content')
<x-page-header :title="auth()->user()->can('reports.financial')?'Profile':'Profile Yangu'" eyebrow="Akaunti yangu"/>
<div class="mt-6 grid max-w-4xl gap-5">
    <section class="rounded-[12px] border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
        @include('profile.partials.update-profile-information-form')
    </section>
    <section class="rounded-[12px] border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900">
        @include('profile.partials.update-password-form')
    </section>
</div>
@endsection
