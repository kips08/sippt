@extends('layouts/app')
@section('title', 'Notification List')
@section('judul_utama', 'Notification')
@section('judul_sub', 'List')

@section('isi')

    <style type="text/css">
        .filter-section {
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 4px;
        }

        .filter-section label {
            font-weight: bold;
            margin-bottom: 5px;
            display: block;
        }

        .filter-section .form-group {
            margin-bottom: 10px;
        }

        .badge-category {
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-cat-api {
            background-color: #17a2b8;
            color: white;
        }

        .badge-cat-app {
            background-color: #6f42c1;
            color: white;
        }

        .badge-cat-default {
            background-color: #6c757d;
            color: white;
        }

        .badge-status {
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: bold;
        }

        .badge-status-success {
            background-color: #28a745;
            color: white;
        }

        .badge-status-failed {
            background-color: #dc3545;
            color: white;
        }

        .badge-status-pending {
            background-color: #ffc107;
            color: #333;
        }

        .badge-status-default {
            background-color: #6c757d;
            color: white;
        }

        .badge-read {
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: bold;
        }

        .badge-read-yes {
            background-color: #28a745;
            color: white;
        }

        .badge-read-no {
            background-color: #dc3545;
            color: white;
        }

        .null-data {
            color: #999;
            font-style: italic;
        }

        .pesan-cell {
            max-width: 250px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .note-cell {
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .stat-card {
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: none;
            background: white;
        }

        .stat-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transform: translateY(-2px);
        }

        .stat-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .stat-card-icon {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
        }

        .stat-card-title {
            font-size: 13px;
            font-weight: 600;
            color: #666;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-card-value {
            font-size: 28px;
            font-weight: bold;
            color: #333;
            margin: 0;
        }

        .stat-card-body {
            flex: 1;
        }

        .stat-icon-blue {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
        }

        .stat-icon-green {
            background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
        }

        .stat-icon-red {
            background: linear-gradient(135deg, #dc3545 0%, #bd2130 100%);
        }

        .stat-icon-yellow {
            background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
        }

        .statistics-section {
            margin-bottom: 30px;
        }

        .statistics-section h4 {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
            margin-top: 0;
        }
    </style>

    <div class="box box-success">
        <div class="box-header with-border">
            <h3 class="box-title">Notification List</h3>
            <div class="box-tools pull-right">
                <button type="button" class="btn btn-box-tool" id="refreshBtn" title="Refresh Data">
                    <i class="fa fa-refresh"></i>
                </button>
                <button type="button" class="btn btn-box-tool" data-widget="collapse">
                    <i class="fa fa-minus"></i>
                </button>
            </div>
        </div>

        <div class="box-body">
            <!-- Filter Section -->
            <div class="filter-section">
                <div class="row">
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="filterFromDate">From Date:</label>
                            <input type="date" id="filterFromDate" class="form-control" />
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="filterToDate">To Date:</label>
                            <input type="date" id="filterToDate" class="form-control" />
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="filterCategory">Category:</label>
                            <select id="filterCategory" class="form-control">
                                <option value="">-- Semua --</option>
                                <option value="api">API</option>
                                <option value="app">APP</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="filterStatus">Status:</label>
                            <select id="filterStatus" class="form-control">
                                <option value="">-- Semua --</option>
                                <option value="Success">Success</option>
                                <option value="Failed">Failed</option>
                                <option value="Pending">Pending</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <button type="button" class="btn btn-primary form-control" id="filterBtn">
                                <i class="fa fa-search"></i> Filter
                            </button>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <button type="button" class="btn btn-default form-control" id="resetFilterBtn">
                                <i class="fa fa-times"></i> Reset
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics Section -->
            <div class="statistics-section">
                <h4><i class="fa fa-bar-chart"></i> Notification Statistics</h4>
                <div class="row">
                    <div class="col-md-6 col-lg-3">
                        <div class="stat-card">
                            <div class="stat-card-header">
                                <div class="stat-card-body">
                                    <p class="stat-card-title">Total Notifikasi</p>
                                    <p class="stat-card-value" id="totalNotif">0</p>
                                </div>
                                <div class="stat-card-icon stat-icon-blue">
                                    <i class="fa fa-bell"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="stat-card">
                            <div class="stat-card-header">
                                <div class="stat-card-body">
                                    <p class="stat-card-title">Belum Dibaca</p>
                                    <p class="stat-card-value" id="totalUnread">0</p>
                                </div>
                                <div class="stat-card-icon stat-icon-red">
                                    <i class="fa fa-envelope"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="stat-card">
                            <div class="stat-card-header">
                                <div class="stat-card-body">
                                    <p class="stat-card-title">Success</p>
                                    <p class="stat-card-value" id="totalSuccess">0</p>
                                </div>
                                <div class="stat-card-icon stat-icon-green">
                                    <i class="fa fa-check-circle"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="stat-card">
                            <div class="stat-card-header">
                                <div class="stat-card-body">
                                    <p class="stat-card-title">Failed</p>
                                    <p class="stat-card-value" id="totalFailed">0</p>
                                </div>
                                <div class="stat-card-icon stat-icon-yellow">
                                    <i class="fa fa-exclamation-triangle"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Table -->
            <div class="table-responsive">
                <table id="notifTable" class="table table-bordered table-striped table-hover">
                    <thead style="background-color: #f5f5f5;">
                        <tr>
                            <th style="text-align:center; width:3%">No.</th>
                            <th style="text-align:center; width:4%">ID</th>
                            <th style="text-align:center; width:9%">User</th>
                            <th style="text-align:center; width:10%">Satker</th>
                            <th style="text-align:center; width:9%">No Order</th>
                            <th style="text-align:center; width:6%">Category</th>
                            <th style="text-align:center; width:16%">Pesan</th>
                            <th style="text-align:center; width:10%">Note</th>
                            <th style="text-align:center; width:6%">Status</th>
                            <th style="text-align:center; width:5%">Read</th>
                            <th style="text-align:center; width:7%">Module</th>
                            <th style="text-align:center; width:11%">Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        var table;
        var filterFromDate = '';
        var filterToDate = '';
        var filterCategory = '';
        var filterStatus = '';

        $(document).ready(function() {
            // Initialize DataTables with server-side processing
            table = $('#notifTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ url('/notification-list/ajax') }}",
                    type: 'GET',
                    data: function(d) {
                        d.from_date = filterFromDate;
                        d.to_date = filterToDate;
                        d.filter_category = filterCategory;
                        d.filter_status = filterStatus;
                    }
                },
                columns: [
                    {
                        data: null,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        },
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'id',
                        render: function(data) {
                            return data || '<span class="null-data">-</span>';
                        }
                    },
                    {
                        data: 'user_name',
                        render: function(data) {
                            if (data == null || data === '') {
                                return '<span class="null-data">N/A</span>';
                            }
                            return data;
                        }
                    },
                    {
                        data: 'nama_satker',
                        render: function(data) {
                            if (data == null || data === '') {
                                return '<span class="null-data">-</span>';
                            }
                            return data;
                        }
                    },
                    {
                        data: 'no_order',
                        render: function(data) {
                            if (data == null || data === '') {
                                return '<span class="null-data">-</span>';
                            }
                            return '<strong>' + data + '</strong>';
                        }
                    },
                    {
                        data: 'category',
                        render: function(data) {
                            if (data == null || data === '') {
                                return '<span class="null-data">-</span>';
                            }
                            var catClass = 'badge-cat-default';
                            if (data.toLowerCase() === 'api') catClass = 'badge-cat-api';
                            else if (data.toLowerCase() === 'app') catClass = 'badge-cat-app';
                            return '<span class="badge-category ' + catClass + '">' + data + '</span>';
                        }
                    },
                    {
                        data: 'pesan',
                        render: function(data) {
                            if (data == null || data === '') {
                                return '<span class="null-data">-</span>';
                            }
                            var truncated = data.length > 50 ? data.substring(0, 50) + '...' : data;
                            return '<span class="pesan-cell" title="' + data.replace(/"/g, '&quot;') + '">' + truncated + '</span>';
                        }
                    },
                    {
                        data: 'note',
                        render: function(data) {
                            if (data == null || data === '') {
                                return '<span class="null-data">-</span>';
                            }
                            var truncated = data.length > 40 ? data.substring(0, 40) + '...' : data;
                            return '<span class="note-cell" title="' + data.replace(/"/g, '&quot;') + '">' + truncated + '</span>';
                        }
                    },
                    {
                        data: 'status',
                        render: function(data) {
                            if (data == null || data === '') {
                                return '<span class="null-data">-</span>';
                            }
                            var statusClass = 'badge-status-default';
                            if (data === 'Success') statusClass = 'badge-status-success';
                            else if (data === 'Failed') statusClass = 'badge-status-failed';
                            else if (data === 'Pending') statusClass = 'badge-status-pending';
                            return '<span class="badge-status ' + statusClass + '">' + data + '</span>';
                        }
                    },
                    {
                        data: 'is_read',
                        render: function(data) {
                            if (data == 1 || data === true) {
                                return '<span class="badge-read badge-read-yes">Sudah</span>';
                            }
                            return '<span class="badge-read badge-read-no">Belum</span>';
                        }
                    },
                    {
                        data: 'module',
                        render: function(data) {
                            if (data == null || data === '') {
                                return '<span class="null-data">-</span>';
                            }
                            return data;
                        }
                    },
                    {
                        data: 'created_at',
                        render: function(data) {
                            if (data == null || data === '') {
                                return '<span class="null-data">N/A</span>';
                            }
                            var date = new Date(data);
                            return date.toLocaleDateString('id-ID', {
                                timeZone: 'Asia/Jakarta',
                                day: '2-digit',
                                month: '2-digit',
                                year: 'numeric',
                                hour: '2-digit',
                                minute: '2-digit',
                            });
                        }
                    }
                ],
                order: [[11, 'desc']],
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                drawCallback: function(settings) {
                    updateStatistics();
                }
            });

            // Filter button click
            $('#filterBtn').click(function() {
                filterFromDate = $('#filterFromDate').val();
                filterToDate = $('#filterToDate').val();
                filterCategory = $('#filterCategory').val();
                filterStatus = $('#filterStatus').val();
                table.ajax.reload();
            });

            // Reset filter button click
            $('#resetFilterBtn').click(function() {
                filterFromDate = '';
                filterToDate = '';
                filterCategory = '';
                filterStatus = '';
                $('#filterFromDate').val('');
                $('#filterToDate').val('');
                $('#filterCategory').val('');
                $('#filterStatus').val('');
                table.ajax.reload();
            });

            // Refresh button click
            $('#refreshBtn').click(function() {
                table.ajax.reload();
            });
        });

        function updateStatistics() {
            var json = table.ajax.json();
            if (json) {
                $('#totalNotif').text(json.recordsFiltered || 0);
            }

            // Count from visible data
            var data = table.rows({ order: 'current' }).data();
            var unread = 0;
            var success = 0;
            var failed = 0;

            data.each(function(row) {
                if (row.is_read == 0 || row.is_read === false) unread++;
                if (row.status === 'Success') success++;
                if (row.status === 'Failed') failed++;
            });

            $('#totalUnread').text(unread);
            $('#totalSuccess').text(success);
            $('#totalFailed').text(failed);
        }
    </script>

@endsection
