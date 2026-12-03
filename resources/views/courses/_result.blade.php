{{-- HASIL KURSUS --}}
<div id="course-results">

    <div class="card shadow-sm">

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-striped table-hover align-middle mb-0">

                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Biaya</th>
                            <th>Kuota</th>
                            <th>Mulai</th>
                            <th>Status</th>
                            <th style="min-width: 210px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($courses as $course)

                            <tr>

                                <td>{{ $course->code }}</td>

                                <td>{{ $course->name }}</td>

                                <td>
                                    Rp {{ number_format($course->fee, 0, ',', '.') }}
                                </td>

                                <td>{{ $course->quota }}</td>

                                <td>
                                    {{ $course->start_date?->format('d/m/Y') }}
                                </td>

                                <td>

                                    @if ($course->status === 'open')

                                        <span class="badge bg-success">
                                            Open
                                        </span>

                                    @elseif ($course->status === 'closed')

                                        <span class="badge bg-danger">
                                            Closed
                                        </span>

                                    @else

                                        <span class="badge bg-secondary">
                                            Draft
                                        </span>

                                    @endif

                                </td>

                                {{-- TOMBOL AKSI --}}
                                <td>

                                    <div class="d-flex gap-2 flex-wrap">

                                        <a href="{{ route('courses.show', $course) }}"
                                           class="btn btn-sm btn-primary">
                                            Detail
                                        </a>

                                        @auth
                                            {{-- EDIT: admin dan operator --}}
                                            @if (in_array(auth()->user()->role, ['admin', 'operator']))
                                                <a href="{{ route('courses.edit', $course) }}"
                                                   class="btn btn-sm btn-warning">
                                                    Edit
                                                </a>
                                            @endif

                                            {{-- HAPUS: hanya admin --}}
                                            @if (auth()->user()->role === 'admin')
                                                <form method="POST"
                                                      action="{{ route('courses.destroy', $course) }}"
                                                      onsubmit="return confirm('Apakah kamu yakin ingin menghapus kursus ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="btn btn-sm btn-danger">
                                                        Hapus
                                                    </button>

                                                </form>
                                            @endif
                                        @endauth

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7"
                                    class="text-center text-muted py-4">

                                    @if ($search !== '' || $status !== '')
                                        Tidak ada kursus yang sesuai pencarian/filter.
                                    @else
                                        Belum ada data kursus.
                                    @endif

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    {{-- INFORMASI DATA DAN PAGINATION --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3">

        <small class="text-muted">

            @if ($courses->total() > 0)

                Menampilkan
                {{ $courses->firstItem() }} -
                {{ $courses->lastItem() }}
                dari {{ $courses->total() }} kursus

            @else

                0 kursus

            @endif

        </small>

        <div>
            {{ $courses->links('pagination::bootstrap-5') }}
        </div>

    </div>

</div>