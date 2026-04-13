@extends('layouts/app')
@section('title','Data Aplikasi')
@section('judul_utama','Data')
@section('judul_sub','Aplikasi')
@section('isi')
<style>
    tr.group,
    tr.group:hover {
        background-color: #ddd !important;
    }

    .dataTables_processing {
        background: rgba(0, 0, 0, 0.7) !important;
        border-radius: 5px;
    }

    .dataTables_processing div {
        color: white !important;
    }

    .filter-section {
        background-color: #f8f9fa;
        padding: 20px;
        border-radius: 5px;
        margin-bottom: 20px;
    }

    .filter-section .form-group {
        margin-bottom: 15px;
    }

    .filter-section label {
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
    }

    .action-section {
        background-color: #fff;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        border: 1px solid #dee2e6;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .selected-count {
        font-weight: 600;
        color: #333;
    }

    .action-buttons {
        display: flex;
        gap: 10px;
    }

    tr.selected {
        background-color: #e7f3ff !important;
    }

    .checkbox-custom {
        cursor: pointer;
        width: 18px;
        height: 18px;
    }

    .table-scroll-container {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .table-scroll-container table {
        min-width: 1200px;
    }

    /* Progress modal styling */
    .progress-modal .modal-body {
        text-align: center;
        padding: 30px;
    }

    .progress-info {
        font-size: 24px;
        font-weight: 600;
        margin-bottom: 20px;
        color: #333;
    }

    .progress-bar-container {
        margin: 20px 0;
    }

    .progress-details {
        margin-top: 20px;
        font-size: 14px;
        color: #666;
    }

    .sending-item {
        padding: 10px;
        margin: 5px 0;
        border-radius: 4px;
        background-color: #f8f9fa;
        border-left: 3px solid #007bff;
    }

    .sending-item.success {
        border-left-color: #28a745;
        background-color: #f0f5f1;
    }

    .sending-item.error {
        border-left-color: #dc3545;
        background-color: #f8f1f1;
    }

    /* Card scroll styling */
    .card {
        overflow: visible;
        margin-right: 70px;
    }

    .card-body {
        padding: 0;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    #showtable {
        padding: 15px !important;
    }

    /* Scrollbar styling */
    .card-body::-webkit-scrollbar,
    .table-scroll-container::-webkit-scrollbar {
        height: 8px;
    }

    .card-body::-webkit-scrollbar-track,
    .table-scroll-container::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }

    .card-body::-webkit-scrollbar-thumb,
    .table-scroll-container::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 4px;
    }

    .card-body::-webkit-scrollbar-thumb:hover,
    .table-scroll-container::-webkit-scrollbar-thumb:hover {
        background: #555;
    }
</style>

<div class="card">
    <div class="card-header">
        <h5 class="card-title">Data Aplikasi Layanan</h5>
    </div>

    <!-- Filter Section -->
    <div class="filter-section">
        <h6 style="margin-bottom: 15px; color: #333;">Filter Data</h6>
        <div class="row">
            <div class="col-md-2">
                <div class="form-group">
                    <label for="filter_jenis_isi">Jenis Isi</label>
                    <select id="filter_jenis_isi" class="form-control" style="width: 100%;">
                        <option value="">-- Pilih Jenis Isi --</option>
                        <option value="transaksi">Transaksi</option>
                        <option value="api">API</option>
                        <option value="upload">Upload Excel</option>
                    </select>
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <label for="filter_satker">Satuan Kerja</label>
                    <select id="filter_satker" class="form-control" style="width: 100%;">
                        <option value="">-- Pilih Satuan Kerja --</option>
                    </select>
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <label for="filter_jenis_pengujian">Jenis Uji</label>
                    <select id="filter_jenis_pengujian" class="form-control" style="width: 100%;">
                        <option value="">-- Pilih Jenis Uji --</option>
                    </select>
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <label for="filter_date_column">Pilihan Tanggal</label>
                    <select id="filter_date_column" class="form-control" style="width: 100%;">
                        <option value="tanggal">Tanggal</option>
                        <option value="tanggal_bayar">Tanggal Bayar</option>
                        <option value="selesai">Tgl Selesai</option>
                        <option value="order">Tgl Order</option>
                        <option value="pengesahan">Tgl Pengesahan</option>
                    </select>
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <label for="filter_date_from">Tanggal Dari</label>
                    <input type="date" id="filter_date_from" class="form-control">
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group">
                    <label for="filter_date_to">Tanggal Sampai</label>
                    <input type="date" id="filter_date_to" class="form-control">
                </div>
            </div>
        </div>
        <div class="row" style="margin-top: 5px;">
            <div class="col-md-12" style="text-align: right;">
                <button id="btn_filter" class="btn btn-primary btn-sm" style="margin-right: 5px;">
                    <i class="fa fa-filter"></i> Filter
                </button>
                <button id="btn_reset" class="btn btn-secondary btn-sm">
                    <i class="fa fa-refresh"></i> Reset
                </button>
            </div>
        </div>
    </div>

    <!-- Action Section -->
    <div class="action-section">
        <div class="selected-count">
            Terpilih: <span id="selected_count">0</span> / 100 data
        </div>
        <div class="action-buttons">
            <button id="btn_send_api" class="btn btn-success btn-sm" disabled>
                <i class="fa fa-send"></i> Kirim ke API (<span id="count_selected">0</span>)
            </button>
            <button id="btn_clear_selection" class="btn btn-warning btn-sm" disabled>
                <i class="fa fa-times"></i> Batal Pilihan
            </button>
        </div>
    </div>

    <div class="card-body" id="showtable">
        <div class="table-scroll-container">
            <div class="table-responsive">
                <table id="tblDataAplikasi" class="d-style w-100 p-3 table text-dark-m1 text-95 border-y-1 brc-black-tp11" style="min-width: 2500px;">
                    <thead>
                        <tr>
                            <th style="text-align:center; width:2%;">
                                <input type="checkbox" id="chk_all" class="checkbox-custom" title="Select All">
                            </th>
                            <th style="text-align:center; width:3%;">Status</th>
                            <th style="text-align:center; width:4%">No.</th>
                            <th style="text-align:center; width:10%;">Satuan Kerja</th>
                            <th style="text-align:center; width:10%;">No. Order</th>
                            <th style="text-align:center; width:10%;">Jenis Pelayanan</th>
                            <th style="text-align:center; width:8%;">Jenis Sertifikasi</th>
                            <th style="text-align:center; width:8%;">Jenis Verifikasi</th>
                            <th style="text-align:center; width:10%;">Tgl Order</th>
                            <th style="text-align:center; width:10%;">Tgl Selesai</th>
                            <th style="text-align:center; width:10%;">Keterangan Layanan</th>
                            <th style="text-align:center; width:10%;">Uraian Layanan</th>
                            <th style="text-align:center; width:10%;">Total Bayar</th>
                            <th style="text-align:center; width:8%;">Jumlah Sample</th>
                            <th style="text-align:center; width:10%;">Satuan Uraian</th>
                            <th style="text-align:center; width:10%;">Tgl Bayar</th>
                            <th style="text-align:center; width:10%;">Tgl Pengesahan</th>
                            <th style="text-align:center; width:10%;">Kode Pelanggan</th>
                            <th style="text-align:center; width:10%;">Nama Perusahaan</th>
                            <th style="text-align:center; width:10%;">Jenis Industri</th>
                            <th style="text-align:center; width:8%;">Kode Provinsi</th>
                            <th style="text-align:center; width:10%;">Provinsi</th>
                            <th style="text-align:center; width:8%;">Kode Kabupaten</th>
                            <th style="text-align:center; width:10%;">Kabupaten</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Progress -->
<div class="modal fade progress-modal" id="modalProgress" tabindex="-1" role="dialog" aria-labelledby="modalProgressLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header" style="border-bottom: 1px solid #dee2e6;">
                <h5 class="modal-title" id="modalProgressLabel">Mengirim Data ke API</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="progress-info">
                    Terkirim: <span id="progress_current">0</span> dari <span id="progress_total">0</span>
                </div>
                
                <div class="progress-bar-container">
                    <div class="progress" style="height: 25px;">
                        <div id="progressBar" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" 
                             aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%;">
                            <span id="progressPercent">0%</span>
                        </div>
                    </div>
                </div>

                <div class="progress-details">
                    <div style="max-height: 300px; overflow-y: auto; border: 1px solid #dee2e6; border-radius: 4px; padding: 10px;">
                        <div id="progressItems"></div>
                    </div>
                </div>

                <div style="margin-top: 15px; padding: 10px; background-color: #f8f9fa; border-radius: 4px;">
                    <small id="progressStatus" style="color: #666;">Memproses...</small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){
    var table = null;
    var selectedRows = {};

    // Load satuan kerja
    function loadSatkerOptions() {
        $.ajax({
            url: "{{ url('api/get-satker') }}",
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                var $select = $('#filter_satker');
                $select.empty();
                $select.append('<option value="">-- Pilih Satuan Kerja --</option>');
                $.each(data, function(index, item) {
                    $select.append('<option value="' + item.id_satker + '">' + item.nama_satker + '</option>');
                });
            }
        });
    }

    // Load jenis pengujian
    function loadJenisPengujianOptions() {
        $.ajax({
            url: "{{ url('api/get-jenis-pengujian') }}",
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                var $select = $('#filter_jenis_pengujian');
                $select.empty();
                $select.append('<option value="">-- Pilih Jenis Uji --</option>');
                $.each(data, function(index, item) {
                    $select.append('<option value="' + item.kode_uji + '">' + item.jns_pengujian + '</option>');
                });
            }
        });
    }

    // Initialize DataTable with server-side processing
    function initTable() {
        if (table) {
            table.destroy();
        }

        table = $('#tblDataAplikasi').DataTable({
            serverSide: true,
            processing: true,
            deferLoading: 0,
            ajax: {
                url: "{{ url('data-aplikasi-ajax') }}",
                type: 'POST',
                data: function(d) {
                    d._token = "{{ csrf_token() }}";
                    // Use saved filters from localStorage if available, otherwise use input values
                    var savedFilters = loadFiltersFromLocalStorage();
                    if (savedFilters && (savedFilters.satker || savedFilters.jenis_pengujian || savedFilters.jenis_isi || savedFilters.date_from || savedFilters.date_to)) {
                        d.filter_satker = savedFilters.satker || '';
                        d.filter_jenis_pengujian = savedFilters.jenis_pengujian || '';
                        d.filter_jenis_isi = savedFilters.jenis_isi || '';
                        d.filter_date_column = savedFilters.date_column || $('#filter_date_column').val();
                        d.filter_date_from = savedFilters.date_from || $('#filter_date_from').val();
                        d.filter_date_to = savedFilters.date_to || $('#filter_date_to').val();
                    } else {
                        d.filter_satker = $('#filter_satker').val();
                        d.filter_jenis_pengujian = $('#filter_jenis_pengujian').val();
                        d.filter_jenis_isi = $('#filter_jenis_isi').val();
                        d.filter_date_column = $('#filter_date_column').val();
                        d.filter_date_from = $('#filter_date_from').val();
                        d.filter_date_to = $('#filter_date_to').val();
                    }
                },
                dataSrc: 'data'
            },
            columns: [
                {
                    data: null,
                    sortable: false,
                    render: function (data, type, row, meta) {
                        var rowId = 'row_' + row.no_order;
                        return '<input type="checkbox" class="row-checkbox checkbox-custom" data-id="' + rowId + '">';
                    }
                },
                {
                    data: 'status_dashboard',
                    sortable: false,
                    render: function (data, type, row, meta) {
                        if (data == 1) {
                            return '<i class="fa fa-check-circle" style="color: #28a745; font-size: 18px;" title="Data sudah dikirim ke API"></i>';
                        }
                        return '';
                    }
                },
                {
                    data: null,
                    sortable: false,
                    render: function (data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {
                    data: 'nama_satker',
                    name: 'nama_satker'
                },
                {
                    data: 'no_order',
                    name: 'no_order'
                },
                {
                    data: 'jenis_pelayanan',
                    name: 'jenis_pelayanan'
                },
                {
                    data: 'jenis_sertifikasi',
                    name: 'jenis_sertifikasi'
                },
                {
                    data: 'jenis_verifikasi',
                    name: 'jenis_verifikasi'
                },
                {
                    data: 'tgl_order',
                    name: 'tgl_order',
                    render: function(data) {
                        if (!data) return '';
                        return new Date(data).toLocaleDateString('id-ID', {
                            year: 'numeric',
                            month: '2-digit',
                            day: '2-digit'
                        });
                    }
                },
                {
                    data: 'tgl_selesai',
                    name: 'tgl_selesai',
                    render: function(data) {
                        if (!data) return '';
                        return new Date(data).toLocaleDateString('id-ID', {
                            year: 'numeric',
                            month: '2-digit',
                            day: '2-digit'
                        });
                    }
                },
                {
                    data: 'keterangan_layanan',
                    name: 'keterangan_layanan'
                },
                {
                    data: 'uraian_layanan',
                    name: 'uraian_layanan'
                },
                {
                    data: 'total_bayar',
                    name: 'total_bayar',
                    render: function(data) {
                        if (!data) return '0';
                        return parseFloat(data).toLocaleString('id-ID', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });
                    }
                },
                {
                    data: 'jumlah_sample',
                    name: 'jumlah_sample'
                },
                {
                    data: 'satuan_uraian_layanan',
                    name: 'satuan_uraian_layanan'
                },
                {
                    data: 'tanggal_bayar',
                    name: 'tanggal_bayar',
                    render: function(data) {
                        if (!data) return '';
                        return new Date(data).toLocaleDateString('id-ID', {
                            year: 'numeric',
                            month: '2-digit',
                            day: '2-digit'
                        });
                    }
                },
                {
                    data: 'tanggal_pengesahan',
                    name: 'tanggal_pengesahan',
                    render: function(data) {
                        if (!data) return '';
                        return new Date(data).toLocaleDateString('id-ID', {
                            year: 'numeric',
                            month: '2-digit',
                            day: '2-digit'
                        });
                    }
                },
                {
                    data: 'kode_pelanggan',
                    name: 'kode_pelanggan'
                },
                {
                    data: 'nama_perusahaan',
                    name: 'nama_perusahaan'
                },
                {
                    data: 'jenis_industri',
                    name: 'jenis_industri'
                },
                {
                    data: 'kode_provinsi',
                    name: 'kode_provinsi'
                },
                {
                    data: 'nama_provinsi',
                    name: 'nama_provinsi'
                },
                {
                    data: 'kode_kabupaten',
                    name: 'kode_kabupaten'
                },
                {
                    data: 'nama_kabupaten',
                    name: 'nama_kabupaten'
                },
                {
                    data: 'id_satker',
                    name: 'id_satker'
                }
            ],
            columnDefs: [
                {
                    targets: -8, // Kode Pelanggan
                    visible: false, // Hide from display but keep in data
                    responsivePriority: 10000 // Exclude from responsive
                },
                {
                    targets: -1, // Last column (id_satker)
                    visible: false, // Hide from display but keep in data
                    responsivePriority: 10001 // Exclude from responsive
                }
            ],
            // order: [[5, 'desc']],
            displayLength: 10,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            language: {
                "sProcessing": "Sedang memproses...",
                "sLengthMenu": "Tampilkan _MENU_ entri",
                "sZeroRecords": "Tidak ada entri yang cocok ditemukan",
                "sInfo": "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                "sInfoEmpty": "Menampilkan 0 sampai 0 dari 0 entri",
                "sInfoFiltered": "(disaring dari _MAX_ entri keseluruhan)",
                "sInfoPostFix": "",
                "sSearch": "Cari:",
                "sUrl": "",
                "oPaginate": {
                    "sFirst": "Pertama",
                    "sPrevious": "Sebelumnya",
                    "sNext": "Selanjutnya",
                    "sLast": "Terakhir"
                }
            },
            responsive: false,
            scrollX: true,
            autoWidth: false,
            drawCallback: function() {
                // Attach checkbox handlers after table redraw
                attachCheckboxHandlers();
                // Restore checked state
                restoreCheckboxState();
            }
        });
    }

    // Attach checkbox event handlers
    function attachCheckboxHandlers() {
        $(document).off('change', '.row-checkbox');
        $(document).on('change', '.row-checkbox', function() {
            var rowId = $(this).data('id');
            if ($(this).is(':checked')) {
                // Check if selection would exceed 100
                var currentCount = Object.keys(selectedRows).length;
                if (currentCount >= 100) {
                    $(this).prop('checked', false);
                    alert('Maksimal 100 data dapat dipilih!');
                    return false;
                }
                selectedRows[rowId] = true;
                $(this).closest('tr').addClass('selected');
            } else {
                delete selectedRows[rowId];
                $(this).closest('tr').removeClass('selected');
            }
            updateSelectedCount();
            updateSelectAllCheckbox();
        });

        // Select all checkbox
        $(document).off('change', '#chk_all');
        $(document).on('change', '#chk_all', function() {
            var isChecked = $(this).is(':checked');
            if (isChecked) {
                var availableCheckboxes = $('#tblDataAplikasi tbody tr').find('.row-checkbox').length;
                
                if (availableCheckboxes > 100) {
                    alert('Hanya dapat memilih maksimal 100 data!');
                    $(this).prop('checked', false);
                    return false;
                }
            }
            
            $('#tblDataAplikasi tbody tr').each(function() {
                var $checkbox = $(this).find('.row-checkbox');
                var rowId = $checkbox.data('id');
                $checkbox.prop('checked', isChecked);
                if (isChecked) {
                    selectedRows[rowId] = true;
                    $(this).addClass('selected');
                } else {
                    delete selectedRows[rowId];
                    $(this).removeClass('selected');
                }
            });
            updateSelectedCount();
        });
    }

    // Restore checkbox state after redraw
    function restoreCheckboxState() {
        $.each(selectedRows, function(rowId, value) {
            $('[data-id="' + rowId + '"]').prop('checked', true).closest('tr').addClass('selected');
        });
    }

    // Update selected count
    function updateSelectedCount() {
        var count = Object.keys(selectedRows).length;
        $('#selected_count').text(count);
        $('#count_selected').text(count);
        $('#btn_send_api').prop('disabled', count === 0);
        $('#btn_clear_selection').prop('disabled', count === 0);
    }

    // Update select all checkbox based on individual checkboxes
    function updateSelectAllCheckbox() {
        var totalRows = $('#tblDataAplikasi tbody tr').length;
        var checkedRows = $('#tblDataAplikasi tbody tr').find('.row-checkbox:checked').length;
        $('#chk_all').prop('checked', totalRows > 0 && totalRows === checkedRows);
    }

    // Send to API (one by one with progress)
    $('#btn_send_api').on('click', function() {
        // Check minimum requirement
        var selectedCount = Object.keys(selectedRows).length;
        if (selectedCount === 0) {
            alert('Minimal 1 data harus dipilih!');
            return;
        }
        
        if (selectedCount > 100) {
            alert('Maksimal 100 data dapat dipilih!');
            return;
        }

        // Get selected row data
        var selectedData = [];
        $('#tblDataAplikasi tbody tr').each(function() {
            var $checkbox = $(this).find('.row-checkbox');
            if ($checkbox.is(':checked')) {
                var row = table.row($(this)).data();
                selectedData.push(row);
            }
        });

        if (selectedData.length === 0) {
            alert('Tidak ada data terpilih!');
            return;
        }

        // Show progress modal
        showProgressModal(selectedData);
    });

    // Show progress modal and send data one by one
    function showProgressModal(dataArray) {
        var total = dataArray.length;
        var current = 0;
        var successCount = 0;
        var errorCount = 0;

        // Initialize modal
        $('#progress_total').text(total);
        $('#progress_current').text(0);
        $('#progressPercent').text('0%');
        $('#progressBar').css('width', '0%').attr('aria-valuenow', 0);
        $('#progressItems').empty();
        $('#progressStatus').text('Memproses...');

        $('#modalProgress').modal('show');

        // Send data one by one
        function sendNextData() {
            if (current >= total) {
                // All done
                $('#progressStatus').html('<strong style="color: #28a745;">✓ Selesai!</strong> ' + successCount + ' berhasil, ' + errorCount + ' gagal.');
                setTimeout(function() {
                    // $('#modalProgress').modal('hide');
                    if (errorCount === 0) {
                        alert('Semua data berhasil dikirim!');
                        selectedRows = {};
                        updateSelectedCount();
                        table.draw();
                    } else {
                        alert(successCount + ' data berhasil dikirim, ' + errorCount + ' data gagal.');
                    }
                }, 1500);
                return;
            }

            var item = dataArray[current];
            var itemName = item.no_order || 'Data ' + (current + 1);

            // Add item to progress list
            var itemHtml = '<div class="sending-item" id="item_' + current + '">' +
                '<div style="display: flex; justify-content: space-between; align-items: center;">' +
                '  <span>' + (current + 1) + '. ' + itemName + '</span>' +
                '  <span id="item_status_' + current + '" class="spinner-border spinner-border-sm text-primary" style="width: 20px; height: 20px;"></span>' +
                '</div>' +
                '</div>';
            $('#progressItems').append(itemHtml);

            // Send this item
            $.ajax({
                url: "{{ url('data-aplikasi/send-to-api') }}",
                type: 'POST',
                dataType: 'json',
                contentType: 'application/json',
                data: JSON.stringify({
                    _token: "{{ csrf_token() }}",
                    data: [item]
                }),
                timeout: 30000,
                success: function(response) {
                    successCount++;
                    updateItemStatus(current, true, 'Terkirim');
                    current++;
                    
                    // Update progress
                    updateProgress(current, total, successCount, errorCount);
                    
                    // Send next
                    setTimeout(sendNextData, 300);
                },
                error: function(xhr, status, error) {
                    errorCount++;
                    var errMsg = 'Error';
                    try {
                        var resp = JSON.parse(xhr.responseText);
                        if (resp.errors && typeof resp.errors === 'object') {
                            // Parse validation errors detail
                            var errList = [];
                            $.each(resp.errors, function(field, messages) {
                                // Hapus prefix index (e.g. "0.tanggal_bayar" -> "tanggal_bayar")
                                var cleanField = field.replace(/^\d+\./, '');
                                // Capitalize dan ganti underscore
                                var readableField = cleanField.replace(/_/g, ' ').replace(/\b\w/g, function(l){ return l.toUpperCase(); });
                                if (Array.isArray(messages)) {
                                    messages.forEach(function(msg) {
                                        var readableMsg = msg.replace('validation.', '');
                                        errList.push(readableField + ' ' + readableMsg);
                                    });
                                }
                            });
                            errMsg = errList.join(', ');
                        } else {
                            errMsg = resp.message || error;
                        }
                    } catch(e) {
                        errMsg = error || 'Gagal mengirim';
                    }
                    updateItemStatus(current, false, errMsg);
                    current++;
                    
                    // Update progress
                    updateProgress(current, total, successCount, errorCount);
                    
                    // Send next
                    setTimeout(sendNextData, 300);
                }
            });
        }

        // Start sending
        sendNextData();
    }

    // Update item status in progress list
    function updateItemStatus(index, isSuccess, message) {
        var $item = $('#item_' + index);
        var $status = $('#item_status_' + index);

        if (isSuccess) {
            $item.addClass('success');
            $status.replaceWith('<span style="color: #28a745; font-weight: bold;">✓</span>');
        } else {
            $item.addClass('error');
            $status.replaceWith('<span style="color: #dc3545; font-weight: bold;">✗ ' + message + '</span>');
        }
    }

    // Update progress bar
    function updateProgress(current, total, successCount, errorCount) {
        var percent = Math.round((current / total) * 100);
        
        $('#progress_current').text(current);
        $('#progressPercent').text(percent + '%');
        $('#progressBar').css('width', percent + '%').attr('aria-valuenow', percent);
        
        var statusText = current + ' dari ' + total + ' diproses';
        if (current === total) {
            statusText += ' - Selesai!';
        }
        // $('#progressStatus').text(statusText);
    }

    // Clear selection
    $('#btn_clear_selection').on('click', function() {
        selectedRows = {};
        $('#chk_all').prop('checked', false);
        $('#tblDataAplikasi tbody tr').removeClass('selected').find('.row-checkbox').prop('checked', false);
        updateSelectedCount();
    });

    // Button Filter
    $('#btn_filter').on('click', function() {
        // Save current filter values to localStorage
        saveFiltersToLocalStorage();
        selectedRows = {};
        updateSelectedCount();
        table.draw();
    });

    // Button Reset
    $('#btn_reset').on('click', function() {
        $('#filter_satker').val('');
        $('#filter_jenis_pengujian').val('');
        $('#filter_jenis_isi').val('');
        $('#filter_date_column').val('tanggal');
        $('#filter_date_from').val('');
        $('#filter_date_to').val('');
        // Clear localStorage
        localStorage.removeItem('dataAplikasiFilters');
        selectedRows = {};
        updateSelectedCount();
        table.draw();
    });

    // Enter key on filter fields
    $('#filter_satker, #filter_jenis_pengujian, #filter_jenis_isi, #filter_date_column, #filter_date_from, #filter_date_to').on('keypress', function(e) {
        if (e.which === 13) {
            table.draw();
        }
    });

    // Save filters to localStorage
    function saveFiltersToLocalStorage() {
        var filters = {
            satker: $('#filter_satker').val(),
            jenis_pengujian: $('#filter_jenis_pengujian').val(),
            jenis_isi: $('#filter_jenis_isi').val(),
            date_column: $('#filter_date_column').val(),
            date_from: $('#filter_date_from').val(),
            date_to: $('#filter_date_to').val()
        };
        localStorage.setItem('dataAplikasiFilters', JSON.stringify(filters));
    }

    // Load filters from localStorage
    function loadFiltersFromLocalStorage() {
        var savedFilters = localStorage.getItem('dataAplikasiFilters');
        if (savedFilters) {
            try {
                var filters = JSON.parse(savedFilters);
                return filters;
            } catch(e) {
                return null;
            }
        }
        return null;
    }

    // Set default date filter to current month (01 until today) or restore from localStorage
    function setDefaultDateFilter() {
        var today = new Date();
        var year = today.getFullYear();
        var month = String(today.getMonth() + 1).padStart(2, '0');
        var day = String(today.getDate()).padStart(2, '0');
        
        var dateFrom = year + '-' + month + '-01';
        var dateTo = year + '-' + month + '-' + day;
        
        // Check localStorage for saved dates
        var savedFilters = loadFiltersFromLocalStorage();
        if (savedFilters && (savedFilters.date_from || savedFilters.date_to)) {
            dateFrom = savedFilters.date_from || dateFrom;
            dateTo = savedFilters.date_to || dateTo;
        }
        
        $('#filter_date_from').val(dateFrom);
        $('#filter_date_to').val(dateTo);
    }

    // Restore all filter values from localStorage
    function restoreFiltersFromLocalStorage() {
        var savedFilters = loadFiltersFromLocalStorage();
        if (savedFilters) {
            if (savedFilters.satker) {
                $('#filter_satker').val(savedFilters.satker);
            }
            if (savedFilters.jenis_pengujian) {
                $('#filter_jenis_pengujian').val(savedFilters.jenis_pengujian);
            }
            if (savedFilters.jenis_isi) {
                $('#filter_jenis_isi').val(savedFilters.jenis_isi);
            }
            if (savedFilters.date_column) {
                $('#filter_date_column').val(savedFilters.date_column);
            }
            if (savedFilters.date_from) {
                $('#filter_date_from').val(savedFilters.date_from);
            }
            if (savedFilters.date_to) {
                $('#filter_date_to').val(savedFilters.date_to);
            }
        }
    }

    // Load options and initialize table
    setDefaultDateFilter();
    loadSatkerOptions();
    loadJenisPengujianOptions();
    
    // Initialize table first (without loading data)
    initTable();
    
    // Restore saved filters after dropdowns are loaded
    setTimeout(function() {
        restoreFiltersFromLocalStorage();
        
        var savedFilters = loadFiltersFromLocalStorage();
        if (savedFilters && (savedFilters.satker || savedFilters.jenis_pengujian || savedFilters.jenis_isi || savedFilters.date_from || savedFilters.date_to)) {
            // Load table with saved filters
            table.draw();
        }
    }, 500);
});
</script>

@endsection
