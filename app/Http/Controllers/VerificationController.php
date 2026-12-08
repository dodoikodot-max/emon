<?php

namespace App\Http\Controllers;

use App\Models\AuditFinding;
use App\Models\AuditorVerification;
use App\Models\FindingRecommendation;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VerificationController extends Controller
{
    public function index(Request $request)
    {
        $query = FindingRecommendation::with(['finding.unit','finding.assignment','responses.user','evidence','verifications.auditor']);
        if ($request->filled('status')) $query->where('status',$request->string('status'));
        if ($request->user()->role->name === 'auditor') $query->whereHas('finding',fn($q)=>$q->where('auditor_id',$request->user()->id));
        $items = $query->where('status','Menunggu Verifikasi')->latest()->paginate(20)->withQueryString();
        return view('verifications.index',compact('items'));
    }

    public function store(Request $request, FindingRecommendation $recommendation)
    {
        abort_unless($request->user()->role->name === 'administrator' || ($request->user()->role->name === 'auditor' && $recommendation->finding->auditor_id === $request->user()->id),403);
        $data = $request->validate([
            'result'=>['required','in:DITERIMA,DIKEMBALIKAN,DITOLAK,PANTAU,SELESAI'],
            'notes'=>['required','string','min:5','max:10000'],
        ]);
        DB::transaction(function() use ($request,$recommendation,$data) {
            $response = $recommendation->responses()->latest('submitted_at')->first();
            AuditorVerification::create([
                'finding_recommendation_id'=>$recommendation->id,'auditee_response_id'=>$response?->id,
                'auditor_id'=>$request->user()->id,'result'=>$data['result'],'notes'=>$data['notes'],'verified_at'=>now(),
            ]);
            $toStatus = match($data['result']) {
                'SELESAI'=>'SELESAI', 'PANTAU','DITERIMA'=>'PANTAU', default=>'Perlu Perbaikan'
            };
            $from = $recommendation->status;
            $recommendation->update(['status'=>$toStatus]);
            $finding = $recommendation->finding()->lockForUpdate()->first();
            $statuses = $finding->recommendations()->pluck('status');
            if ($statuses->every(fn($s)=>$s==='SELESAI')) $findingStatus='SELESAI';
            elseif ($statuses->every(fn($s)=>in_array($s,['SELESAI','PANTAU'],true)) && $statuses->contains('PANTAU')) $findingStatus='PANTAU';
            elseif ($statuses->contains('Menunggu Verifikasi')) $findingStatus='Menunggu Verifikasi';
            elseif ($statuses->contains('Perlu Perbaikan')) $findingStatus='Perlu Perbaikan';
            elseif ($statuses->contains('Dalam Proses')) $findingStatus='Dalam Proses';
            else $findingStatus='Belum Ditindaklanjuti';
            $finding->update(['status'=>$findingStatus]);
            $finding->histories()->create(['finding_recommendation_id'=>$recommendation->id,'from_status'=>$from,'to_status'=>$toStatus,'note'=>$data['notes'],'user_id'=>$request->user()->id]);
            $unitUsers = \App\Models\User::where('unit_id',$finding->unit_id)->whereHas('role',fn($q)=>$q->where('name','auditee'))->get();
            foreach($unitUsers as $user) Notification::create(['user_id'=>$user->id,'type'=>'verification_result','title'=>'Hasil verifikasi Auditor','message'=>'Rekomendasi '.$recommendation->number.' berstatus '.$toStatus.'. '.$data['notes'],'url'=>route('unit-findings.index')]);
        });
        return back()->with('success','Hasil verifikasi tersimpan dalam histori.');
    }
}
