@extends('layouts/app')
@section('title','Proyeksi Penerimaan')
@section('judul_utama','Data')
@section('judul_sub','Proyeksi Penerimaan')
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
    .card-body::-webkit-scrollbar {
        height: 8px;
    }

    .card-body::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }

    .card-body::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 4px;
    }

    .card-body::-webkit-scrollbar-thumb:hover {
        background: #555;
    }
</style>

<div class="card">
    <div class="card-header">
        <h5 class="card-title">Data Proyeksi Penerimaan</h5>
    </div>

    <!-- Filter Section -->
    <div class="filter-section">
        <h6 style="margin-bottom: 15px; color: #333;">Filter Data</h6>
        <div class="row">
            <div class="col-md-3">
                <div class="form-group">
                    <label for="filter_satker">Satuan Kerja</label>
                    <select id="filter_satker" class="form-control" style="width: 100%;">
                        <option value="">-- Pilih Satuan Kerja --</option>
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="filter_jenis_layanan">Jenis Layanan</label>
                    <select id="filter_jenis_layanan" class="form-control" style="width: 100%;">
                        <option value="">-- Pilih Jenis Layanan --</option>
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="filter_jenis_klasifikasi">Jenis Klasifikasi</label>
                    <select id="filter_jenis_klasifikasi" class="form-control" style="width: 100%;">
                        <option value="">-- Pilih Jenis Klasifikasi --</option>
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="filter_tahun">Tahun</label>
                    <select id="filter_tahun" class="form-control" style="width: 100%;">
                        <option value="">-- Pilih Tahun --</option>
                    </select>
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
        <div class="table-responsive">
            <table id="tblProyeksiPenerimaan" class="d-style w-100 p-3 table text-dark-m1 text-95 border-y-1 brc-black-tp11">
                <thead>
                    <tr>
                        <th style="text-align:center; width:2%;">
                            <input type="checkbox" id="chk_all" class="checkbox-custom" title="Select All">
                        </th>
                        <th style="text-align:center; width:4%">No.</th>
                        <th style="text-align:center; width:15%;">Satuan Kerja</th>
                        <th style="text-align:center; width:15%;">Jenis Layanan</th>
                        <th style="text-align:center; width:15%;">Jenis Klasifikasi</th>
                        <th style="text-align:center; width:15%;">Proyeksi Penerimaan</th>
                        <th style="text-align:center; width:8%;">Tahun</th>
                        <th style="text-align:center; width:12%;">Created At</th>
                        <th style="text-align:center; width:12%;">Updated At</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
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

    // Load jenis layanan dari data distinct
    function loadJenisLayananOptions() {
        // Hardcode jenis layanan berdasarkan tbl_jns_uji
        var jenisLayanan = [
            'Pengujian',
            'Sampling dan Pengujian',
            'Kalibrasi',
            'Sertifikasi',
            'Pelatihan',
            'Inspeksi Teknis',
            'Teknologi Proses dan Mesin',
            'Konsultasi',
            'Inkubator Bisnis',
            'Teknologi Informasi',
            'Jasa Lainnya',
            'Pelaksanaan Litbangyasa',
            'Alih Teknologi dan RBPI',
            'Rancang Bangun',
            'Penyelenggara Uji Profisiensi',
            'Produsen Bahan Acuan',
            'Verifikasi',
            'Pemeriksaan Produk Halal'
        ];
        var $select = $('#filter_jenis_layanan');
        $select.empty();
        $select.append('<option value="">-- Pilih Jenis Layanan --</option>');
        $.each(jenisLayanan, function(index, item) {
            $select.append('<option value="' + item + '">' + item + '</option>');
        });
    }

    // Load jenis klasifikasi
    function loadJenisKlasifikasiOptions() {
        var jenisKlasifikasi = [
            'SUHU DAN KELEMBABAN',
            'MASSA DAN BESARAN TERKAIT',
            'PANJANG DAN BESARAN TERKAIT',
            'KELISTRIKAN DAN KEMAGNETAN',
            'WAKTU DAN FREKUENSI',
            'AKUSTIK DAN GETARAN',
            'FOTOMETRI DAN RADIOMETRI',
            'INSTRUMEN PENGUJIAN',
            'RADIASI PENGIONAN',
            'PERALATAN KESEHATAN',
            'FISIKA',
            'KIMIA',
            'MEKANIK',
            'MIKROBIOLOGI',
            'LINGKUNGAN',
            'ELEKTRONIKA',
            'TELEMATIKA',
            'KELISTRIKAN',
            'PRODUK',
            'INDUSTRI HIJAU',
            'SISTEM MANAJEMEN MUTU',
            'SISTEM MANAJEMEN K3',
            'INDIVIDU'
        ];
        var $select = $('#filter_jenis_klasifikasi');
        $select.empty();
        $select.append('<option value="">-- Pilih Jenis Klasifikasi --</option>');
        $.each(jenisKlasifikasi, function(index, item) {
            $select.append('<option value="' + item + '">' + item + '</option>');
        });
    }

    // Load tahun
    function loadTahunOptions() {
        var currentYear = new Date().getFullYear();
        var $select = $('#filter_tahun');
        $select.empty();
        $select.append('<option value="">-- Pilih Tahun --</option>');
        for (var y = currentYear + 1; y >= 2020; y--) {
            $select.append('<option value="' + y + '">' + y + '</option>');
        }
    }

    // Initialize DataTable with server-side processing
    function initTable() {
        if (table) {
            table.destroy();
        }

        table = $('#tblProyeksiPenerimaan').DataTable({
            serverSide: true,
            processing: true,
            deferLoading: 0,
            ajax: {
                url: "{{ url('proyeksi-penerimaan-ajax') }}",
                type: 'POST',
                data: function(d) {
                    d._token = "{{ csrf_token() }}";
                    d.filter_satker = $('#filter_satker').val();
                    d.filter_jenis_layanan = $('#filter_jenis_layanan').val();
                    d.filter_jenis_klasifikasi = $('#filter_jenis_klasifikasi').val();
                    d.filter_tahun = $('#filter_tahun').val();
                },
                dataSrc: 'data'
            },
            columns: [
                {
                    data: null,
                    sortable: false,
                    render: function (data, type, row, meta) {
                        var rowId = 'row_' + row.id;
                        return '<input type="checkbox" class="row-checkbox checkbox-custom" data-id="' + rowId + '">';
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
                    data: 'jenis_layanan',
                    name: 'jenis_layanan'
                },
                {
                    data: 'jenis_klasifikasi',
                    name: 'jenis_klasifikasi'
                },
                {
                    data: 'proyeksi_penerimaan',
                    name: 'proyeksi_penerimaan',
                    render: function(data) {
                        if (!data) return '0';
                        return parseFloat(data).toLocaleString('id-ID', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });
                    }
                },
                {
                    data: 'tahun',
                    name: 'tahun'
                },
                {
                    data: 'created_at',
                    name: 'created_at',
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
                    data: 'updated_at',
                    name: 'updated_at',
                    render: function(data) {
                        if (!data) return '';
                        return new Date(data).toLocaleDateString('id-ID', {
                            year: 'numeric',
                            month: '2-digit',
                            day: '2-digit'
                        });
                    }
                }
            ],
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
                var availableCheckboxes = $('#tblProyeksiPenerimaan tbody tr').find('.row-checkbox').length;
                
                if (availableCheckboxes > 100) {
                    alert('Hanya dapat memilih maksimal 100 data!');
                    $(this).prop('checked', false);
                    return false;
                }
            }
            
            $('#tblProyeksiPenerimaan tbody tr').each(function() {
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
        var totalRows = $('#tblProyeksiPenerimaan tbody tr').length;
        var checkedRows = $('#tblProyeksiPenerimaan tbody tr').find('.row-checkbox:checked').length;
        $('#chk_all').prop('checked', totalRows > 0 && totalRows === checkedRows);
    }

    // Clear Selection Button
    $('#btn_clear_selection').on('click', function() {
        selectedRows = {};
        updateSelectedCount();
        $('#chk_all').prop('checked', false);
        $('.row-checkbox').prop('checked', false);
        $('#tblProyeksiPenerimaan tbody tr').removeClass('selected');
    });

    // Send to API Button
    $('#btn_send_api').on('click', function() {
        var selectedCount = Object.keys(selectedRows).length;
        if (selectedCount === 0) {
            alert('Minimal 1 data harus dipilih!');
            return;
        }
        
        if (selectedCount > 100) {
            alert('Maksimal 100 data dapat dipilih!');
            return;
        }

        var selectedData = [];
        $('#tblProyeksiPenerimaan tbody tr').each(function() {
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

        showProgressModal(selectedData);
    });

    function showProgressModal(dataArray) {
        var total = dataArray.length;
        var current = 0;
        var successCount = 0;
        var errorCount = 0;

        $('#progress_total').text(total);
        $('#progress_current').text(0);
        $('#progressPercent').text('0%');
        $('#progressBar').css('width', '0%').attr('aria-valuenow', 0);
        $('#progressItems').empty();
        $('#progressStatus').text('Memproses...');

        $('#modalProgress').modal('show');

        function updateItemStatus(index, isSuccess, msg) {
            var $item = $('#item_' + index);
            var $status = $('#item_status_' + index);
            
            $status.removeClass('spinner-border spinner-border-sm text-primary');
            
            if (isSuccess) {
                $item.addClass('success');
                $status.html('<i class="fa fa-check-circle" style="color: #28a745; font-size: 18px;"></i>');
                $item.append('<div style="font-size: 12px; color: #28a745; margin-top: 5px;">' + msg + '</div>');
            } else {
                $item.addClass('error');
                $status.html('<i class="fa fa-times-circle" style="color: #dc3545; font-size: 18px;"></i>');
                $item.append('<div style="font-size: 12px; color: #dc3545; margin-top: 5px;">' + msg + '</div>');
            }
        }

        function updateProgress(currentCount, totalCount, success, error) {
            var percent = Math.round((currentCount / totalCount) * 100);
            $('#progress_current').text(currentCount);
            $('#progressBar').css('width', percent + '%').attr('aria-valuenow', percent);
            $('#progressPercent').text(percent + '%');
            
            $('#progressStatus').html(
                'Berhasil: <span style="color: #28a745;">' + success + '</span> | ' +
                'Gagal: <span style="color: #dc3545;">' + error + '</span>'
            );
        }

        function sendNextData() {
            if (current >= total) {
                $('#progressStatus').html('<strong style="color: #28a745;">✓ Selesai!</strong> ' + successCount + ' berhasil, ' + errorCount + ' gagal.');
                setTimeout(function() {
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
            var itemName = item.nama_satker + ' - ' + item.jenis_layanan;

            var itemHtml = '<div class="sending-item" id="item_' + current + '">' +
                '<div style="display: flex; justify-content: space-between; align-items: center;">' +
                '  <span>' + (current + 1) + '. ' + itemName + '</span>' +
                '  <span id="item_status_' + current + '" class="spinner-border spinner-border-sm text-primary" style="width: 20px; height: 20px;"></span>' +
                '</div>' +
                '</div>';
            $('#progressItems').append(itemHtml);

            $.ajax({
                url: "{{ url('proyeksi-penerimaan/send-to-api') }}",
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
                    
                    updateProgress(current, total, successCount, errorCount);
                    
                    setTimeout(sendNextData, 300);
                },
                error: function(xhr, status, error) {
                    errorCount++;
                    var errMsg = 'Error';
                    try {
                        var resp = JSON.parse(xhr.responseText);
                        if (resp.errors && typeof resp.errors === 'object') {
                            var errList = [];
                            $.each(resp.errors, function(field, messages) {
                                var cleanField = field.replace(/^\d+\./, '');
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
                        errMsg = xhr.statusText || error;
                    }
                    
                    updateItemStatus(current, false, errMsg);
                    current++;
                    
                    updateProgress(current, total, successCount, errorCount);
                    
                    setTimeout(sendNextData, 300);
                }
            });
        }

        sendNextData();
    }

    // Filter button
    $('#btn_filter').on('click', function() {
        if (table) {
            table.draw();
        } else {
            initTable();
            setTimeout(function() {
                table.draw();
            }, 500);
        }
    });

    // Reset button
    $('#btn_reset').on('click', function() {
        $('#filter_satker').val('');
        $('#filter_jenis_layanan').val('');
        $('#filter_jenis_klasifikasi').val('');
        $('#filter_tahun').val('');
        if (table) {
            table.draw();
        }
    });

    // Initialize
    loadSatkerOptions();
    loadJenisLayananOptions();
    loadJenisKlasifikasiOptions();
    loadTahunOptions();
    initTable();

    // Auto load data on page load
    setTimeout(function() {
        table.draw();
    }, 500);
});
</script>
@endsection
