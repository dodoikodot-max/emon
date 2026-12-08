<?php

namespace App\Http\Controllers;

use App\Models\AuditFinding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    private function query(Request $request)
    {
        $q=AuditFinding::with(['unit','assignment','auditor','recommendations']);
        if($request->user()->role->name==='auditee') $q->where('unit_id',$request->user()->unit_id);
        if($request->filled('year')) $q->whereYear('finding_date',$request->integer('year'));
        if($request->filled('unit_id') && $request->user()->role->name!=='auditee') $q->where('unit_id',$request->integer('unit_id'));
        if($request->filled('status')) $q->where('status',$request->string('status'));
        if($request->filled('type')) $q->whereHas('assignment',fn($a)=>$a->where('type',$request->string('type')));
        return $q;
    }
    public function index(Request $request)
    {
        $items=$this->query($request)->latest()->paginate(25)->withQueryString();
        $units=\App\Models\Unit::orderBy('name')->get();
        $summary=['total'=>(clone $this->query($request))->count(),'pantau'=>(clone $this->query($request))->where('status','PANTAU')->count(),'selesai'=>(clone $this->query($request))->where('status','SELESAI')->count(),'overdue'=>(clone $this->query($request))->where('status','!=','SELESAI')->whereDate('target_date','<',now())->count()];
        return view('reports.index',compact('items','units','summary'));
    }
    public function export(Request $request,string $format)
    {
        abort_unless(in_array($format,['csv','excel','pdf','print'],true),404);
        $items=$this->query($request)->orderBy('number')->get();
        if($format==='csv') return new StreamedResponse(function()use($items){$out=fopen('php://output','w');fputcsv($out,['Nomor Temuan','Judul','Unit Kerja','Pemeriksaan','Tahun','Risiko','Target','Status','Jumlah Rekomendasi']);foreach($items as $f)fputcsv($out,[$f->number,$f->title,$f->unit?->name,$f->assignment?->name,$f->assignment?->year,$f->risk_level,$f->target_date?->format('Y-m-d'),$f->status,$f->recommendations->count()]);fclose($out);},200,['Content-Type'=>'text/csv; charset=UTF-8','Content-Disposition'=>'attachment; filename="laporan-temuan.csv"']);
        if($format==='excel') return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\FindingsExport($items),'laporan-temuan.xlsx');
        if($format==='pdf') return \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.print',compact('items'))->setPaper('a4','landscape')->download('laporan-temuan.pdf');
        return view('reports.print',compact('items'));
    }
}
