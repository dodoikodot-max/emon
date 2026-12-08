<?php

namespace App\Http\Controllers;
use App\Models\AuditFinding;
use App\Models\FindingRecommendation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FindingController extends Controller
{
    public function index(Request $request)
    {
        $query=AuditFinding::with(['assignment','unit','auditor','recommendations']);
        if ($request->filled('search')) $query->where(fn($q)=>$q->where('number','like','%'.$request->search.'%')->orWhere('title','like','%'.$request->search.'%'));
        if ($request->filled('status')) $query->where('status',$request->status);
        if ($request->filled('unit_id')) $query->where('unit_id',$request->unit_id);
        $items=$query->latest()->paginate(15)->withQueryString();
        return view('findings.index',compact('items'));
    }
    public function create() { return view('findings.create'); }
    public function store(Request $request)
    {
        $data=$request->validate(['audit_assignment_id'=>'required|exists:audit_assignments,id','number'=>'required|unique:audit_findings,number','title'=>'required|max:255','condition'=>'required','criteria'=>'nullable','cause'=>'nullable','impact'=>'nullable','finding_date'=>'required|date','unit_id'=>'required|exists:units,id','auditor_id'=>'required|exists:users,id','risk_level'=>'required','target_date'=>'nullable|date|after_or_equal:finding_date','recommendations'=>'required|array|min:1','recommendations.*'=>'required|string|max:5000']);
        DB::transaction(function() use($data){
            $recommendations=$data['recommendations']; unset($data['recommendations']);
            $finding=AuditFinding::create($data);
            foreach($recommendations as $i=>$text) FindingRecommendation::create(['audit_finding_id'=>$finding->id,'number'=>$finding->number.'-'.$($i+1),'recommendation'=>$text,'target_date'=>$finding->target_date]);
        });
        return redirect()->route('findings.index')->with('success','Temuan dan rekomendasi berhasil disimpan.');
    }
    public function show(AuditFinding $finding) { $finding->load(['assignment','unit','auditor','recommendations.responses','recommendations.actionPlans','recommendations.evidence','histories.user','recommendations.verifications.auditor']); return view('findings.show',compact('finding')); }
    public function edit(AuditFinding $finding) { return view('findings.edit',compact('finding')); }
    public function update(Request $request, AuditFinding $finding)
    {
        $data=$request->validate(['title'=>'required|max:255','condition'=>'required','criteria'=>'nullable','cause'=>'nullable','impact'=>'nullable','finding_date'=>'required|date','unit_id'=>'required|exists:units,id','auditor_id'=>'required|exists:users,id','risk_level'=>'required','target_date'=>'nullable|date']);
        $old=$finding->status; $finding->update($data);
        if($old!==$finding->status) $finding->histories()->create(['to_status'=>$finding->status,'from_status'=>$old,'user_id'=>$request->user()->id,'note'=>'Perubahan data temuan']);
        return redirect()->route('findings.show',$finding)->with('success','Temuan berhasil diperbarui.');
    }
    public function destroy(AuditFinding $finding) { $finding->delete(); return redirect()->route('findings.index')->with('success','Temuan dihapus ke tempat sampah sistem.'); }
}
