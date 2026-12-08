<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class FindingStatusHistory extends Model { protected $fillable=['audit_finding_id','finding_recommendation_id','from_status','to_status','note','user_id']; public function user(){return $this->belongsTo(User::class);} }
