<?php

namespace App\Http\Controllers;
use App\Models\AuditAssignment;
use App\Models\AuditFinding;
use App\Models\FindingRecommendation;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FindingController extends Controller
{
    public function index(Request $request) { $query=AuditFinding::with(['assignment','unit','auditor','recommendations']); if($request->filled('search'))$query->where(fn($q)=>$q->where('number','like','%'.$request->search.'%')->orWhere('title','like','%'.$request->search.'%')); if($request->filled('status'))$query->where('status',$request->status); if($request->filled('unit_id'))$query->where('unit_id',$request->integer('unit_id')); $items=$query->latest()->paginate(15)->withQueryString(); return view('findings.index',compact('items')); }
    public function create() { $assignments=AuditAssignment::where('status','Published')->orWhere('status','Draft')->orderByDesc('year')->get(); $units=Unit::where('is_active',true)->orderBy('name')->get(); $auditors=User::whereHas('role',fn($q)=>$q->whereIn('name',['auditor','administrator']))->get(); return view('findings.form',compact('assignments','units','auditors')); }
    public function store(Request $request) { $data=$this->validated($request); DB::transaction(function()use($data){$texts=$data['recommendations'];unset($data['recommendations']);$finding=AuditFinding::create($data);foreach($texts as $i=>$text)FindingRecommendation::create(['audit_finding_id'=>$finding->id,'number'=>$finding->number.'-'.($i+1),'recommendation'=>$text,'target_date'=>$finding->target_date]);$finding->histories()->create(['to_status'=>$finding->status,'note'=>'Temuan dibuat','user_id'=>auth()->id()]);}); return redirect()->route('findings.index')->with('success','Temuan dan rekomendasi berhasil disimpan.'); }
    public function show(AuditFinding $finding) { $finding->load(['assignment','unit','auditor','recommendations.responses.user','recommendations.actionPlans','recommendations.evidence','histories.user','recommendations.verifications.auditor']); return view('findings.show',compact('finding')); }
    public function edit(AuditFinding $finding) { abort_if($finding->recommendations()->whereIn('status',['Menunggu Verifikasi','SELESAI'])->exists(),403,'Temuan terkunci setelah tindak lanjut masuk atau diverifikasi.'); $assignments=AuditAssignment::all();$units=Unit::where('is_active',true)->get();$auditors=User::whereHas('role',fn($q)=>$q->whereIn('name',['auditor','administrator']))->get();return view('findings.form',compact('finding','assignments','units','auditors')); }
    public function update(Request $request, AuditFinding $finding) { abort_if($finding->recommendations()->whereIn('status',['Menunggu Verifikasi','SELESAI'])->exists(),403);$data=$this->validated($request,$finding,true);unset($data['recommendations'],$data['audit_assignment_id']);$finding->update($data);return redirect()->route('findings.show',$finding)->with('success','Temuan berhasil diperbarui.'); }
    public function destroy(AuditFinding $finding) { abort_if($finding->recommendations()->whereIn('status',['Menunggu Verifikasi','SELESAI'])->exists(),403);$finding->delete();return redirect()->route('findings.index')->with('success','Temuan dipindahkan ke trash.'); }
    private function validated(Request $request,?AuditFinding $finding=null,bool $update=false):array { $rules=['number'=>'required|max:100|unique:audit_findings,number'.($finding?','.$finding->id:''),'audit_assignment_id'=>'required|exists:audit_assignments,id','title'=>'required|max:255','condition'=>'required|string','criteria'=>'nullable|string','cause'=>'nullable|string','impact'=>'nullable|string','finding_date'=>'required|date','unit_id'=>'required|exists:units,id','auditor_id'=>'required|exists:users,id','risk_level'=>'required|in:Rendah,Sedang,Tinggi,Sangat Tinggi','target_date'=>'nullable|date|after_or_equal:finding_date']; if(!$update){$rules['recommendations']='required|array|min:1';$rules['recommendations.*']='required|string|max:5000';} return $request->validate($rules); }
}
