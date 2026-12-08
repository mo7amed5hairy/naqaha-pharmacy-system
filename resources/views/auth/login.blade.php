@extends('layouts.app')

@section('title', 'تسجيل الدخول - نقاهة')

@section('content')
    <div class="min-h-screen flex items-center justify-center p-6 bg-cover bg-center bg-no-repeat"
        style="background-image: linear-gradient(135deg, rgba(14,165,233,0.18), rgba(240,249,255,0.88), rgba(16,185,129,0.16)), url('{{ asset('images/login-bg.svg') }}');">
        <div class="card w-full max-w-md p-8 bg-white/95 shadow-2xl rounded-2xl border border-white/60 backdrop-blur-sm">
            <div class="flex flex-col items-center text-center mb-6">
                <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-sky-500 to-emerald-500 flex items-center justify-center shadow-lg p-2">
                    <img src="{{ asset('images/logo.svg') }}" alt="شعار نقاهة" class="w-full h-full object-contain">
                </div>
                <h1 class="text-2xl font-extrabold mt-4 text-slate-900">نقاهة</h1>
                <p class="text-slate-600 text-sm mt-1 font-semibold">نظام إدارة الصيدليات والمخزون</p>
                <p class="text-slate-500 text-sm mt-1">تسجيل دخول الموظف</p>
            </div>

            @if($errors->any())
                <div class="mb-4 p-3 bg-rose-50 border border-rose-200 rounded-xl text-rose-700 text-sm">
                    <i class="fas fa-exclamation-circle ml-1"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            @if(session('success'))
                <div class="mb-4 p-3 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-700 text-sm">
                    <i class="fas fa-check-circle ml-1"></i>
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="label">كود الموظف</label>
                    <input type="text" name="employee_code" class="input" placeholder="مثال: 1001"
                        value="{{ old('employee_code') }}" required autofocus>
                    @error('employee_code')
                        <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="label">كلمة المرور</label>
                    <input type="password" name="password" class="input" placeholder="أدخل كلمة المرور" required>
                    @error('password')
                        <p class="text-rose-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                    تذكرني على هذا الجهاز
                </label>
                <button type="submit" class="btn btn-primary w-full justify-center">
                    <i class="fas fa-sign-in-alt"></i> دخول
                </button>
            </form>

            <div class="mt-6 p-3 bg-sky-50 border border-sky-100 rounded-xl text-xs text-sky-800 leading-6">
                <i class="fas fa-shield-alt ml-1"></i> يتم تسجيل الدخول باستخدام كود الموظف وكلمة المرور التي أنشأها المسؤول.
            </div>
        </div>
    </div>
@endsection
