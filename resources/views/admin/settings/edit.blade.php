@extends('layouts.admin')

@section('title', 'Pengaturan Situs')

@section('content')

    <div class="nig-admin-card">
        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            @method('PUT')

            <h6 class="fw-bold mb-3">Identitas Perusahaan</h6>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Nama Badan Hukum</label>
                    <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $settings['company_name']) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Brand Manufacturing</label>
                    <input type="text" name="brand_manufacturing" class="form-control" value="{{ old('brand_manufacturing', $settings['brand_manufacturing']) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Brand Milkworks</label>
                    <input type="text" name="brand_milkworks" class="form-control" value="{{ old('brand_milkworks', $settings['brand_milkworks']) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Tagline</label>
                    <input type="text" name="tagline" class="form-control" value="{{ old('tagline', $settings['tagline']) }}">
                </div>
            </div>

            <h6 class="fw-bold mb-3">Kontak</h6>
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $settings['email']) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">WhatsApp</label>
                    <input type="text" name="whatsapp" class="form-control" value="{{ old('whatsapp', $settings['whatsapp']) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Telepon Kantor</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $settings['phone']) }}">
                </div>
                <div class="col-12">
                    <label class="form-label">Alamat</label>
                    <textarea name="address" rows="2" class="form-control">{{ old('address', $settings['address']) }}</textarea>
                </div>
            </div>

            <h6 class="fw-bold mb-3">Media Sosial</h6>
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label">Instagram URL</label>
                    <input type="text" name="instagram_url" class="form-control" value="{{ old('instagram_url', $settings['instagram_url']) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Facebook URL</label>
                    <input type="text" name="facebook_url" class="form-control" value="{{ old('facebook_url', $settings['facebook_url']) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">LinkedIn URL</label>
                    <input type="text" name="linkedin_url" class="form-control" value="{{ old('linkedin_url', $settings['linkedin_url']) }}">
                </div>
                <div class="col-12">
                    <label class="form-label">Catatan Footer</label>
                    <textarea name="footer_note" rows="2" class="form-control">{{ old('footer_note', $settings['footer_note']) }}</textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-dark rounded-pill px-4">Simpan Pengaturan</button>
        </form>
    </div>

@endsection
