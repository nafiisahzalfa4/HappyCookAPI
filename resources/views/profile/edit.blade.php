@extends('layouts.app')

@section('title', 'Edit Profil - HappyCook')

@section('content')
<div class="container">
    <h1 class="section-title">Edit Profil</h1>

    <form action="{{ route('profile.update') }}"
          method="POST"
          enctype="multipart/form-data"
          class="form-box">

        @csrf
        @method('PUT')

        @if($errors->any())
            <div class="alert" style="background:#ffe5e5;color:#b42318;">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <label>Nama Lengkap</label>
        <input type="text" name="name"
               value="{{ old('name', $user->name) }}" required>

        <label>Username</label>
        <input type="text" name="username"
               value="{{ old('username', $user->username) }}" required>

        <label>Bio</label>
        <textarea name="bio" rows="4">{{ old('bio', $user->bio) }}</textarea>

        <label>Foto Profil</label>

        @if($user->avatar)
            <img src="{{ asset('storage/'.$user->avatar) }}"
                 style="width:100px;height:100px;object-fit:cover;border-radius:50%;display:block;margin:10px 0;">
        @endif

        <input type="file" name="avatar" accept="image/*">

        <button type="submit" class="btn">
            Simpan Perubahan
        </button>

        <a href="{{ route('profile.show') }}" class="btn btn-secondary">
            Batal
        </a>
    </form>
</div>
@endsection
