<div class="modal-dialog">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Add State</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
        <form method="POST" action="{{ route('manage-states.store') }}" enctype="multipart/form-data">
            @csrf
          <div class="form-group row">
            <div class="col-sm-6">
              <label class="label-control">Country</label>
              <select name="country_id" id="country_id" class="text-control" required>
                  
                  <option value="">Select Country</option>
                 
                  <option value="{{$country->id}}">{{$country->name}}</option>
                  
                  
              </select>
              
            </div>
			  <div class="col-sm-6">
              <label class="label-control">State</label><br>
              <input type="text" class="text-control" name="name"  required>
            </div>
          </div>
          
          <div class="form-action row">
            <div class="col-sm-12 text-center">
              <button class="btn btn-dark btn-save" type="submit">Add</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
