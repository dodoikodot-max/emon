<?php

namespace App\Http\Controllers;

use App\Models\AuditAssignment;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Http\Request;

class AuditAssignmentController extends Controller
{
    public function index() { $items=AuditAssignment::with(['unit','teamLead'])->latest()->paginate(15); return view('assignments.index',compact('items')); }
    public function create() { $units=Unit::where('is_active',true)->orderBy('name')->get(); $auditors=User::whereHas('role',fn($q)=>$q->whereIn('name',['auditor','administrator']))->orderBy('name')->get(); return view('assignments.form',compact('units','auditors')); }
    public function store(Request $request) { $data=$this->validated($request); AuditAssignment::create($data); return redirect()->route('assignments.index')->with('success','Pemeriksaan berhasil dibuat.'); }
    public function show(AuditAssignment $assignment) { $assignment->load('findings'); return view('assignments.show',compact('assignment')); }
    public function edit(AuditAssignment $assignment) { $units=Unit::where('is_active',true)->orderBy('name')->get(); $auditors=User::whereHas('role',fn($q)=>$q->whereIn('name',['auditor','administrator']))->orderBy('name')->get(); return view('assignments.form',compact('assignment','units','auditors')); }
    public function update(Request $request, AuditAssignment $assignment) { $assignment->update($this->validated($request,$assignment)); return redirect()->route('assignments.index')->with('success','Pemeriksaan berhasil diperbarui.'); }
    public function destroy(AuditAssignment $assignment) { $assignment->delete(); return back()->with('success','Pemeriksaan dipindahkan ke trash.'); }
    private function validated(Request $request, ?AuditAssignment $assignment=null): array { return $request->validate(['number'=>'required|max:100|unique:audit_assignments,number'.($assignment?','.$assignment->id:''),'name'=>'required|max:255','type'=>'required|in:Pemeriksaan Reguler,Pemeriksaan Khusus/Investigasi,Pemeriksaan Tematik,Pemeriksaan Tindak Lanjut,Pemeriksaan Lainnya','year'=>'required|digits:4','period'=>'required|max:100','unit_id'=>'required|exists:units,id','start_date'=>'required|date','end_date'=>'nullable|date|after_or_equal:start_date','team_lead_id'=>'required|exists:users,id','description'=>'nullable|string','status'=>'sometimes|in:Draft,Published,Completed']); }
}
