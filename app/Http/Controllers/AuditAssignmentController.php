<?php

namespace App\Http\Controllers;
use App\Models\AuditAssignment;
use Illuminate\Http\Request;

class AuditAssignmentController extends Controller
{
    public function index() { $items=AuditAssignment::with(['unit','teamLead'])->latest()->paginate(15); return view('assignments.index',compact('items')); }
    public function create() { return view('assignments.create'); }
    public function store(Request $request)
    {
        $data=$request->validate(['number'=>'required|unique:audit_assignments,number','name'=>'required|max:255','type'=>'required','year'=>'required|digits:4','period'=>'required','unit_id'=>'required|exists:units,id','start_date'=>'required|date','end_date'=>'nullable|date|after_or_equal:start_date','team_lead_id'=>'required|exists:users,id','description'=>'nullable']);
        AuditAssignment::create($data);
        return redirect()->route('assignments.index')->with('success','Pemeriksaan berhasil dibuat.');
    }
    public function show(AuditAssignment $assignment) { return view('assignments.show',compact('assignment')); }
    public function edit(AuditAssignment $assignment) { return view('assignments.edit',compact('assignment')); }
    public function update(Request $request, AuditAssignment $assignment)
    {
        $data=$request->validate(['number'=>'required|unique:audit_assignments,number,'.$assignment->id,'name'=>'required|max:255','type'=>'required','year'=>'required|digits:4','period'=>'required','unit_id'=>'required|exists:units,id','start_date'=>'required|date','end_date'=>'nullable|date|after_or_equal:start_date','team_lead_id'=>'required|exists:users,id','description'=>'nullable','status'=>'required']);
        $assignment->update($data);
        return redirect()->route('assignments.index')->with('success','Pemeriksaan berhasil diperbarui.');
    }
    public function destroy(AuditAssignment $assignment) { $assignment->delete(); return back()->with('success','Pemeriksaan dihapus ke tempat sampah sistem.'); }
}
