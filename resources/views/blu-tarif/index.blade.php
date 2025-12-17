@extends('layouts.app')
@section('title', 'Dashboard Pengujian')
@section('judul_utama', 'Dashboard')
@section('judul_sub', 'Pengujian')
@section('isi')
    <div class="card">
        <div class="card-body">
            @if (Session::has('success'))
                <div class='alert alert-info alert-dismissable'>
                    <button type="button" class="close" aria-label="Close" data-dismiss='alert' aria-hidden='true'>
                        <span aria-hidden="true">&times;</span>
                    </button>

                    Import <b>Tarif BLU</b> berhasil!
                </div>
            @endif

            @if (Session::has('error'))
                <div class='alert alert-danger alert-dismissable'>
                    <button type="button" class="close" aria-label="Close" data-dismiss='alert' aria-hidden='true'>
                        <span aria-hidden="true">&times;</span>
                    </button>

                    {{ Session::get('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row">
                <div class="col-md-12">
                    @if(substr(Session::get('_LEVEL_NAME'), 0, 6) == 'Admin_')
                        <button class="btn btn-success float-right" data-toggle="modal" data-target="#import-modal">
                            Import Tarif BLU
                        </button>
                    @endif
                    <button class="btn float-right btn-primary mr-2" onclick="document.location='{{url('/template/contoh_blu.xlsx')}}'" >Download Template</button>
                    <!-- Button trigger modal -->
                    <button type="button" class="btn btn-warning float-right mr-2" data-toggle="modal" data-target="#warningModal">
                        Keterangan
                    </button>

                    <!-- Modal -->
                    <div class="modal fade" id="warningModal" tabindex="-1" role="dialog" aria-labelledby="warningModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="warningModalLabel">Keterangan</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <p>1. Pastikan file yang diupload sesuai dengan template yang telah disediakan.</p>
                                    <p>2. Format file yang diterima adalah .csv, .xlsx, atau .xls.</p>
                                    <p>3. Jika terjadi kesalahan saat import, periksa kembali format dan isi file yang diupload.</p>
                                    <p>4. Hanya bisa mengambil data pada sheet 1</p>
                                    <p>5. Pastikan kolom pertama pada excel (header) mempunyai penamaan yang sama, huruf besar kecil yang sama dan termasuk spesial karakter harus sama</p>
                                    <p>6. Setelah berhasil mengupload, data akan ditampilkan dalam tabel di bawah ini.</p>
                                    <p>7. Jika upload 2 kali file yang sama maka data yang sebelumnya akan terupdate dengan acuan kode level..</p>
                                    <p>8. Jika upload 2 kali file yang sama maka data yang sebelumnya akan terupdate dengan acuan kode level..</p>
                                    <p>
                                        9. <b>Format</b> Kode level :
                                        <ul>
                                            <li>Jika ada 1 kata maka isi uraian.</li>
                                            <li>Jika ada 2 kata maka isi uraian dan judul sesuai dengan data sebelumnya yang 1 kata dibagian uraian.</li>
                                            <li>Jika ada 3 kata maka isi uraian, judul sesuai dengan data sebelumnya yang 1 kata dibagian uraian, dan sub judul sesuai dengan data sebelumnya yang 2 kata dibagian uraian.</li>
                                        </ul>
                                    </p>
                                    <p>
                                        10. <b>Format</b> modul (pastikan isi sesuai dengan format yang ada di bawah ini) :
                                        <ul>
                                            <li>pengujian</li>
                                            <li>kalibrasi</li>
                                            <li>sertifikasi</li>
                                            <li>pelatihan</li>
                                            <li>inspeksi</li>
                                            <li>teknologiproses</li>
                                            <li>konsultasi</li>
                                            <li>lainnya</li>
                                        </ul>
                                    </p>                                    
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal -->
                    <div class="modal fade" id="import-modal" tabindex="-1" aria-labelledby="import-modal-label"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="import-modal-label">Import Tarif BLU</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form action="/import-tarif" method="POST" id="import-form"
                                        enctype="multipart/form-data">
                                        @csrf
                                        <div class="form-group">
                                            <label for="import-file">Import File Tarif BLU</label>
                                            <input type="file" class="form-control-file" id="import-file" name="file"
                                                accept=".csv, .xlsx, .xls">
                                            <span id="import-file-error"></span>
                                        </div>
                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-primary" id="btn-import">Import</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row pt-3">
                <div class="col-md-12">
                    <div class="table-responsive">
                        <table id="blu-table"
                            class="d-style w-100 table text-dark-m1 text-95 border-y-1 brc-black-tp11 collapsed dtr-table">
                            <thead>
                                <tr>
                                    <th style="text-align:center; width:17%">No</th>
                                    <th style="text-align:center; width:17%">Uraian</th>
                                    <th style="text-align:center; width:17%">Alias</th>
                                    <th style="text-align:center; width:17%">Satuan</th>
                                    <th style="text-align:center; width:17%">Jumlah Tarif</th>
                                </tr>
                            </thead>

                            <tbody class="pos-rel">
                            </tbody>

                        </table>

                    </div>

                </div>

            </div>
        </div>
    </div>

    <link href="{{ url('assets/datetimepicker/jquery.datetimepicker.css') }}" rel="stylesheet" type="text/css" />
    <script src="{{ url('assets/datetimepicker/jquery.datetimepicker.js') }}"></script>
    <script type="text/javascript">
        $("#success-alert").hide();

        $(document).ready(function() {
            let dataTable;
            dataTable = $("#blu-table").dataTable({
                Response: true,
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ url('import-tarif/data') }}",
                },
                columns: [{
                        data: null,
                        sortable: false,
                    },
                    {
                        data: 'TURAIAN'
                    },
                    {
                        data: 'ALIAS'
                    },
                    {
                        data: 'SATUAN'
                    },
                    {
                        data: 'JMLTARIF'
                    },
                ],
                "fnRowCallback": function(nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                    $('td:eq(0)', nRow).html(iDisplayIndexFull + 1);
                }
            });

            $('#btn-import').click(function() {
                const fileInput = $('#import-file');
                const file = fileInput[0].files[0];
                const allowedExtensions = ['csv', 'xlsx', 'xls'];

                if (!file) {
                    $('#import-file-error').text('Please select a file to upload.').css('color', 'red');
                    return;
                }

                const fileExtension = file.name.split('.').pop().toLowerCase();
                if (!allowedExtensions.includes(fileExtension)) {
                    $('#import-file-error').text('Invalid file type. Please upload a CSV or Excel file.')
                        .css('color', 'red');
                    return;
                }

                $('#import-file-error').text('');

                const btnImport = $('#btn-import');
                btnImport.prop('disabled', true);
                btnImport.html(
                    '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Importing...'
                );

                $('#import-form').submit();
            });
        });
    </script>
@endsection
