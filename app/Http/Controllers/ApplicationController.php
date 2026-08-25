<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Exception;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $status = $request['status'];
        $applications = Application::when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->query('status'));
            })
            ->latest('applied_at')
            ->get();
        $stat = [
          'total' => Application::count(),
          'applied' => Application::where('status','applied')->count(),
          'rejected' => Application::where('status','rejected')->count(),
          'offer' => Application::where('status','offer')->count(),
          'interview' => Application::where('status','interview')->count(),
        ];
        return view('application.index', compact('applications','status','stat'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('application.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       
  $validated =  $request->validate([
    'company_name' => 'required|max:255',
    'role' => 'required',
    'applied_at' => 'required|date',
    'status' => 'required',
    'salary_range' => 'nullable',
    'notes' => 'nullable',
    ]);
    try {
        Application::create($validated);
        return redirect()->route('application.index')->with('success','Data Inserted Sucessfully!');
    } catch (Exception $e) {
        report ('$e');
        return back()->with('error','Something Went Wrong!');
    }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Application $application)
    {
        return view('application.edit',compact('application'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,Application $application)
    {
       
      $validated =  $request->validate([
    'company_name' => 'required|max:255',
    'role' => 'required',
    'applied_at' => 'required|date',
    'status' => 'required',
    'salary_range' => 'nullable',
    'notes' => 'nullable',
    ]);
    try {
        $application->update($validated);
        return redirect()->route('application.index')->with('success','Data Inserted Sucessfully!');
    } catch (Exception $e) {
        report ('$e');
        return back()->with('error','Something Went Wrong!');
    }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Application $application)
    {
        try
        {
            $application->delete();
            return redirect()->route('application.index')->with('success','Data Deleted Successfully!');
            }
            catch(Exception $e){
                report($e);
                return redirect()->route('application.index')->with('error','Something Went Wrong');
            }

    }
}
