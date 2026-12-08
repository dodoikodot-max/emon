<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class AuditeeResponse extends Model { use SoftDeletes; protected $fillable=['finding_recommendation_id','user_id','response','steps_taken','description','submitted_at']; protected function casts():array{return ['submitted_at'=>'datetime'];} public function recommendation(){return $this->belongsTo(FindingRecommendation::class,'finding_recommendation_id');} public function user(){return $this->belongsTo(User::class);} }
