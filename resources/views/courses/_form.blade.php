{{-- Form bersama untuk Tambah & Edit Kursus
     Variabel: $course (null jika tambah), $action, $method, $submitLabel --}}
@php $c = $course ?? null; @endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" novalidate>
    @csrf
    @if ($method !== 'POST') @method($method) @endif

    {{-- ===== INFORMASI UTAMA ===== --}}
    <div class="cf-card">
        <h2 class="cf-card-title"><i class="bi bi-info-circle"></i> Informasi Kursus</h2>

        <div class="cf-row">
            <div class="cf-field">
                <label for="code">Kode Kursus</label>
                <input type="text" id="code" name="code" maxlength="20" placeholder="Contoh: WEB-01"
                       value="{{ old('code', $c?->code) }}"
                       class="@error('code') is-invalid @enderror" required>
                @error('code') <small class="cf-error">{{ $message }}</small> @enderror
            </div>

            <div class="cf-field">
                <label for="name">Nama Kursus</label>
                <input type="text" id="name" name="name" maxlength="120" placeholder="Masukkan nama kursus"
                       value="{{ old('name', $c?->name) }}"
                       class="@error('name') is-invalid @enderror" required>
                @error('name') <small class="cf-error">{{ $message }}</small> @enderror
            </div>
        </div>

        <div class="cf-field">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" rows="4" maxlength="2000"
                      placeholder="Jelaskan isi dan manfaat kursus ini"
                      class="@error('description') is-invalid @enderror">{{ old('description', $c?->description) }}</textarea>
            @error('description') <small class="cf-error">{{ $message }}</small> @enderror
        </div>
    </div>

    {{-- ===== PENGATURAN ===== --}}
    <div class="cf-card">
        <h2 class="cf-card-title"><i class="bi bi-sliders"></i> Biaya, Kuota, dan Jadwal</h2>

        <div class="cf-row">
            <div class="cf-field">
                <label for="fee">Biaya (Rp)</label>
                <input type="number" id="fee" name="fee" min="0"
                       value="{{ old('fee', $c?->fee ?? 0) }}"
                       class="@error('fee') is-invalid @enderror" required>
                @error('fee') <small class="cf-error">{{ $message }}</small> @enderror
            </div>

            <div class="cf-field">
                <label for="quota">Kuota</label>
                <input type="number" id="quota" name="quota" min="1" max="500"
                       value="{{ old('quota', $c?->quota ?? 20) }}"
                       class="@error('quota') is-invalid @enderror" required>
                @error('quota') <small class="cf-error">{{ $message }}</small> @enderror
            </div>
        </div>

        <div class="cf-row">
            <div class="cf-field">
                <label for="start_date">Tanggal Mulai</label>
                <input type="date" id="start_date" name="start_date"
                       value="{{ old('start_date', $c?->start_date?->format('Y-m-d')) }}"
                       class="@error('start_date') is-invalid @enderror" required>
                @error('start_date') <small class="cf-error">{{ $message }}</small> @enderror
            </div>

            <div class="cf-field">
                <label for="status">Status</label>
                <select id="status" name="status" class="@error('status') is-invalid @enderror" required>
                    @foreach (['draft' => 'Draft', 'open' => 'Open (dibuka)', 'closed' => 'Closed (ditutup)'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $c?->status ?? 'draft') === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('status') <small class="cf-error">{{ $message }}</small> @enderror
            </div>
        </div>
    </div>

    {{-- ===== MEDIA ===== --}}
    <div class="cf-card">
        <h2 class="cf-card-title"><i class="bi bi-images"></i> Media Kursus</h2>

        <div class="cf-upload-grid">

            {{-- COVER --}}
            <div class="cf-upload">
                <div class="cf-upload-head"><i class="bi bi-image"></i> Cover</div>
                @if ($c?->cover_url)
                    <span class="cf-preview-label">Cover saat ini</span>
                    <img src="{{ $c->cover_url }}" alt="Cover" class="cf-preview" id="prevCover">
                @else
                    <img src="" alt="" class="cf-preview" id="prevCover" hidden>
                @endif
                <input type="file" id="cover" name="cover" accept="image/*" data-preview="prevCover">
                <small class="cf-hint">JPG/PNG/WEBP, maks 2 MB.{{ $c ? ' Kosongkan jika tidak diganti.' : '' }}</small>
                @error('cover') <small class="cf-error">{{ $message }}</small> @enderror
            </div>

            {{-- ICON --}}
            <div class="cf-upload">
                <div class="cf-upload-head"><i class="bi bi-app-indicator"></i> Icon</div>
                @if ($c?->icon_url)
                    <span class="cf-preview-label">Icon saat ini</span>
                    <img src="{{ $c->icon_url }}" alt="Icon" class="cf-preview cf-preview-icon" id="prevIcon">
                @else
                    <img src="" alt="" class="cf-preview cf-preview-icon" id="prevIcon" hidden>
                @endif
                <input type="file" id="icon" name="icon" accept="image/*" data-preview="prevIcon">
                <small class="cf-hint">JPG/PNG/WEBP, maks 1 MB.{{ $c ? ' Kosongkan jika tidak diganti.' : '' }}</small>
                @error('icon') <small class="cf-error">{{ $message }}</small> @enderror
            </div>

            {{-- VIDEO --}}
            <div class="cf-upload cf-upload-wide">
                <div class="cf-upload-head"><i class="bi bi-camera-video"></i> Video Singkat Materi</div>
                @if ($c?->video_url)
                    <span class="cf-preview-label">Video saat ini</span>
                    <video src="{{ $c->video_url }}" controls preload="metadata" class="cf-preview"></video>
                @endif
                <input type="file" id="video" name="video" accept="video/mp4,video/webm">
                <small class="cf-hint">MP4/WEBM, maks 20 MB.{{ $c ? ' Kosongkan jika tidak diganti.' : '' }}</small>
                @error('video') <small class="cf-error">{{ $message }}</small> @enderror
            </div>
        </div>
    </div>

    {{-- ===== TOMBOL ===== --}}
    <div class="cf-actions">
        <a href="{{ $c ? route('courses.show', $c) : route('courses.index') }}" class="cf-btn cf-btn-cancel">Batal</a>
        <button type="submit" class="cf-btn cf-btn-save">
            <i class="bi bi-check2-circle"></i> {{ $submitLabel }}
        </button>
    </div>
</form>

{{-- Pratinjau gambar sebelum diunggah --}}
<script>
    document.querySelectorAll('input[type="file"][data-preview]').forEach(function (input) {
        input.addEventListener('change', function () {
            var img = document.getElementById(input.dataset.preview);
            if (input.files && input.files[0] && img) {
                img.src = URL.createObjectURL(input.files[0]);
                img.hidden = false;
            }
        });
    });
</script>
