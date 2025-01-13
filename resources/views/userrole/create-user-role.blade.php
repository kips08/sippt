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
    <div class="form-group">
        <label>User</label>
        <select class="form-control" id="user_id" name="user_id" style="width: 100%;"> 
            <option disabled selected>--pilih user--</option>
            @foreach($UserList as $item)
            <option value="{{$item->id}}">{{$item->username}} | {{$item->name}}</option>
            @endforeach          
        </select>
    </div>
    <div class="form-group">
        <label>Role</label>
        <select class="form-control" id="role_id" name="role_id" style="width: 100%;">
        <option disabled selected>--pilih role--</option>
            @foreach($RoleList as $item)
            <option value="{{$item->id}}">{{$item->nama_level}}</option>
            @endforeach             
        </select>
    </div>
    <div class="form-group">
        <label>Status</label>
        <select class="form-control" id="st" name="st">            
            <option value="1">Active</option>
            <option value="2">InActive</option>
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