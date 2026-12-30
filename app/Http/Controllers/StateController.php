<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\State;
use App\Country;
use Illuminate\Support\Facades\Storage;

class StateController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $country = Country::where('name', 'India')->first();
        $states=State::where('country_id', $country->id)->get();
        return view('admin.manage-state.index')->with('states',$states);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $country = Country::where('name', 'India')->first();
        
        try{
            return response()->json([
                "msgCode" => "200",
                "html" => view('admin.manage-state.add-state')->with('country', $country)->render(),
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
            'country_id'=>'required',
            'name'=>'required|max:255',
        ]);
        
        try {

            $data=array(
                'country_id'=>$request->country_id,
                'name'=>$request->name
            );
            //dd($data);
            $state = State::create($data);
            return redirect(route('manage-states.index'))->with('success','Add SuccessFull');
        } catch (\Exception $ex) {
            return redirect(route('manage-states.index'))->with('error','Error Encountered '.$ex->getMessage());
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
            $state=State::findOrFail($id);
             $country = Country::where('name', 'India')->first();
            
            return response()->json([
                "msgCode" => "200",
                "html" => view('admin.manage-state.edit-state')->with('state',$state)->with('country',$country)->render(),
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
            
            'country_id'=>'required',
            'name'=>'required|max:255',
        ]);
        try {
            $state=State::findOrFail($id);
            $data=array(
                'country_id'=>$request->country_id,
                'name'=>$request->name,
            );
            
            State::where('id',$id)->update($data);
            return redirect(route('manage-states.index'))->with('success','Update SuccessFull');
        } catch (\Exception $ex) {
            return redirect(route('manage-states.index'))->with('error','Error Encountered '.$ex->getMessage());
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
            $state=State::findOrFail($id);
            
            State::where('id',$id)->delete();
            return redirect(route('manage-states.index'))->with('success','Delete SuccessFull');
        } catch (\Exception $ex) {
            return redirect(route('manage-states.index'))->with('error','Error Encountered '.$ex->getMessage());
        }
    }
}