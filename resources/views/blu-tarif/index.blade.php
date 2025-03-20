@extends('layouts.app')
@section('title', 'Dashboard Pengujian')
@section('judul_utama', 'Dashboard')
@section('judul_sub', 'Pengujian')
@section('isi')
    <div class="card-body">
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
                columns: [
                    {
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

            // Function to update the order number
            // function updateRowNumbers() {
            //     $("#example89 tbody tr").each(function(index) {
            //         $(this).find("td:eq(0)").text(index + 1);
            //     });
            // }

            // // Event listener for checkbox click
            // $(".indi_chk").on("click", function() {
            //     updateRowNumbers();
            // });

            // // Event listener to update row numbers when the table is filtered, sorted, or echo '<p class="text-break">File LHU :' . $link . '</p></br>';d
            // dataTable.on('draw', function() {
            //     updateRowNumbers();
            // });

            // // Pastikan nomor urut diperbarui ketika tabel pertama kali dimuat
            // updateRowNumbers(); 

        });
    </script>
@endsection
