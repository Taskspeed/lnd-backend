<?php

namespace Database\Seeders\Event;

use App\Models\Event\Office;

use Illuminate\Database\Seeder;

class OfficeSeeder extends Seeder
{
    public function run(): void
    {
        $offices = [
            ['office_name' => 'OFFICE OF THE CITY ADMINISTRATOR'],
            ['office_name' => 'OFFICE OF THE CITY ACCOUNTANT'],
            ['office_name' => 'OFFICE OF THE CITY AGRICULTURIST'],
            ['office_name' => 'OFFICE OF THE CITY ARCHITECT'],
            ['office_name' => 'OFFICE OF THE CITY ASSESSOR'],
            ['office_name' => 'OFFICE OF THE CITY BUDGET OFFICER'],
            ['office_name' => 'OFFICE OF THE CITY CIVIL REGISTRAR'],
            ['office_name' => 'OFFICE OF THE CITY DISASTER RISK REDUCTION AND MANAGEMENT OFFICER'],
            ['office_name' => 'OFFICE OF THE CITY ECONOMIC ENTERPRISES MANAGER'],
            ['office_name' => 'OFFICE OF THE CITY ENGINEER'],
            ['office_name' => 'OFFICE OF THE CITY ENVIRONMENT AND NATURAL RESOURCES OFFICER'],
            ['office_name' => 'OFFICE OF THE CITY GENERAL SERVICES OFFICER'],
            ['office_name' => 'OFFICE OF THE CITY HEALTH OFFICER'],
            ['office_name' => 'OFFICE OF THE CITY HOUSING AND LAND MANAGEMENT OFFICER'],
            ['office_name' => 'OFFICE OF THE CITY HUMAN RESOURCE MANAGEMENT OFFICER'],
            ['office_name' => 'OFFICE OF THE CITY INFORMATION AND COMMUNICATIONS TECHNOLOGY MANAGEMENT OFFICER'],
            ['office_name' => 'OFFICE OF THE CITY LEGAL OFFICER'],
            ['office_name' => 'OFFICE OF THE CITY MAYOR'],
            ['office_name' => 'OFFICE OF THE CITY PLANNING AND DEVELOPMENT COORDINATOR'],
            ['office_name' => 'OFFICE OF THE CITY PUBLIC EMPLOYMENT SERVICES AND CAPABILITY DEVELOPMENT OFFICER'],
            ['office_name' => 'OFFICE OF THE CITY SOCIAL WELFARE AND DEVELOPMENT OFFICER'],
            ['office_name' => 'OFFICE OF THE CITY TOURISM, ARTS, CULTURE AND HERITAGE MANAGEMENT OFFICER'],
            ['office_name' => 'OFFICE OF THE CITY TREASURER'],
            ['office_name' => 'OFFICE OF THE CITY VETERINARIAN'],
            ['office_name' => 'OFFICE OF THE CITY VICE MAYOR / SANGGUNIANG PANLUNGSOD'],

            // MAYOR
            ['office_name' => 'CMO - BUSINESS PERMIT & LICENSING DIVISION'],
            ['office_name' => 'CMO - CITY EDUCATION AND DEVELOPMENT DIVISION'],
            ['office_name' => 'CMO - CITY INFORMATION OFFICE'],
            ['office_name' => 'CMO - GENDER AND DEVELOPMENT (SOCIAL SERVICES)'],
            ['office_name' => 'CMO- TAGUM CITY YOUTH OFFICE'],
            ['office_name' => 'CMO- TAGUM CITY SPORTS OFFICE'],
            ['office_name' => 'CMO - TAGUM CITY BUSINESS & INCENTIVES CENTER'],


            // ['office_name' => 'OFFICE OF THE CITY MAYOR - CITY ANTI-DRUG & ABUSE COUNCIL (CADAC)'],
            // ['office_name' => 'OFFICE OF THE CITY MAYOR - INTERNAL AUDIT SERVICES'],
            // ['office_name' => 'OFFICE OF THE CITY MAYOR - BIDS & AWARDS COMMITTEE (BAC) SECRETARIAT'],


            // VICE MAYOR
            ['office_name' => 'OFFICE OF THE SANGGUNIANG PANLUNGSOD'],
            ['office_name' => 'OFFICE OF THE SECRETARY TO THE SANGGUNIAN'],


            // administrator
            ['office_name' => 'CMO - BIDS & AWARDS COMMITTEE SECRETARIAT AND PROCUREMENT'],

            ['office_name' => 'CMO - INTERNAL AUDIT SERVICES DIVISION'],
            ['office_name' => 'CMO - INTERNAL AUDIT SERVICES DIVISION'],

            //ceo
            ['office_name' => 'CEO - ADMINISTRATIVE AND SUPPORT SERVICES DIVISION'],
            ['office_name' => 'CEO - BUILDING AND INDUSTRIAL SAFETY DIVISION'],
            ['office_name' => 'CEO - CONSTRUCTION DIVISION'],
            ['office_name' => 'CEO - ELECTRICAL AND INSTALLATION MAINTENANCE DIVISION'],
            ['office_name' => 'CEO - MAINTENANCE DIVISION'],
            ['office_name' => 'CEO - MOTORPOOL DIVISION'],
            ['office_name' => 'CEO - MOTORPOOL DIVISION'],
        ];

        foreach ($offices as $office) {
            Office::firstOrCreate($office);
        }
    }
}
