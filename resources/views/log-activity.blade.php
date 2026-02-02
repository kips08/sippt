@extends('layouts/app')
@section('title', 'Log Activity')
@section('judul_utama', 'Log Activity')
@section('judul_sub', 'Login Activity Report')

@section('isi')

    <style type="text/css">
        .row * {
            box-sizing: border-box;
        }

        .kotak_judul {
            border-bottom: 1px solid #fff;
            padding-bottom: 2px;
            margin: 0;
        }

        .box-header {
            color: #444;
            display: block;
            padding: 10px;
            position: relative;
        }

        .breadcrumb {
            float: right;
            background: transparent;
        }

        .badge-role {
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: bold;
        }

        .badge-admin {
            background-color: #dc3545;
            color: white;
        }

        .badge-user {
            background-color: #007bff;
            color: white;
        }

        .badge-supervisor {
            background-color: #28a745;
            color: white;
        }

        .null-data {
            color: #999;
            font-style: italic;
        }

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

        .stat-icon-yellow {
            background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
        }

        .stat-icon-red {
            background: linear-gradient(135deg, #dc3545 0%, #bd2130 100%);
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
            <h3 class="box-title">Login Activity Report</h3>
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
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="filterFromDate">From Date:</label>
                            <input type="date" id="filterFromDate" class="form-control" />
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="filterToDate">To Date:</label>
                            <input type="date" id="filterToDate" class="form-control" />
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <button type="button" class="btn btn-primary form-control" id="filterBtn">
                                <i class="fa fa-search"></i> Filter
                            </button>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <button type="button" class="btn btn-default form-control" id="resetFilterBtn">
                                <i class="fa fa-times"></i> Reset
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics Section (Moved Above Table) -->
            <div class="statistics-section">
                <h4><i class="fa fa-bar-chart"></i> Login Statistics</h4>
                <div class="row">
                    <div class="col-md-6 col-lg-3">
                        <div class="stat-card">
                            <div class="stat-card-header">
                                <div class="stat-card-body">
                                    <p class="stat-card-title">Total Users</p>
                                    <p class="stat-card-value" id="totalUsers">0</p>
                                </div>
                                <div class="stat-card-icon stat-icon-blue">
                                    <i class="fa fa-users"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="stat-card">
                            <div class="stat-card-header">
                                <div class="stat-card-body">
                                    <p class="stat-card-title">Total Logins</p>
                                    <p class="stat-card-value" id="totalLogins">0</p>
                                </div>
                                <div class="stat-card-icon stat-icon-green">
                                    <i class="fa fa-user"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="stat-card">
                            <div class="stat-card-header">
                                <div class="stat-card-body">
                                    <p class="stat-card-title">Total Entries</p>
                                    <p class="stat-card-value" id="totalEntries">0</p>
                                </div>
                                <div class="stat-card-icon stat-icon-yellow">
                                    <i class="fa fa-list"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <div class="stat-card">
                            <div class="stat-card-header">
                                <div class="stat-card-body">
                                    <p class="stat-card-title">Avg Login/User</p>
                                    <p class="stat-card-value" id="avgLogin">0</p>
                                </div>
                                <div class="stat-card-icon stat-icon-red">
                                    <i class="fa fa-bars"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Table -->
            <div class="table-responsive">
                <table id="logsTable" class="table table-bordered table-striped table-hover">
                    <thead style="background-color: #f5f5f5;">
                        <tr>
                            <th style="text-align:center; width:5%">No.</th>
                            <th style="text-align:center; width:15%">Login Date</th>
                            <th style="text-align:center; width:20%">User Name</th>
                            <th style="text-align:center; width:25%">Email</th>
                            <th style="text-align:center; width:15%">Role Utama</th>
                            <th style="text-align:center; width:15%">Total Login</th>
                            <th style="text-align:center; width:10%">Status</th>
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
        
        $(document).ready(function() {
            // Set today's date as default
            var today = new Date().toISOString().split('T')[0];
            filterFromDate = today;
            filterToDate = today;
            $('#filterFromDate').val(today);
            $('#filterToDate').val(today);

            // Initialize DataTables with server-side processing
            table = $('#logsTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ url('/user/get-login-logs') }}",
                    type: 'GET',
                    data: function(d) {
                        d.from_date = filterFromDate;
                        d.to_date = filterToDate;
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
                        data: 'login_date',
                        render: function(data) {
                            if (data == null || data === '') {
                                return '<span class="null-data">N/A</span>';
                            }
                            var date = new Date(data);
                            return date.toLocaleDateString('id-ID', { 
                                timeZone: 'Asia/Jakarta',
                                day: "2-digit",                            
                                month: "2-digit",
                                year: "numeric",
                            });
                        }
                    },
                    {
                        data: 'user_name',
                        render: function(data) {
                            if (data == null || data === '' || data === 'Unknown') {
                                return '<span class="null-data">N/A</span>';
                            }
                            return data;
                        }
                    },
                    {
                        data: 'user_email',
                        render: function(data) {
                            if (data == null || data === '' || data === '-') {
                                return '<span class="null-data">N/A</span>';
                            }
                            return data;
                        }
                    },
                    {
                        data: 'role_name',
                        render: function(data) {
                            if (data == null || data === '' || data === 'Unknown') {
                                return '<span class="null-data">N/A</span>';
                            }
                            
                            let roleClass = '';
                            if (data.toLowerCase().includes('admin')) {
                                roleClass = 'badge-admin';
                            } else if (data.toLowerCase().includes('supervisor') || data.toLowerCase().includes('pimpinan')) {
                                roleClass = 'badge-supervisor';
                            } else {
                                roleClass = 'badge-user';
                            }
                            return '<span class="badge badge-role ' + roleClass + '">' + data + '</span>';
                        }
                    },
                    {
                        data: 'total_login',
                        render: function(data) {
                            if (data == null || data === '') {
                                return '<span class="null-data">0</span>';
                            }
                            return '<span class="label label-info">' + data + ' login(s)</span>';
                        }
                    },
                    {
                        data: null,
                        render: function() {
                            return '<span class="label label-success">Active</span>';
                        },
                        orderable: false,
                        searchable: false
                    }
                ],
                order: [[1, 'desc']],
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
                
                if (!filterFromDate || !filterToDate) {
                    alert('Please select both From Date and To Date');
                    return;
                }
                
                table.ajax.reload();
            });

            // Reset filter button click
            $('#resetFilterBtn').click(function() {
                filterFromDate = '';
                filterToDate = '';
                var today = new Date().toISOString().split('T')[0];
                $('#filterFromDate').val(today);
                $('#filterToDate').val(today);
                table.ajax.reload();
            });

            // Refresh button click
            $('#refreshBtn').click(function() {
                table.ajax.reload();
            });
        });

        function updateStatistics() {
            // Get all data from the table
            var data = table.rows({order: 'current'}).data();
            var totalUsers = data.length;
            var totalLogins = 0;

            data.each(function(row) {
                var loginCount = parseInt(row.total_login) || 0;
                totalLogins += loginCount;
            });

            $('#totalUsers').text(totalUsers);
            $('#totalLogins').text(totalLogins);
            $('#totalEntries').text(data.length);
            
            let avgLogin = totalUsers > 0 ? (totalLogins / totalUsers).toFixed(2) : 0;
            $('#avgLogin').text(avgLogin);
        }
    </script>

@endsection


