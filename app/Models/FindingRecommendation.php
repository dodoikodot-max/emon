<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class FindingRecommendation extends Model { use SoftDeletes; protected $fillable=['audit_finding_id','number','recommendation','target_date','status']; protected function casts():array{return ['target_date'=>'date'];} public function finding(){return $this->belongsTo(AuditFinding::class,'audit_finding_id');} public function responses(){return $this->hasMany(AuditeeResponse::class,'finding_recommendation_id');} public function actionPlans(){return $this->hasMany(ActionPlan::class,'finding_recommendation_id');} public function evidence(){return $this->hasMany(FollowUpEvidence::class,'finding_recommendation_id');} public function verifications(){return $this->hasMany(AuditorVerification::class,'finding_recommendation_id');} public function histories(){return $this->hasMany(FindingStatusHistory::class,'finding_recommendation_id');} }
