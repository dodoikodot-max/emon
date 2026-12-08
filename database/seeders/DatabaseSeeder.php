<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $permissions=['users.manage'=>'Manage users','findings.manage'=>'Manage findings','followups.submit'=>'Submit follow-ups','verifications.manage'=>'Verify follow-ups','reports.view'=>'View reports','master.manage'=>'Manage master data'];
        foreach($permissions as $name=>$label) Permission::firstOrCreate(['name'=>$name],['label'=>$label]);
        $roles=[];
        foreach(['administrator'=>'Administrator','auditor'=>'Auditor / DAI','auditee'=>'Auditee / Unit Kerja'] as $name=>$label) $roles[$name]=Role::firstOrCreate(['name'=>$name],['label'=>$label]);
        $roles['administrator']->permissions()->sync(Permission::all()->pluck('id'));
        $roles['auditor']->permissions()->sync(Permission::whereIn('name',['findings.manage','verifications.manage','reports.view'])->pluck('id'));
        $roles['auditee']->permissions()->sync(Permission::whereIn('name',['followups.submit','reports.view'])->pluck('id'));
        $unit=Unit::firstOrCreate(['code'=>'KP'],['name'=>'Kantor Pusat','type'=>'Kantor Pusat','is_active'=>true]);
        User::firstOrCreate(['email'=>'admin@emon.local'],['name'=>'Administrator Demo','unit_id'=>$unit->id,'role_id'=>$roles['administrator']->id,'password'=>Hash::make('ChangeMe123!'),'must_change_password'=>true,'is_active'=>true]);
        User::firstOrCreate(['email'=>'auditor@emon.local'],['name'=>'Auditor Demo','unit_id'=>$unit->id,'role_id'=>$roles['auditor']->id,'password'=>Hash::make('ChangeMe123!'),'must_change_password'=>true,'is_active'=>true]);
        User::firstOrCreate(['email'=>'auditee@emon.local'],['name'=>'Auditee Demo','unit_id'=>$unit->id,'role_id'=>$roles['auditee']->id,'password'=>Hash::make('ChangeMe123!'),'must_change_password'=>true,'is_active'=>true]);
    }
}
