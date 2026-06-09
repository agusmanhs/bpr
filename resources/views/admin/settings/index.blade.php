@extends('layouts.admin')
@section('title','Pengaturan')
@section('page-title','Pengaturan Website')
@section('content')
<form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row g-4">

        {{-- Informasi Umum --}}
        <div class="col-lg-6">
            <div class="admin-card h-100">
                <div class="admin-card-header"><h5><i class="fas fa-info-circle me-2"></i>Informasi Umum</h5></div>
                <div class="admin-card-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Bank</label>
                        <input type="text" name="site_name" class="form-control" value="{{ old('site_name', \App\Models\Setting::get('site_name','BPR DAN')) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tagline / Slogan</label>
                        <input type="text" name="site_tagline" class="form-control" value="{{ old('site_tagline', \App\Models\Setting::get('site_tagline')) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi Bank</label>
                        <textarea name="site_description" class="form-control" rows="4">{{ old('site_description', \App\Models\Setting::get('site_description')) }}</textarea>
                        <small class="text-muted">Tampil di footer dan seksi Tentang Kami.</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Logo <small class="text-muted">(PNG transparan, maks 1MB)</small></label>
                        @if(\App\Models\Setting::get('site_logo'))
                        <div class="mb-2"><img src="{{ asset('storage/'.\App\Models\Setting::get('site_logo')) }}" alt="Logo" style="max-height:60px;background:#1a3a6e;padding:6px;border-radius:6px;"></div>
                        @endif
                        <input type="file" name="site_logo" class="form-control" accept="image/*">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Favicon <small class="text-muted">(ICO/PNG 32×32)</small></label>
                        <input type="file" name="site_favicon" class="form-control" accept="image/*">
                    </div>
                </div>
            </div>
        </div>

        {{-- Kontak & Alamat --}}
        <div class="col-lg-6">
            <div class="admin-card h-100">
                <div class="admin-card-header"><h5><i class="fas fa-map-marker-alt me-2"></i>Kontak & Alamat</h5></div>
                <div class="admin-card-body">
                    <div class="mb-3">
                        <label class="form-label">Alamat Kantor</label>
                        <textarea name="address" class="form-control" rows="3">{{ old('address', \App\Models\Setting::get('address')) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nomor Telepon</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', \App\Models\Setting::get('phone')) }}" placeholder="(0xxx) xxxx-xxxx">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nomor WhatsApp</label>
                        <input type="text" name="whatsapp" class="form-control" value="{{ old('whatsapp', \App\Models\Setting::get('whatsapp')) }}" placeholder="628xxxxxxxxx">
                        <small class="text-muted">Format internasional tanpa +, contoh: 628123456789</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', \App\Models\Setting::get('email')) }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Jam Operasional</label>
                        <input type="text" name="office_hours" class="form-control" value="{{ old('office_hours', \App\Models\Setting::get('office_hours')) }}" placeholder="Senin – Jumat: 08.00 – 15.00">
                    </div>
                    <div class="mb-0">
                        <label class="form-label">Google Maps Embed URL</label>
                        <input type="url" name="maps_url" class="form-control" value="{{ old('maps_url', \App\Models\Setting::get('maps_url')) }}" placeholder="https://www.google.com/maps/embed?pb=...">
                        <small class="text-muted">Buka Google Maps → Share → Embed a map → salin URL dari src="..."</small>
                    </div>
                </div>
            </div>
        </div>

        {{-- Seksi Tentang Kami --}}
        <div class="col-12">
            <div class="admin-card">
                <div class="admin-card-header"><h5><i class="fas fa-building me-2"></i>Seksi Tentang Kami</h5></div>
                <div class="admin-card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Foto Tentang Kami</label>
                            @if(\App\Models\Setting::get('about_image'))
                            <div class="mb-2"><img src="{{ asset('storage/'.\App\Models\Setting::get('about_image')) }}" style="max-height:120px;border-radius:8px;"></div>
                            @endif
                            <input type="file" name="about_image" class="form-control" accept="image/*">
                            <small class="text-muted">Foto yang tampil di sebelah kiri seksi Tentang Kami.</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Badge "Tahun Melayani"</label>
                            <input type="text" name="years_serving" class="form-control" value="{{ old('years_serving', \App\Models\Setting::get('years_serving','20+')) }}" placeholder="20+">
                            <small class="text-muted">Angka yang tampil di badge foto, contoh: 20+</small>
                        </div>
                        <div class="col-12"><hr class="my-1"><p class="fw-600 mb-2 small text-muted text-uppercase">Statistik</p></div>
                        <div class="col-md-4">
                            <label class="form-label">Jumlah Nasabah Aktif</label>
                            <input type="text" name="stat_nasabah" class="form-control" value="{{ old('stat_nasabah', \App\Models\Setting::get('stat_nasabah','10.000+')) }}" placeholder="10.000+">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Dana Tersalurkan</label>
                            <input type="text" name="stat_dana" class="form-control" value="{{ old('stat_dana', \App\Models\Setting::get('stat_dana','Rp 50M+')) }}" placeholder="Rp 50M+">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Kepuasan Nasabah</label>
                            <input type="text" name="stat_kepuasan" class="form-control" value="{{ old('stat_kepuasan', \App\Models\Setting::get('stat_kepuasan','98%')) }}" placeholder="98%">
                        </div>
                        <div class="col-12"><hr class="my-1"><p class="fw-600 mb-2 small text-muted text-uppercase">4 Poin Keunggulan</p></div>
                        @foreach([1,2,3,4] as $n)
                        <div class="col-md-3">
                            <label class="form-label">Judul Poin {{ $n }}</label>
                            <input type="text" name="about_poin{{ $n }}_judul" class="form-control mb-2" value="{{ old('about_poin'.$n.'_judul', \App\Models\Setting::get('about_poin'.$n.'_judul')) }}">
                            <label class="form-label">Keterangan Poin {{ $n }}</label>
                            <input type="text" name="about_poin{{ $n }}_desc" class="form-control" value="{{ old('about_poin'.$n.'_desc', \App\Models\Setting::get('about_poin'.$n.'_desc')) }}">
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Media Sosial --}}
        <div class="col-lg-6">
            <div class="admin-card h-100">
                <div class="admin-card-header"><h5><i class="fas fa-share-alt me-2"></i>Media Sosial</h5></div>
                <div class="admin-card-body">
                    @foreach(['facebook'=>'Facebook','instagram'=>'Instagram','twitter'=>'Twitter / X','youtube'=>'YouTube','tiktok'=>'TikTok'] as $key=>$label)
                    <div class="mb-3">
                        <label class="form-label">{{ $label }}</label>
                        <input type="url" name="{{ $key }}" class="form-control" value="{{ old($key, \App\Models\Setting::get($key)) }}" placeholder="https://...">
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- SEO & Legalitas --}}
        <div class="col-lg-6">
            <div class="admin-card h-100">
                <div class="admin-card-header"><h5><i class="fas fa-search me-2"></i>SEO & Legalitas</h5></div>
                <div class="admin-card-body">
                    <div class="mb-3">
                        <label class="form-label">Meta Keywords</label>
                        <input type="text" name="meta_keywords" class="form-control" value="{{ old('meta_keywords', \App\Models\Setting::get('meta_keywords')) }}" placeholder="bpr, bank, tabungan, kredit">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Meta Description</label>
                        <textarea name="meta_description" class="form-control" rows="3">{{ old('meta_description', \App\Models\Setting::get('meta_description')) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">No. Izin OJK</label>
                        <input type="text" name="ojk_number" class="form-control" value="{{ old('ojk_number', \App\Models\Setting::get('ojk_number')) }}" placeholder="KEP-xxx/KR.xx/xxxx">
                    </div>
                    <div class="mb-0">
                        <label class="form-label">Nomor Anggota LPS</label>
                        <input type="text" name="lps_number" class="form-control" value="{{ old('lps_number', \App\Models\Setting::get('lps_number')) }}">
                    </div>
                </div>
            </div>
        </div>

        {{-- Submit --}}
        <div class="col-12">
            <button type="submit" class="btn btn-primary btn-lg px-5"><i class="fas fa-save me-2"></i> Simpan Semua Pengaturan</button>
        </div>
    </div>
</form>
@endsection
