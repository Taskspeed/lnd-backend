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

            // CMO - START 


            // CMO - END


            // CEO -- START

            // CEO -- END


            // MAIN OFFICE  START
            [
                'office_name' => 'OFFICE OF THE CITY ACCOUNTANT',
                'main_office' => 'OFFICE OF THE CITY ACCOUNTANT',
                'division' => null,
                'sub_office' => 'OFFICE OF THE CITY ACCOUNTANT',
            ],
            [
                'office_name' => 'OFFICE OF THE CITY ADMINISTRATOR',
                'main_office' => 'OFFICE OF THE CITY ADMINISTRATOR',
                'division' => null,
                'sub_office' => 'OFFICE OF THE CITY ADMINISTRATOR',
            ],
            [
                'office_name' => 'CMO - BIDS & AWARDS COMMITTEE SECRETARIAT AND PROCUREMENT',
                'main_office' => 'OFFICE OF THE CITY ADMINISTRATOR',
                'division' => 'BIDS AND AWARDS COMMITTEE SECRETARIAT & PROCUREMENT DIVISION',
                'sub_office' => 'CMO - BIDS & AWARDS COMMITTEE SECRETARIAT AND PROCUREMENT',
            ],

            [
                'office_name' => 'CMO - INTERNAL AUDIT SERVICES DIVISION',
                'main_office' => 'OFFICE OF THE CITY ADMINISTRATOR',
                'division' => 'INTERNAL AUDIT AND MONITORING DIVISION',
                'sub_office' => 'CMO - INTERNAL AUDIT SERVICES DIVISION',
            ],


            [
                'office_name' => 'OFFICE OF THE CITY AGRICULTURIST',
                'main_office' => 'OFFICE OF THE CITY AGRICULTURIST',
                'division' => null,
                'sub_office' => 'OFFICE OF THE CITY AGRICULTURIST',
            ],
            [
                'office_name' => 'OFFICE OF THE CITY ARCHITECT',
                'main_office' => 'OFFICE OF THE CITY ARCHITECT',
                'division' => null,
                'sub_office' => 'OFFICE OF THE CITY ARCHITECT',
            ],
            [
                'office_name' => 'OFFICE OF THE CITY ASSESSOR',
                'main_office' => 'OFFICE OF THE CITY ASSESSOR',
                'division' => null,
                'sub_office' => 'OFFICE OF THE CITY ASSESSOR',
            ],
            [
                'office_name' => 'OFFICE OF THE CITY BUDGET OFFICER',
                'main_office' => 'OFFICE OF THE CITY BUDGET OFFICER',
                'division' => null,
                'sub_office' => 'OFFICE OF THE CITY BUDGET OFFICER',
            ],
            [
                'office_name' => 'OFFICE OF THE CITY CIVIL REGISTRAR',
                'main_office' => 'OFFICE OF THE CITY CIVIL REGISTRAR',
                'division' => null,
                'sub_office' => 'OFFICE OF THE CITY CIVIL REGISTRAR',
            ],
            [
                'office_name' => 'OFFICE OF THE CITY DISASTER RISK REDUCTION AND MANAGEMENT OFFICER',
                'main_office' => 'OFFICE OF THE CITY DISASTER RISK REDUCTION AND MANAGEMENT OFFICER',
                'division' => null,
                'sub_office' => 'OFFICE OF THE CITY DISASTER RISK REDUCTION AND MANAGEMENT OFFICER',
            ],

            [
                'office_name' => 'OFFICE OF THE CITY ECONOMIC ENTERPRISES MANAGER',
                'main_office' => 'OFFICE OF THE CITY ECONOMIC ENTERPRISES MANAGER',
                'division' => null,
                'sub_office' => 'OFFICE OF THE CITY ECONOMIC ENTERPRISES MANAGER',
            ],

            [
                'office_name' => 'OFFICE OF THE CITY ENGINEER',
                'main_office' => 'OFFICE OF THE CITY ENGINEER',
                'division' => null,
                'sub_office' => 'OFFICE OF THE CITY ENGINEER',
            ],
            [
                'office_name' => 'CEO - ADMINISTRATIVE AND SUPPORT SERVICES DIVISION',
                'main_office' => 'OFFICE OF THE CITY ENGINEER',
                'division' => 'ADMINISTRATIVE AND SUPPORT SERVICES DIVISION',
                'sub_office' => 'CEO - ADMINISTRATIVE AND SUPPORT SERVICES DIVISION',
            ],

            [
                'office_name' => 'CEO - BUILDING AND INDUSTRIAL SAFETY DIVISION',
                'main_office' => 'OFFICE OF THE CITY ENGINEER',
                'division' => 'BUILDING AND INDUSTRIAL SAFETY DIVISION',
                'sub_office' => 'CEO - BUILDING AND INDUSTRIAL SAFETY DIVISION',
            ],

            [
                'office_name' => 'CEO - CONSTRUCTION DIVISION',
                'main_office' => 'OFFICE OF THE CITY ENGINEER',
                'division' => 'CONSTRUCTION DIVISION',
                'sub_office' => 'CEO - CONSTRUCTION DIVISION',
            ],

            [
                'office_name' => 'CEO - ELECTRICAL AND INSTALLATION MAINTENANCE DIVISION',
                'main_office' => 'OFFICE OF THE CITY ENGINEER',
                'division' => 'ELECTRICAL INSTALLATION AND MAINTENANCE DIVISION',
                'sub_office' => 'CEO - ELECTRICAL AND INSTALLATION MAINTENANCE DIVISION',
            ],

            [
                'office_name' => 'CEO - MAINTENANCE DIVISION',
                'main_office' => 'OFFICE OF THE CITY ENGINEER',
                'division' => 'MAINTENANCE DIVISION',
                'sub_office' => 'CEO - MAINTENANCE DIVISION',
            ],

            [
                'office_name' => 'CEO - MOTORPOOL DIVISION',
                'main_office' => 'OFFICE OF THE CITY ENGINEER',
                'division' => 'MOTORPOOL DIVISION',
                'sub_office' => 'CEO - MOTORPOOL DIVISION',
            ],



            [
                'office_name' => 'OFFICE OF THE CITY ENVIRONMENT AND NATURAL RESOURCES OFFICER',
                'main_office' => 'OFFICE OF THE CITY ENVIRONMENT AND NATURAL RESOURCES OFFICER',
                'division' => null,
                'sub_office' => 'OFFICE OF THE CITY ENVIRONMENT AND NATURAL RESOURCES OFFICER',
            ],
            [
                'office_name' => 'OFFICE OF THE CITY GENERAL SERVICES OFFICER',
                'main_office' => 'OFFICE OF THE CITY GENERAL SERVICES OFFICER',
                'division' => null,
                'sub_office' => 'OFFICE OF THE CITY GENERAL SERVICES OFFICER',
            ],
            [
                'office_name' => 'OFFICE OF THE CITY HEALTH OFFICER',
                'main_office' => 'OFFICE OF THE CITY HEALTH OFFICER',
                'division' => null,
                'sub_office' => 'OFFICE OF THE CITY HEALTH OFFICER',
            ],

            [
                'office_name' => 'OFFICE OF THE CITY HOUSING AND LAND MANAGEMENT OFFICER',
                'main_office' => 'OFFICE OF THE CITY HOUSING AND LAND MANAGEMENT OFFICER',
                'division' => null,
                'sub_office' => 'OFFICE OF THE CITY HOUSING AND LAND MANAGEMENT OFFICER',
            ],
            [
                'office_name' => 'OFFICE OF THE CITY HUMAN RESOURCE MANAGEMENT OFFICER',
                'main_office' => 'OFFICE OF THE CITY HUMAN RESOURCE MANAGEMENT OFFICER',
                'division' => null,
                'sub_office' => 'OFFICE OF THE CITY HUMAN RESOURCE MANAGEMENT OFFICER',
            ],
            [
                'office_name' => 'OFFICE OF THE CITY INFORMATION AND COMMUNICATIONS TECHNOLOGY MANAGEMENT OFFICER',
                'main_office' => 'OFFICE OF THE CITY INFORMATION AND COMMUNICATIONS TECHNOLOGY MANAGEMENT OFFICER',
                'division' => null,
                'sub_office' => 'OFFICE OF THE CITY INFORMATION AND COMMUNICATIONS TECHNOLOGY MANAGEMENT OFFICER',
            ],
            [
                'office_name' => 'OFFICE OF THE CITY LEGAL OFFICER',
                'main_office' => 'OFFICE OF THE CITY LEGAL OFFICER',
                'division' => null,
                'sub_office' => 'OFFICE OF THE CITY LEGAL OFFICER',
            ],
            [
                'office_name' => 'OFFICE OF THE CITY MAYOR',
                'main_office' => 'OFFICE OF THE CITY MAYOR',
                'division' => null,
                'sub_office' => 'OFFICE OF THE CITY MAYOR',
            ],
            [
                'office_name' => 'CMO - BUSINESS PERMIT & LICENSING DIVISION',
                'main_office' => 'OFFICE OF THE CITY MAYOR',
                'division' => 'CITY INFORMATION DIVISION',
                'sub_office' => 'CMO - BUSINESS PERMIT & LICENSING DIVISION',
            ],

            [
                'office_name' => 'CMO - CITY EDUCATION AND DEVELOPMENT DIVISION',
                'main_office' => 'OFFICE OF THE CITY MAYOR',
                'division' => 'CITY EDUCATION DEVELOPMENT DIVISION',
                'sub_office' => 'CMO - CITY EDUCATION AND DEVELOPMENT DIVISION',
            ],



            [
                'office_name' => 'CMO - CITY INFORMATION OFFICE',
                'main_office' => 'OFFICE OF THE CITY MAYOR',
                'division' => 'CITY INFORMATION DIVISION',
                'sub_office' => 'CMO - CITY INFORMATION OFFICE',
            ],


            [
                'office_name' => 'CMO - GENDER AND DEVELOPMENT (SOCIAL SERVICES)',
                'main_office' => 'OFFICE OF THE CITY MAYOR',
                'division' => 'GENDER AND DEVELOPMENT, SOCIAL AND HEALTH AWARENESS, MORAL AND SPIRITUAL DEVELOPMENT DIVISION',
                'sub_office' => 'CMO - GENDER AND DEVELOPMENT (SOCIAL SERVICES)',
            ],



            [
                'office_name' => 'CMO- TAGUM CITY YOUTH OFFICE',
                'main_office' => 'OFFICE OF THE CITY MAYOR',
                'division' => 'YOUTH DEVELOPMENT DIVISION',
                'sub_office' => 'CMO- TAGUM CITY YOUTH OFFICE',
            ],


            [
                'office_name' => 'CMO- TAGUM CITY SPORTS OFFICE',
                'main_office' => 'OFFICE OF THE CITY MAYOR',
                'division' => 'SPORTS DEVELOPMENT DIVISION',
                'sub_office' => 'CMO- TAGUM CITY SPORTS OFFICE',
            ],

            [
                'office_name' => 'CMO - TAGUM CITY BUSINESS & INCENTIVES CENTER',
                'main_office' => 'OFFICE OF THE CITY MAYOR',
                'division' => 'TAGUM CITY BUSINESS AND INCENTIVE DIVISION',
                'sub_office' => 'CMO - TAGUM CITY BUSINESS & INCENTIVES CENTER',
            ],
            [
                'office_name' => 'OFFICE OF THE CITY PLANNING AND DEVELOPMENT COORDINATOR',
                'main_office' => 'OFFICE OF THE CITY PLANNING AND DEVELOPMENT COORDINATOR',
                'division' => null,
                'sub_office' => 'OFFICE OF THE CITY PLANNING AND DEVELOPMENT COORDINATOR',
            ],
            [
                'office_name' => 'OFFICE OF THE CITY PUBLIC EMPLOYMENT SERVICES AND CAPABILITY DEVELOPMENT OFFICER',
                'main_office' => 'OFFICE OF THE CITY PUBLIC EMPLOYMENT SERVICES AND CAPABILITY DEVELOPMENT OFFICER',
                'division' => null,
                'sub_office' => 'OFFICE OF THE CITY PUBLIC EMPLOYMENT SERVICES AND CAPABILITY DEVELOPMENT OFFICER',
            ],
            [
                'office_name' => 'OFFICE OF THE CITY SOCIAL WELFARE AND DEVELOPMENT OFFICER',
                'main_office' => 'OFFICE OF THE CITY SOCIAL WELFARE AND DEVELOPMENT OFFICER',
                'division' => null,
                'sub_office' => 'OFFICE OF THE CITY SOCIAL WELFARE AND DEVELOPMENT OFFICER',
            ],
            [
                'office_name' => 'OFFICE OF THE CITY TOURISM, ARTS, CULTURE AND HERITAGE MANAGEMENT OFFICER',
                'main_office' => 'OFFICE OF THE CITY TOURISM, ARTS, CULTURE AND HERITAGE MANAGEMENT OFFICER',
                'division' => null,
                'sub_office' => 'OFFICE OF THE CITY TOURISM, ARTS, CULTURE AND HERITAGE MANAGEMENT OFFICER',
            ],
            [
                'office_name' => 'OFFICE OF THE CITY TREASURER',
                'main_office' => 'OFFICE OF THE CITY TREASURER',
                'division' => null,
                'sub_office' => 'OFFICE OF THE CITY TREASURER',
            ],
            [
                'office_name' => 'OFFICE OF THE CITY VETERINARIAN',
                'main_office' => 'OFFICE OF THE CITY VETERINARIAN',
                'division' => null,
                'sub_office' => 'OFFICE OF THE CITY VETERINARIAN',
            ],

            [
                'office_name' => 'CITY VICE MAYOR`S OFFICE',
                'main_office' => 'OFFICE OF THE CITY VICE MAYOR / SANGGUNIANG PANLUNGSOD',
                'division' => null,
                'sub_office' => 'CITY VICE MAYOR`S OFFICE',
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


            //  MAIN OFFICE END

        ];

        foreach ($officeUnits as $officeUnit) {
            DB::table('office_units')->updateOrInsert(
                ['office_name' => $officeUnit['office_name']],
                $officeUnit
            );
        }
    }
}
