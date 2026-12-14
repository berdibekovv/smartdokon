<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder {
 public function run(): void {
  $admin = User::where('username','admin')->first();
  if (!$admin) {
   User::create(['full_name'=>'Administrator','username'=>'admin','password'=>Hash::make('admin123'),'role'=>'admin']);
  } elseif (!str_starts_with($admin->password, '$2y$')) {
   $admin->update(['password'=>Hash::make($admin->password)]);
  }
  foreach(['Oziq-ovqat','Ichimliklar','Maishiy buyumlar'] as $name){ DB::table('categories')->insertOrIgnore(['name'=>$name,'created_at'=>now(),'updated_at'=>now()]); }
  foreach(['shop_name'=>'SmartDo‘kon','shop_address'=>'','shop_phone'=>'','currency'=>'so‘m'] as $key=>$value){ DB::table('settings')->insertOrIgnore(['setting_key'=>$key,'setting_value'=>$value,'created_at'=>now(),'updated_at'=>now()]); }
 }
}
