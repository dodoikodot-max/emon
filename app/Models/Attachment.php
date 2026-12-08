<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Attachment extends Model { use SoftDeletes; protected $fillable=['attachable_type','attachable_id','original_name','stored_path','mime_type','size']; }
