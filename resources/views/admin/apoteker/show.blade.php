@extends('admin.layout')

@section('title', 'Detail Apoteker')

@section('content')
<div class="content-header">
    <a href="{{ route('apoteker.index') }}" style="color: #10B981; text-decoration: none; margin-bottom: 10px; display: inline-block;">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <h1>Detail Apoteker</h1>
    <p>Informasi lengkap apoteker</p>
</div>

<div class="card">
    <div style="padding: 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 12px 12px 0 0;">
        <div style="display: flex; align-items: center; gap: 15px;">
            <div style="width: 80px; height: 80px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 32px;">
                <i class="fas fa-user-md"></i>
            </div>
            <div>
                <h2 style="margin: 0; font-size: 24px;">{{ $apoteker->name }}</h2>
                <p style="margin: 5px 0 0 0; opacity: 0.9;">{{ $apoteker->email }}</p>
            </div>
        </div>
    </div>

    <div style="padding: 30px;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
            <div>
                <label style="color: #6b7280; font-size: 13px; font-weight: 600; margin-bottom: 5px; display: block;">ID Apoteker</label>
                <p style="font-size: 16px; font-weight: 600; color: #1f2937; margin: 0;">#{{ $apoteker->id }}</p>
            </div>

            <div>
                <label style="color: #6b7280; font-size: 13px; font-weight: 600; margin-bottom: 5px; display: block;">Nomor Telepon</label>
                <p style="font-size: 16px; font-weight: 600; color: #1f2937; margin: 0;">{{ $apoteker->phone ?? '-' }}</p>
            </div>

            <div>
                <label style="color: #6b7280; font-size: 13px; font-weight: 600; margin-bottom: 5px; display: block;">Terdaftar Sejak</label>
                <p style="font-size: 16px; font-weight: 600; color: #1f2937; margin: 0;">{{ $apoteker->created_at->format('d M Y') }}</p>
            </div>

            <div>
                <label style="color: #6b7280; font-size: 13px; font-weight: 600; margin-bottom: 5px; display: block;">Role</label>
                <span class="badge" style="background: #8b5cf6; color: white; padding: 5px 12px; border-radius: 6px; font-weight: 600; text-transform: uppercase; font-size: 12px;">
                    Apoteker
                </span>
            </div>
        </div>

        <div style="margin-top: 25px; padding-top: 25px; border-top: 1px solid #e5e7eb;">
            <label style="color: #6b7280; font-size: 13px; font-weight: 600; margin-bottom: 8px; display: block;">Alamat</label>
            <p style="font-size: 15px; color: #4b5563; line-height: 1.6; margin: 0;">
                {{ $apoteker->address ?? 'Alamat belum diisi' }}
            </p>
        </div>

        <div style="margin-top: 30px; display: flex; gap: 10px;">
            <a href="{{ route('apoteker.edit', $apoteker->id) }}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Edit Apoteker
            </a>
            <a href="{{ route('apoteker.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>
@endsection
