<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class AuditFinding extends Model { use SoftDeletes; protected $fillable=['audit_assignment_id','number','title','condition','criteria','cause','impact','finding_date','unit_id','auditor_id','risk_level','target_date','status']; protected function casts():array{return ['finding_date'=>'date','target_date'=>'date'];} public function assignment(){return $this->belongsTo(AuditAssignment::class,'audit_assignment_id');} public function unit(){return $this->belongsTo(Unit::class);} public function auditor(){return $this->belongsTo(User::class,'auditor_id');} public function recommendations(){return $this->hasMany(FindingRecommendation::class,'audit_finding_id');} public function histories(){return $this->hasMany(FindingStatusHistory::class,'audit_finding_id');} }
