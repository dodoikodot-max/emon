<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class AuditorVerification extends Model { use SoftDeletes; protected $fillable=['finding_recommendation_id','auditee_response_id','auditor_id','result','notes','verified_at']; protected function casts():array{return ['verified_at'=>'datetime'];} public function auditor(){return $this->belongsTo(User::class,'auditor_id');} }
