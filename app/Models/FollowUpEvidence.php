<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class FollowUpEvidence extends Model { use SoftDeletes; protected $fillable=['finding_recommendation_id','auditee_response_id','title','original_name','stored_path','mime_type','size']; }
