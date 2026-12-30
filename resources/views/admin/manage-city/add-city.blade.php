<div class="modal-dialog">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Add City</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
        <form method="POST" action="{{ route('manage-cities.store') }}" enctype="multipart/form-data">
            @csrf
          <div class="form-group row">
            <div class="col-sm-6">
              <label class="label-control">State</label>
              <select name="state_id" id="state_id" class="text-control" required>
                  @if(isset($states) && count($states)>0)
                  <option value="">Select State</option>
                  @foreach($states as $state)
                  <option value="{{$state->id}}">{{$state->name}}</option>
                  @endforeach
                  @endif
              </select>
              
            </div>
			  <div class="col-sm-6">
              <label class="label-control">City</label><br>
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
