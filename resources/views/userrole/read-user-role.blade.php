
<div class="card-body">
    <div class="table-responsive">
        <table id="tblview" class="d-style w-100 table text-dark-m1 text-95 border-y-1 brc-black-tp11 collapsed dtr-table">
            <thead>
                <tr>
                    <th style="text-align:center; width:5%">No</th>
                    <th style="text-align:left; width:30%">Nama</th>
                    <th style="text-align:left; width:30%">Role</th>
                    <th style="text-align:left; width:20%">Status</th>
                    <th style="text-align:center; width:15%">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($UserRole as $item)
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    <td>{{ $item->Fullname }}</td>
                    <td>{{ $item->rolename }}</td>
                    @if( $item->st  == 1)
                        <td><small class="label label-success bg-success" style="padding: 5px;">Active</small></td>    
                    @else
                    <td><small class="label label-success bg-grey" style="padding: 5px;">InActive</small></td>    
                    @endif
                    <td style="text-align: center;">
                        <a href="javascript:void(0);" onclick="edit({{ $item->ID }})" class="btn btn-success"><span class="fas fa-edit"></span></a>
                        <a href="javascript:void(0);" onclick="destroy({{ $item->ID }})" class="btn btn-danger"><span class="fas fa-trash"></span></a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-foooter">       
    </div>
</div>
    <script>
        $(document).ready(function(){

            $("#tblview").dataTable({Responsive:true});

        });
    </script>