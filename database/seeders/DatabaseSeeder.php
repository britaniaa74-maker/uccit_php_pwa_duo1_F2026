<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use App\Models\{Course,Staff,User};
class DatabaseSeeder extends Seeder {
 public function run(): void {
  foreach(json_decode(file_get_contents(__DIR__.'/data/courses.json'),true) as $row) Course::updateOrCreate(['code'=>$row['code']],$row);
  foreach(json_decode(file_get_contents(__DIR__.'/data/staff.json'),true) as $row) {
   Storage::disk('public')->put('staff/'.$row['photo'],file_get_contents(__DIR__.'/data/photos/'.$row['photo']));
   $row['photo']='staff/'.$row['photo']; Staff::updateOrCreate(['email'=>$row['email']],$row);
  }
  User::firstOrCreate(['email'=>'admin@itportal.com'],['name'=>'IT Portal Administration','password'=>Hash::make('Admin@12345')]);
 }
}
