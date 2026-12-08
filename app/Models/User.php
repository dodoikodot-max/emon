<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use SoftDeletes;
    protected $fillable = ['unit_id','role_id','employee_id','name','email','password','must_change_password','is_active','last_login_at'];
    protected $hidden = ['password','remember_token'];
    protected function casts(): array { return ['must_change_password'=>'boolean','is_active'=>'boolean','last_login_at'=>'datetime','password'=>'hashed']; }
    public function role() { return $this->belongsTo(Role::class); }
    public function unit() { return $this->belongsTo(Unit::class); }
}
