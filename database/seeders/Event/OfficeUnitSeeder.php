<?php

namespace Database\Seeders\Event;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OfficeUnitSeeder extends Seeder
{
    public function run(): void
    {
        $officeUnits = [
            [
                'office_name' => 'OFFICE OF THE CITY MAYOR - CITY INFORMATION OFFICE (CIO)',
                'main_office' => 'OFFICE OF THE CITY MAYOR',
                'division' => 'CITY INFORMATION DIVISION',
                'sub_office' => 'OFFICE OF THE CITY MAYOR - CITY INFORMATION OFFICE (CIO)',
            ],
            [
                'office_name' => 'OFFICE OF THE CITY MAYOR - CITY SPORTS OFFICE (CSO)',
                'main_office' => 'OFFICE OF THE CITY MAYOR',
                'division' => 'SPORTS DEVELOPMENT DIVISION',
                'sub_office' => 'OFFICE OF THE CITY MAYOR - CITY SPORTS OFFICE (CSO)',
            ],
            [
                'office_name' => 'OFFICE OF THE CITY MAYOR - TAGUM CITY YOUTH DEVELOPMENT OFFICE (TCYDO)',
                'main_office' => 'OFFICE OF THE CITY MAYOR',
                'division' => 'YOUTH DEVELOPMENT DIVISION',
                'sub_office' => 'OFFICE OF THE CITY MAYOR - TAGUM CITY YOUTH DEVELOPMENT OFFICE (TCYDO)',
            ],
            [
                'office_name' => 'OFFICE OF THE CITY MAYOR - TAGUM CITY BUSINESS AND INCENTIVE CENTER (TCBIC)',
                'main_office' => 'OFFICE OF THE CITY MAYOR',
                'division' => 'TAGUM CITY BUSINESS AND INCENTIVE DIVISION',
                'sub_office' => 'OFFICE OF THE CITY MAYOR - TAGUM CITY BUSINESS AND INCENTIVE CENTER (TCBIC)',
            ],
            [
                'office_name' => 'OFFICE OF THE CITY MAYOR - BUSINESS PERMIT & LICENSING OFFICE',
                'main_office' => 'OFFICE OF THE CITY MAYOR',
                'division' => 'BUSINESS PERMIT AND LICENSING DIVISION',
                'sub_office' => 'OFFICE OF THE CITY MAYOR - BUSINESS PERMIT & LICENSING OFFICE',
            ],
            // [
            //     'office_name' => 'OFFICE OF THE CITY MAYOR - CITY ANTI-DRUG & ABUSE COUNCIL (CADAC)',
            //     'main_office' => 'OFFICE OF THE CITY MAYOR',
            //     'division' => 'CITY ANTI-DRUG ABUSE MANAGEMENT DIVISION',
            //     'sub_office' => 'OFFICE OF THE CITY MAYOR - CITY ANTI-DRUG & ABUSE COUNCIL (CADAC)',
            // ],
            // [
            //     'office_name' => 'OFFICE OF THE CITY MAYOR - INTERNAL AUDIT SERVICES',
            //     'main_office' => 'OFFICE OF THE CITY MAYOR',
            //     'division' => 'INTERNAL AUDIT AND MONITORING DIVISION',
            //     'sub_office' => 'OFFICE OF THE CITY MAYOR - INTERNAL AUDIT SERVICES',
            // ],
            // [
            //     'office_name' => 'OFFICE OF THE CITY MAYOR - BIDS & AWARDS COMMITTEE (BAC) SECRETARIAT',
            //     'main_office' => 'OFFICE OF THE CITY MAYOR',
            //     'division' => 'BIDS AND AWARDS COMMITTEE SECRETARIAT & PROCUREMENT DIVISION',
            //     'sub_office' => 'OFFICE OF THE CITY MAYOR - BIDS & AWARDS COMMITTEE (BAC) SECRETARIAT',
            // ],
            [
                'office_name' => 'OFFICE OF THE CITY ADMINISTRATOR',
                'main_office' => 'OFFICE OF THE CITY ADMINISTRATOR',
                'division' => null,
                'sub_office' => 'OFFICE OF THE CITY ADMINISTRATOR',
            ],
            [
                'office_name' => 'OFFICE OF THE SANGGUNIANG PANLUNGSOD',
                'main_office' => 'OFFICE OF THE SANGGUNIANG PANLUNGSOD',
                'division' => null,
                'sub_office' => 'OFFICE OF THE SANGGUNIANG PANLUNGSOD',
            ],
            [
                'office_name' => 'OFFICE OF THE SECRETARY TO THE SANGGUNIAN',
                'main_office' => 'OFFICE OF THE SECRETARY TO THE SANGGUNIAN',
                'division' => null,
                'sub_office' => 'OFFICE OF THE SECRETARY TO THE SANGGUNIAN',
            ],
        ];

        foreach ($officeUnits as $officeUnit) {
            DB::table('office_units')->updateOrInsert(
                ['office_name' => $officeUnit['office_name']],
                $officeUnit
            );
        }
    }
}
