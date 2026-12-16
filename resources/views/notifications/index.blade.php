@extends('layouts.app')

@section('title', 'Notifikasi - HappyCook')

@section('content')
<div class="container">
    <h1 class="section-title">Notifikasi 🔔</h1>

    @forelse($notifications as $notification)
        <div class="card" style="padding:18px;margin-bottom:12px;">
            <p>
                {{ data_get($notification->data, 'message', 'Kamu memiliki notifikasi baru.') }}
            </p>

            <p class="muted">
                {{ $notification->created_at->diffForHumans() }}
            </p>
        </div>
    @empty
        <p>Belum ada notifikasi.</p>
    @endforelse
</div>
@endsection