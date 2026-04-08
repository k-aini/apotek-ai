<head>
    @include('includes.main-css')
    <style>
        /* Memberikan efek shadow saat elemen fokus (setelah label diklik) */
        .select2-container--default.select2-container--focus .select2-selection--single,
        .select2-container--default.select2-container--focus .select2-selection--multiple {
            border-color: #2563eb;
            outline: 0;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.5);
            transition: box-shadow 0.2s ease-in-out;
        }

        .clock-info h3 { margin: 0; color: #555; font-size: 1rem; }
        #time-display { font-size: 1rem; font-weight: bold; color: #333; }
        #badge-status {
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            background: #eee;
            color: #666;
        }
        #clock {
            margin: 0 auto;
            width: 250px;
            height: 250px;
            transform: rotate(-90deg); /* Memutar koordinat SVG agar 0 derajat di posisi jam 12 */
        }
        .clock-border { fill: #f0f0f0; stroke: #ddd; stroke-width: 1; }
        .clock-face {
            fill: #fff;
            transition: fill 0.8s cubic-bezier(0.4, 0, 0.2, 1);
        }
        /* State Warna */
        .is-active { fill: #fff9c4; }
        .is-over { fill: #ffebee; }

        .hand {
            stroke: #333;
            stroke-linecap: round;
            transform-origin: 100px 100px;
        }
        .hour-hand { stroke-width: 6px; }
        .min-hand { stroke-width: 4px; stroke: #666; }
        .sec-hand { stroke-width: 2px; stroke: #e74c3c; }

        /* Menetralkan rotasi SVG untuk jarum agar tegak lurus kembali */
        .hands { transform: rotate(90deg); transform-origin: center; }
    </style>
</head>
<x-guest-layout>
    <div class="col-lg-12 w-full p-6" style="align-content: center; height: 100dvh;">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h1 class="h3 fw-semibold">Presensi Kehadiran</h1>
                <p class="fs-6 fw-semibold text-secondary">{{ $rapat->tema }}</p>
            </div>
        </div>
        <div class="row mt-6 justify-center gap-3" id="data-rapat" data-id-booking={{ $rapat->id_booking }} data-tanggal={{ $rapat->tgl }} data-jam-mulai={{ $rapat->jam_mulai }} data-jam-selesai={{ $rapat->jam_selesai }}>
            <div class="card col-lg-6 py-6">
                <form name="form_absensi" id="form_absensi" autocomplete="off" method="POST" action="{{ $url }}">
                    @csrf
                    <div class="col-lg-10" style="margin: 0 auto;">
                        <input id="id_booking" name="id_booking" type="text" value="{{ $rapat->id_booking }}" hidden>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group mb-6">
                                    <label class="form-label" for="tipe_peserta">Tipe Peserta Rapat</label>
                                    <select class="form-select text-sm" name="tipe_peserta" id="tipe_peserta" aria-labelledby="tipe_peserta" onchange="tipePesertaSelected(this.value)" tabindex="1">
                                        <option disabled selected>Pilih Tipe Peserta Rapat</option>
                                        <option value="1">Struktural</option>
                                        <option value="2">Unit</option>
                                        <option value="3">Pihak Luar</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div id="input_group" class="form-group mb-6">
                                    <label class="form-label" for="id_unit">Unit</label>
                                    <select class="form-select text-sm" name="id_unit" id="id_unit" aria-labelledby="id_unit" onchange="groupSelected(this.value)"></select>
                                </div>
                            </div>
                        </div>
                        <div id="input_peserta_rapat" class="form-group mb-6 hidden">
                            <label class="form-label" for="peserta_rapat">Nama Peserta</label>
                            <select class="form-select text-sm" name="peserta_rapat" id="peserta_rapat" aria-labelledby="peserta_rapat"></select>
                        </div>
                        <div id="input_peserta_luar" class="form-group mb-6 hidden">
                            <label class="form-label" for="peserta_luar">Nama Peserta</label>
                            <input class="form-control text-sm" name="peserta_luar" id="peserta_luar" aria-labelledby="peserta_luar"></input>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label" for="signature">Tanda Tangan</label>
                            <canvas id="signature" name="signature" class="w-full border rounded-md" style="touch-action: none; height: 160px; max-width: 380px; cursor: crosshair;"></canvas>
                        </div>
                        <div class="form-group">
                            <button type="button" id="clear" class="btn btn-danger btn-sm" style="margin-inline: 2px;">
                                Hapus
                            </button>
                            <button type="submit" class="btn-submit btn btn-primary btn-sm" style="margin-inline: 2px;">
                                Simpan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="card text-center col-lg-3 py-6">
                <div class="clock-info mb-3">
                    <p id="time-display">00:00:00</p>
                    <span id="badge-status">Menunggu</span>
                </div>
                <svg id="clock" viewBox="0 0 200 200">
                    <circle cx="100" cy="100" r="98" stroke="#ddd" stroke-width="1" fill="#f8f9fa" />
                    <circle cx="100" cy="100" r="92" fill="#ffffff" stroke="#eee" stroke-width="1" id="face" />
                    <path id="event-range" d="" fill="#2196F3" opacity="0.6" stroke="#1976D2" stroke-width="1" />
                    <g id="clock-markers" stroke="#555" stroke-width="3" stroke-linecap="round">
                        <line x1="100" y1="8" x2="100" y2="20" />
                        <line x1="192" y1="100" x2="180" y2="100" />
                        <line x1="100" y1="192" x2="100" y2="180" />
                        <line x1="8" y1="100" x2="20" y2="100" />
                    </g>
                    <g class="hands">
                        <line id="hour" x1="100" y1="100" x2="100" y2="55" class="hand hour-hand" />
                        <line id="minute" x1="100" y1="100" x2="100" y2="35" class="hand min-hand" />
                        <circle cx="100" cy="100" r="4" fill="#333" />
                        <line id="second" x1="100" y1="100" x2="100" y2="25" class="hand sec-hand" />
                    </g>
                </svg>
                <div class="clock-info mt-3">
                    <p class="flex flex-col mb-3">
                        <span class="h6 fw-bold mb-0">{{ $rapat->tgl }}</span>
                        <span>{{ $rapat->jam_mulai }} - {{ $rapat->jam_selesai }}</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    @include('includes.main-js')
    <script src="{{ asset('/js/absen-masuk-tl.js?v=' . time()) }}"></script>
</x-guest-layout>
