<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          Storage::disk('public')->makeDirectory('logos');

       
        Company::factory(20)->create()->each(function ($company) {
            try {
               
                $image = file_get_contents('https://picsum.photos/200');
                $filename = 'logos/' . time() . '.jpg';
                Storage::disk('public')->put($filename, $image);
                $company->update(['logo' => $filename]);
            } catch (\Throwable $e) {
            }
        });
    }
}
