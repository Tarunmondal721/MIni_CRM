<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCompanyRequest;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $companies = Company::paginate(10);
        return view('company.index', compact('companies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('company.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCompanyRequest $request)
    {
        // dd($request->all());
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $file= $request->file('logo');
            $filename = time().'.'.$file->getClientOriginalExtension();            
            $logopath = $request->file('logo')->storeAs('logos',$filename,'public');
            $data['logo'] = $logopath;
        }
        // dd($data);
        Company::create($data);
        return redirect()->route('companies.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Company $company)
    {
        $data = Company::findorfail($company->id);
        return view('company.read', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Company $company)
    {
        $data = Company::findorfail($company->id);
        return view('company.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreCompanyRequest $request, Company $company)
    {
        $data = $request->validated();

        if ($request->hasFile('logo')) {
            if ($company->logo) Storage::disk('public')->delete($company->logo);
            $file = $request->file('logo');

            $filename = time() . '.' . $file->getClientOriginalExtension();
            $logopath = $file->storeAs('logos',$filename ,'public');
            $data['logo'] = $logopath;
        }
        $company->findorfail($company->id)->update($data);
        return redirect()->route('companies.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Company $company)
    {
        if ($company->logo) {
            Storage::disk('public')->delete($company->logo);
        }
        $company->delete();
        return redirect()->route('companies.index');
    }
}
