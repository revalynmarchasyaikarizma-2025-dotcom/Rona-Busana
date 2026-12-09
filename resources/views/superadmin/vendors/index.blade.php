@extends('layouts.app')

@section('title', 'Kelola Vendor - Rona Busana')

@section('content')
<div style="max-width:1100px;margin:auto;">
    <h1 style="color:#654321;">Kelola Vendor</h1>
    <p>Daftar seluruh akun Vendor Rona Busana.</p>

    @if(session('success'))
        <div style="background:#d4edda;padding:12px;margin-bottom:15px;border-radius:6px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background:#f8d7da;padding:12px;margin-bottom:15px;border-radius:6px;">
            {{ session('error') }}
        </div>
    @endif

    <a href="{{ route('superadmin.vendors.create') }}"
       style="display:inline-block;background:#654321;color:white;padding:10px 15px;text-decoration:none;border-radius:5px;margin-bottom:15px;">
        + Tambah Vendor
    </a>

    <a href="{{ route('dashboard') }}"
       style="display:inline-block;margin-left:8px;color:#654321;">
        Kembali ke Dashboard
    </a>

    <div style="overflow-x:auto;">
        <table width="100%" cellpadding="12" cellspacing="0"
               style="border-collapse:collapse;background:white;">
            <thead style="background:#654321;color:white;">
                <tr>
                    <th>No.</th>
                    <th>Nama Vendor</th>
                    <th>Email</th>
                    <th>Tanggal Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr style="border-bottom:1px solid #ddd;">
                        <td>{{ $users->firstItem() + $loop->index }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->created_at?->format('d-m-Y') }}</td>
                        <td>
                            <a href="{{ route('superadmin.users.edit', $user->id) }}">
                                Edit
                            </a>

                            <form action="{{ route('superadmin.vendors.destroy', $user->id) }}"
                                  method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('Yakin ingin menghapus vendor ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align:center;">
                            Belum ada akun Vendor.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top:20px;">
        {{ $users->links() }}
    </div>
</div>
@endsection
