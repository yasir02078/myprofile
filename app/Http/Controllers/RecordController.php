<?php

namespace App\Http\Controllers;

use App\Models\Record;
use Illuminate\Http\Request;
use PHPUnit\Framework\MockObject\Generator\ClassIsFinalException;
use Symfony\Component\CssSelector\Node\FunctionNode;

class RecordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if(auth()->user())
            {

        return view('records.dashboard');
    }
        else{
            return redirect()->route('auth.create');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('records.record');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       // dd($request->all());

         $validated = $request->validate([
        'title' => 'required|max:50',
        'description' => 'required|max:200',
        'file' => 'nullable|mimes:png,jpg,jpeg,pdf,doc,docx,xls,xlsx|max:50000',
    ]);


       // 2️⃣ Handle file upload
    $fileName = null;
    if ($request->hasFile('file')) {
        $file = $request->file('file');
        $fileName = time() . '.' . $file->getClientOriginalExtension();
        $file->storeAs('uploads', $fileName,'public');
    }


           $record = Record::create([
        'title' => $validated['title'],
        'description' => $validated['description'],
        'file' => $fileName,
       // 'user_id' => auth()->id(), // if you have a user relationship
    ]);

    // 4️⃣ Redirect or success message
    return redirect()->route('searchForm')->with('status', 'Record added successfully!');
}
    

    /**
     * Display the specified resource.
     */
public function showRecords(Request $request)
{

    $request->validate([

        'query'=>'required'
    ]);
    $query = $request->input('query'); // get the search text

    $records = Record::where('title', 'like', "%{$query}%")
        ->orWhere('description', 'like', "%{$query}%")
        ->get();

    return view('records.results', compact('records'));
}
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Record $record)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Record $record)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Record $record)
    {
        //
    }


    public Function searchForm(){
return view('records.searchForm');

    }




    public function show(Record $record){

//
    }



    public function jobForm(Request $request){


    }
}
