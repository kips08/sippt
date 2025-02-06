<style>
    .select2-selection__rendered {
    line-height: 31px !important;
    }
    .select2-container .select2-selection--single {
        height: 35px !important;
    }
    .select2-selection__arrow {
        height: 34px !important;
    }   
</style>

<form id="myForm">
    {{ csrf_field() }}
    <input type="hidden" id="dataid" value="{{$data->ID}}"/>
    <div class="form-group">
        <label>User</label>
        <select class="form-control" id="user_id" name="user_id" style="width: 100%;">                     
            @foreach($UserList as $item)
                @if($item->id == $data->user_id)
                <option value="{{$data->user_id}}" selected>{{ $item->username }} | {{$data->fullname}}</option>
                @else
                <option value="{{$item->id}}">{{ $item->username }} | {{$item->name}}</option>           
                @endif
            @endforeach          
        </select>
    </div>
    <div class="form-group">
        <label>Role</label>
        <select class="form-control" id="role_id" name="role_id" style="width: 100%;">        
            @foreach($RoleList as $item)
                @if($item->id == $data->role_id)
                    <option value="{{$data->role_id}}" selected>{{$data->rolename}}</option>
                @else
                <option value="{{$item->id}}">{{$item->nama_level}}</option>
                @endif
            @endforeach             
        </select>
    </div>
    <div class="form-group">
        <label>Status</label>
        <select class="form-control" id="st" name="st">            
            @if($data->st=='1')
                <option value="1" selected>Active</option>
                <option value="2">InActive</option>
            @else
                <option value="1">Active</option>
                <option value="2" selected>InActive</option>
            @endif
        </select>
    </div>       
</form>

<script>
    $(document).ready(function(){
        $("#user_id").select2();        
        $("#role_id").select2();
        $("#myForm").validate({  // initialize plugin on the form
            rules: {
                user_id: "required",
                role_id: "required",
                st: "required",
            }
         });
    });

    
</script>