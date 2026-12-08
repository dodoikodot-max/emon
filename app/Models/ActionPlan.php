<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class ActionPlan extends Model { use SoftDeletes; protected $fillable=['finding_recommendation_id','auditee_response_id','action','pic','target_date','realized_date','progress','description']; protected function casts():array{return ['target_date'=>'date','realized_date'=>'date','progress'=>'integer'];} }
