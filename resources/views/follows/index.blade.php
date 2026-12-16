@extends('layouts.app')

@section('title', 'Mengikuti - HappyCook')

@section('content')
<div class="container">
    <h1 class="section-title">Komunitas HappyCook</h1>

    <h2>Pengguna yang Saya Ikuti</h2>
    <br>

    @forelse($following as $follow)
        <div class="card" style="padding:15px;margin-bottom:12px;">
            {{ $follow->following->name ?? 'Pengguna' }}
        </div>
    @empty
        <p>Belum mengikuti siapa pun.</p>
    @endforelse

    <br>
    <h2>Pengikut Saya</h2>
    <br>

    @forelse($followers as $follow)
        <div class="card" style="padding:15px;margin-bottom:12px;">
            {{ $follow->follower->name ?? 'Pengguna' }}
        </div>
    @empty
        <p>Belum memiliki pengikut.</p>
    @endforelse
</div>
@endsection