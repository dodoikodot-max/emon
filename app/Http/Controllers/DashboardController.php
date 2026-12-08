<?php

namespace App\Http\Controllers;
use App\Models\AuditFinding;
use App\Models\FindingRecommendation;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditFinding::query();
        if ($request->user()->role->name === 'auditee') {
            $query->where('unit_id', $request->user()->unit_id);
        }
        if ($request->filled('year')) $query->whereYear('finding_date', $request->year);
        if ($request->filled('unit_id')) $query->where('unit_id', $request->unit_id);
        if ($request->filled('status')) $query->where('status', $request->status);

        $findings = (clone $query)->with(['unit','auditor','recommendations'])->latest()->paginate(15);
        $stats = [
            'total'=>(clone $query)->count(),
            'belum'=>(clone $query)->where('status','Belum Ditindaklanjuti')->count(),
            'proses'=>(clone $query)->whereIn('status',['Dalam Proses','Perlu Perbaikan'])->count(),
            'verifikasi'=>(clone $query)->where('status','Menunggu Verifikasi')->count(),
            'pantau'=>(clone $query)->where('status','PANTAU')->count(),
            'selesai'=>(clone $query)->where('status','SELESAI')->count(),
            'terlambat'=>(clone $query)->whereNull('deleted_at')->where('status','!=','SELESAI')->where(function($q){$q->whereDate('target_date','<',now())->orWhereHas('recommendations',fn($r)=>$r->whereDate('target_date','<',now())->where('status','!=','SELESAI'));})->count(),
        ];
        $percentage = $stats['total'] ? round($stats['selesai']/$stats['total']*100,1) : 0;
        $byUnit = (clone $query)->join('units','units.id','=','audit_findings.unit_id')->selectRaw('units.name, count(*) as total')->groupBy('units.name')->pluck('total','name');
        $byYear = (clone $query)->selectRaw('YEAR(finding_date) as year, count(*) as total')->groupBy('year')->pluck('total','year');

        return view('dashboard.'.($request->user()->role->name === 'auditee' ? 'auditee' : 'auditor'), compact('stats','percentage','findings','byUnit','byYear'));
    }
}
