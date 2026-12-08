<?php

namespace App\Http\Controllers;

use App\Models\ActionPlan;
use App\Models\AuditFinding;
use App\Models\AuditeeResponse;
use App\Models\FindingRecommendation;
use App\Models\Notification;
use App\Models\FollowUpEvidence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class FollowUpController extends Controller
{
    public function unitIndex(Request $request)
    {
        $items = AuditFinding::where('unit_id', $request->user()->unit_id)
            ->with(['assignment','recommendations.responses','recommendations.verifications'])
            ->latest()->paginate(15);
        return view('follow-ups.index', compact('items'));
    }

    public function monitoring(Request $request)
    {
        $query = AuditFinding::with(['unit','assignment','recommendations.responses','recommendations.verifications']);
        if ($request->filled('unit_id')) $query->where('unit_id', $request->integer('unit_id'));
        if ($request->filled('status')) $query->where('status', $request->string('status'));
        if ($request->filled('year')) $query->whereYear('finding_date', $request->integer('year'));
        $items = $query->latest()->paginate(20)->withQueryString();
        $units = \App\Models\Unit::where('is_active', true)->orderBy('name')->get();
        return view('monitoring.index', compact('items','units'));
    }

    public function create(Request $request, FindingRecommendation $recommendation)
    {
        $this->authorizeUnit($request, $recommendation);
        abort_if(in_array($recommendation->status, ['SELESAI','PANTAU'], true), 403, 'Rekomendasi telah diverifikasi dan tidak dapat diubah.');
        $recommendation->load('finding','responses','actionPlans','evidence');
        return view('follow-ups.create', compact('recommendation'));
    }

    public function store(Request $request, FindingRecommendation $recommendation)
    {
        $this->authorizeUnit($request, $recommendation);
        abort_if(in_array($recommendation->status, ['SELESAI','PANTAU'], true), 403);
        $data = $request->validate([
            'response' => ['required','string','max:10000'], 'steps_taken' => ['nullable','string','max:10000'],
            'action' => ['required','string','max:10000'], 'pic' => ['required','string','max:255'],
            'target_date' => ['required','date'], 'realized_date' => ['nullable','date'],
            'progress' => ['required','integer','between:0,100'], 'description' => ['nullable','string','max:10000'],
            'evidence.*' => ['nullable','file','mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png,txt','max:10240'],
        ]);
        $response = DB::transaction(function () use ($request, $data, $recommendation) {
            $response = AuditeeResponse::create([
                'finding_recommendation_id'=>$recommendation->id, 'user_id'=>$request->user()->id,
                'response'=>$data['response'], 'steps_taken'=>$data['steps_taken'] ?? null,
                'description'=>$data['description'] ?? null, 'submitted_at'=>now(),
            ]);
            ActionPlan::create([
                'finding_recommendation_id'=>$recommendation->id, 'auditee_response_id'=>$response->id,
                'action'=>$data['action'], 'pic'=>$data['pic'], 'target_date'=>$data['target_date'],
                'realized_date'=>$data['realized_date'] ?? null, 'progress'=>$data['progress'],
                'description'=>$data['description'] ?? null,
            ]);
            foreach ($request->file('evidence', []) as $file) {
                $path = $file->store('audit-evidence/'.$recommendation->id, 'private');
                FollowUpEvidence::create([
                    'finding_recommendation_id'=>$recommendation->id, 'auditee_response_id'=>$response->id,
                    'title'=>pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                    'original_name'=>$file->getClientOriginalName(), 'stored_path'=>$path,
                    'mime_type'=>$file->getMimeType() ?: 'application/octet-stream', 'size'=>$file->getSize(),
                ]);
            }
            $old = $recommendation->status;
            $recommendation->update(['status'=>'Menunggu Verifikasi']);
            $finding = $recommendation->finding;
            $finding->update(['status'=>'Menunggu Verifikasi']);
            $finding->histories()->create(['finding_recommendation_id'=>$recommendation->id,'from_status'=>$old,'to_status'=>'Menunggu Verifikasi','note'=>'Auditee mengirim tindak lanjut dan bukti.','user_id'=>$request->user()->id]);
            Notification::create(['user_id'=>$finding->auditor_id,'type'=>'follow_up_submitted','title'=>'Tindak lanjut baru','message'=>'Tindak lanjut '.$recommendation->number.' menunggu verifikasi.','url'=>route('verifications.index')]);
            return $response;
        });
        return redirect()->route('unit-findings.index')->with('success','Tindak lanjut berhasil dikirim dan menunggu verifikasi Auditor.');
    }

    private function authorizeUnit(Request $request, FindingRecommendation $recommendation): void
    {
        abort_unless($request->user()->unit_id && $recommendation->finding()->where('unit_id',$request->user()->unit_id)->exists(), 404);
    }
}
