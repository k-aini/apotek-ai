@if ($absensi->count() > 0)
    @php
        $ml = '';
    @endphp
    @foreach ($absensi as $absen)
        @if ($absen->izinkan === null)
            <div class="col-lg-3">
                <a href="javascript:void(0);" class="friends-suggestions-list pb-4">
                    <div class="position-relative shadow p-2 rounded mt-2">
                        <div class="float-left mb-2 mr-2">
                            <img src="{{ asset('assets/user/' . $absen->user->foto) }}" alt="" class="rounded-circle thumb-md">
                        </div>
                        <div class="desc">
                            <h5 class="font-14 mb-1 text-dark">{{ $absen->user->nama }}</h5>
                            <small>Kelas : {{ $absen->user->unit->nama }}</small><br>
                        </div>
                    </div>
                </a>
            </div>
        @endif
    @endforeach
@else
    <a href="javascript:void(0);" class="btn btn-danger btn-block waves-effect waves-light">Tidak Ada Data</a>
@endif