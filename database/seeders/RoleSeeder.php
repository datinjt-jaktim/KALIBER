<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;

class RoleSeeder extends Seeder
{
    public function run(): void {
        $super = Role::firstOrCreate(['name'=>'super-admin']);
        $kec = Role::firstOrCreate(['name'=>'admin-kecamatan']);
        $viewer = Role::firstOrCreate(['name'=>'viewer']);

        $u = User::firstOrCreate(['email'=>'admin@kaliber25.test'], ['name'=>'Admin','password'=>bcrypt('password')]);
        $u->assignRole($super);
    }
}
