<?php
namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompaniesController extends Controller
{
    // Show all companies
    public function companies()
    {
        $allcompany = Company::all();

        return view('companies', compact('allcompany'));
    }

    // Store company
    public function companystore(Request $request)
    {
        $validated = $request->validate([
            'comapanyname'   => 'required',
            'partenerstatus' => 'required',
            'contactperson'  => 'required',
            'location'       => 'required',
            'stockcount'     => 'required',
            'email'          => 'required',
            'phone'          => 'required',
            'desc'           => 'required'
        ]);

        Company::create($validated);

        return back()->with('success', 'Company created successfully');
    }

    // Delete company
    public function companydestroy($id)
    {
        $company = Company::findOrFail($id);

        $company->delete();

        return back()->with('success', 'Company deleted successfully');
    }

    // Edit page
    public function companyedit($id)
    {
        $company = Company::findOrFail($id);

        return view('editcompany', compact('company'));
    }

    // Update company
    public function companyupdate(Request $request, $id)
    {
        $validated = $request->validate([
            'comapanyname'   => 'required',
            'partenerstatus' => 'required',
            'contactperson'  => 'required',
            'location'       => 'required',
            'stockcount'     => 'required',
            'email'          => 'required',
            'phone'          => 'required',
            'desc'           => 'required'
        ]);

        $company = Company::findOrFail($id);

        $company->update($validated);

        return redirect()->route('companies')
            ->with('success', 'Company updated successfully');
    }
}
