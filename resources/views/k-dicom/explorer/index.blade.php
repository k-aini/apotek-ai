@extends('layouts.main')

@push('style-default')
<link rel="stylesheet" type="text/css" href="{{ asset('/theme/cuba/assets/css/vendors/datatables.css') }}">
@endpush

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="ml-1 mb-4">
                    <button class="btn btn-pill btn-outline-info" data-bs-toggle="modal" data-title="Cetak Data ERM" data-post-id="" data-action-url="explorer/listPasien" data-bs-target="#form-modal">
                        Cetak Data
                    </button>
                    <button class="btn btn-pill btn-outline-light btn-refresh">Refresh</button>
                    <button class="btn btn-pill btn-outline-success" data-bs-toggle="modal" data-title="Cetak Data Billing" data-post-id="" data-action-url="explorer/cetakBill" data-bs-target="#form-modal">
                        Cetak Data Billing
                    </button>
                    <form name="form_listpasienpasien" id="form_listpasienpasien" autocomplete="off" target="_blank" method="GET" action="{{$url}}">
                        @csrf
                        <input type="hidden" id="idRad" name="idRad">
                        <button type="submit" hidden id="printqr" class="btn btn-danger btn-print">Cetak</button>
                    </form>
                </div>
                <div class="table-responsive">
                    <table id="tableMain" class="display">
                        <thead>
                            <tr>
                                <th>Patient Birth Date</th>
                                <th>Patient Name</th>
                                <th>Patient ID</th>
                                <th>Study Description</th>
                                <th>Study Date</th>
                                <th>Radiolog</th>
                                <th>Modalities in Study</th>
                                <th>Accession Number</th>
                                <th># Series</th>
                                <th style="width: 150px;text-align: center;">Action</th>
                                <th style="width: 80px;text-align: center;">Cetak</th>
                                <th style="display:none;">Series Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $study)
                            <tr>
                                <td>
                                    @if($study['study']['PatientMainDicomTags']['PatientBirthDate'] === '')
                                    -
                                    @else
                                    {{ \Carbon\Carbon::parse($study['study']['PatientMainDicomTags']['PatientBirthDate'])->format('Y-m-d') }}
                                    @endif
                                </td>
                                @php
                                $patientName = $study['study']['PatientMainDicomTags']['PatientName'];
                                $cleanedName = preg_replace('/[^a-zA-Z]/', ' ', $patientName);
                                $cleanedName = preg_replace('/\s+/', ' ', $cleanedName);
                                $cleanedName = trim($cleanedName);
                                @endphp

                                <td>{{ $cleanedName }}</td>
                                <td>{{ $study['study']['PatientMainDicomTags']['PatientID'] }}</td>
                                <td>
                                    @if(isset($study['study']['MainDicomTags']['StudyDescription']))
                                        {{ $study['study']['MainDicomTags']['StudyDescription'] }}
                                    @else
                                        @if(isset($study['series'][0]['MainDicomTags']['Manufacturer']))
                                            {{ $study['series'][0]['MainDicomTags']['Manufacturer'] }}
                                        @else
                                            -
                                        @endif
                                    @endif
                                </td>
                                <td>{{ \Carbon\Carbon::parse($study['study']['MainDicomTags']['StudyDate'])->format('Y-m-d') }}</td>
                                @php
                                    $isDPJP = $dataexist->contains('idStuBaca', $study['study']['ID']);
                                    $dpjp = '-';
                                    if ($isDPJP) {
                                        $readData = $dataexist->where('idStuBaca', $study['study']['ID'])->first();
                                        $dpjp = $readData->readed_by;
                                    }
                                @endphp
                                <td>{{ $dpjp }}</td>
                                <td>
                                    @if(isset($study['series'][0]['MainDicomTags']['Modality']))
                                        {{ $study['series'][0]['MainDicomTags']['Modality'] }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $study['study']['MainDicomTags']['AccessionNumber'] }}</td>
                                <td>{{ count($study['series']) }}</td>
                                <td>
                                    @php
                                    $btn = '<center>' .
                                        '<div class="btn-group btn-group-sm" role="group" aria-label="Button Group">' .
                                        '<button class="btn btn-success btn-sm"' .
                                        ' data-bs-toggle="modal"' .
                                        ' data-title="BACA HASIL ALAT"' .
                                        ' data-post-id="' . $study['study']['ID'] . '"' .
                                        ' data-action-url="explorer/formDetail"' .
                                        ' data-bs-target="#form-modal">' .
                                        '<i class="icofont icofont-ui-check"></i>' .
                                        '</button>' .
                                        '</div>' .
                                        '</center>';
                        
                                    $isRead = $dataexist->contains('idStuBaca', $study['study']['ID']);
                                    $allSeriesRead = true;
                        
                                    if ($isRead) {
                                        $readData = $dataexist->where('idStuBaca', $study['study']['ID'])->first();
                        
                                        // Check if all series are read
                                        foreach ($study['series'] as $series) {
                                            if (!$dataexist->contains('idSerBaca', $series['ID'])) {
                                                $allSeriesRead = false;
                                                break;
                                            }
                                        }
                        
                                        if ($allSeriesRead) {
                                            $btn = 'All series readed. ';
                                        } else {
                                            $btn = 'There still another series wait to read. ';
                                        }
                        
                                        $btn .= '<a href="#" data-bs-toggle="modal" data-title="BACA HASIL ALAT" data-post-id="' . $study['study']['ID'] . '" data-action-url="explorer/formDetail" data-bs-target="#form-modal">';
                                        $btn .= 'Show</a>';
                                    }
                        
                                    echo $btn;
                                    @endphp
                                </td>
                                <td>
                                    @php
                                    $cetak = '-';
                    
                                    $isRead = $dataexist->contains('idStuBaca', $study['study']['ID']);
                    
                                    if ($isRead) {
                                        $readData = $dataexist->where('idStuBaca', $study['study']['ID'])->first();
                                        $cetak = '<button class="btn btn-pill btn-secondary" data-bs-toggle="modal" data-title="Cetak Per Series" data-post-id="'.$study['study']['ID'].'" data-action-url="explorer/cetakPerSeries" data-bs-target="#form-modal">
                                                        <i class="icon-printer">CETAK</i>
                                                   </button>';
                                    }
                                    echo $cetak;
                                    @endphp
                                </td>
                                <td style="display:none;">{{ $study['study']['MainDicomTags']['StudyTime'] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script-default')
<script src="{{ asset('/theme/cuba/assets/js/datatable/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{  asset('/js/explorer.js') }}"></script>
<script src="https://cdn.ckeditor.com/4.16.1/standard/ckeditor.js"></script>
@endpush