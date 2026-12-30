@if (isset($cities) && count($cities)>0)
<option value="">Select City</option>
    @foreach ($cities as $city)
    <option value="{{$city->id}}">{{$city->name}}</option>
    @endforeach
@endif