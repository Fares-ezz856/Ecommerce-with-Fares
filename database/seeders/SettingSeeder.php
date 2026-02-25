<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $setting=Setting::first();
        if(!$setting){
            $setting=Setting::create([
            'about'=>'Fares Aboelezz is a dedicated PHP Laravel backend developer with solid experience in building efficient and scalable web applications. He has a strong foundation in core web technologies, including HTML, CSS, and JavaScript, which allows him to create seamless integrations between the frontend and backend. Fares is passionate about writing clean, maintainable code and continually improving his skills to deliver high-quality solutions.',
            'country'=>'Egypt',
            'city'=>'El-Mahalla El-Kobra',
            'street'=>'Al-Amin',
            'email'=>'aboelezzfares8@gmail.com',
            'phone'=>'01112234687',
            ]);
        }
    
    }
}
