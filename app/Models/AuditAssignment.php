<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class AuditAssignment extends Model { use SoftDeletes; protected $fillable=['number','name','type','year','period','unit_id','start_date','end_date','team_lead_id','description','status']; protected function casts(): array{return ['start_date'=>'date','end_date'=>'date'];} public function unit(){return $this->belongsTo(Unit::class);} public function teamLead(){return $this->belongsTo(User::class,'team_lead_id');} public function findings(){return $this->hasMany(AuditFinding::class);} }
