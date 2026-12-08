<?php

namespace App\Exports;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
class FindingsExport implements FromCollection, WithHeadings
{
    public function __construct(private Collection $items) {}
    public function collection(): Collection { return $this->items->map(fn($f)=>[$f->number,$f->title,$f->unit?->name,$f->assignment?->name,$f->assignment?->year,$f->risk_level,$f->target_date?->format('Y-m-d'),$f->status,$f->recommendations->count()]); }
    public function headings(): array { return ['Nomor Temuan','Judul','Unit Kerja','Pemeriksaan','Tahun','Risiko','Target','Status','Jumlah Rekomendasi']; }
}
