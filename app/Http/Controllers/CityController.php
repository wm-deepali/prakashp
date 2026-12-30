<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\State;
use App\City;
use Illuminate\Support\Facades\Storage;

class CityController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $cities=City::with(['state'=>function ($q){
                                        $q->where('country_id', 101);
                                        }])->get();
        return view('admin.manage-city.index')->with('cities',$cities);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $states = State::where('country_id', 101)->get();
        try{
            return response()->json([
                "msgCode" => "200",
                "html" => view('admin.manage-city.add-city')->with('states', $states)->render(),
            ]);
        }
        catch(\Exception $ex){
            return response()->json([
                'msgCode' => '400',
                'msgText' =>$ex->getMessage(),
            ]);
        }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'state_id'=>'required',
            'name'=>'required|max:255',
        ]);
        
        try {

            $data=array(
                'state_id'=>$request->state_id,
                'name'=>$request->name
            );
            //dd($data);
            $city = City::create($data);
            return redirect(route('manage-cities.index'))->with('success','Add SuccessFull');
        } catch (\Exception $ex) {
            return redirect(route('manage-cities.index'))->with('error','Error Encountered '.$ex->getMessage());
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        try{
            $this->authorize('is-admin');
            $city=City::findOrFail($id);
             $states = State::where('country_id', 101)->get();
            return response()->json([
                "msgCode" => "200",
                "html" => view('admin.manage-city.edit-city')->with('city',$city)->with('states',$states)->render(),
            ]);
        }
        catch(\Illuminate\Database\Eloquent\ModelNotFoundException $ex){
            return response()->json([
                'msgCode' => '400',
                'msgText' => 'Data Not found by id#' . $id,
            ]);
        }
        catch(\Exception $ex){
            return response()->json([
                'msgCode' => '400',
                'msgText' =>$ex->getMessage(),
            ]);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            
            'state_id'=>'required',
            'name'=>'required|max:255',
        ]);
        try {
            $city=City::findOrFail($id);
            $data=array(
                'state_id'=>$request->state_id,
                'name'=>$request->name,
            );
            
            City::where('id',$id)->update($data);
            return redirect(route('manage-cities.index'))->with('success','Update SuccessFull');
        } catch (\Exception $ex) {
            return redirect(route('manage-cities.index'))->with('error','Error Encountered '.$ex->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $city=City::findOrFail($id);
            
            City::where('id',$id)->delete();
            return redirect(route('manage-cities.index'))->with('success','Delete SuccessFull');
        } catch (\Exception $ex) {
            return redirect(route('manage-cities.index'))->with('error','Error Encountered '.$ex->getMessage());
        }
    }
}