<?php

namespace App\Services\Auth;

use App\Models\Event\OfficeUnit;
use App\Models\RSP\vwplantillastructure;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{

    public function register(array $validated)
    {
        return DB::transaction(function () use ($validated) {

            $officeUnit = OfficeUnit::where('office_name', $validated['office'])->first();

            $user = User::create([
                'name'       => $validated['name'],

                'username'   => $validated['username'],
                'control_no' => $validated['control_no'],
                'isActive' => true,
                'password'   => Hash::make($validated['password']),
                'office'     => $officeUnit->main_office ?? null,
                'division' => $officeUnit->division ?? null,
                'sub_office' => $officeUnit->sub_office ?? null,
            ]);


            // assign role (isa lang usually, pero pwede array kung multiple)
            if (!empty($validated['role'])) {
                $user->assignRole($validated['role']);
            }

            // direct permissions (hiwalay sa permissions na galing sa role)
            if (!empty($validated['permissions'])) {
                $user->givePermissionTo($validated['permissions']);
            }

            $token = $user->createToken('auth_token')->plainTextToken;

            return [$user->load('roles', 'permissions'), $token];
        });
    }

    public function login(array $validated)
    {
        $user = User::where('username', $validated['username'])->first();


        if (!$user || !Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }
        // 2. Saka i-check kung active
        if (!$user->isActive) {
            throw ValidationException::withMessages([
                'username' => ['Your account is inactive. Please contact the administrator.'],
            ]);
        }


        // $user->tokens()->delete();

        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user'  => $user->load('roles', 'permissions'),
            'token' => $token,
        ];
    }


    public function update(?array $validated, int $userId)
    {
        return DB::transaction(function () use ($validated, $userId) {

            $user = User::find($userId);
              $officeUnit = OfficeUnit::where('office_name', $validated['office'])->first();

            if (!$user) {
                throw new \Exception('User not found');
            }

            $data = [
                'name'       => $validated['name'],
                'username'   => $validated['username'],
                'office'     => $officeUnit->main_office ?? null,
                'division' => $officeUnit->division ?? null,
                'sub_office' => $officeUnit->sub_office ?? null,
                'control_no' => $validated['control_no'],
                'isActive' => $validated['isActive'] ?? null,
            ];

            if (!empty($validated['password'])) {
                $data['password'] = Hash::make($validated['password']);
            }

            $user->update($data);

            // Role: syncRoles replaces existing role(s) with the new one
            $user->syncRoles([$validated['role']]);

            // Permissions: optional, direct permissions on top of role
            if (array_key_exists('permissions', $validated)) {
                $user->syncPermissions($validated['permissions'] ?? []);
            }

            return $user->load(['roles', 'permissions']);
        });
    }

    public function updateProfile(array $validated, $user)
    {
        $data = ['username' => $validated['username']];

        // i-update lang ang password kung may laman
        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return $user->only(['id', 'username']); // huwag ibalik ang buong model
    }

    public function structure(string $officeName)
    {

        if (!$officeName) {
            return response()->json(['']);
        }

        // BASE STRUCTURE
        $officeData = [
            'office' => $officeName,
            'office2' => []
        ];

        // FETCH ALL RECORDS FOR THIS OFFICE
        $allUnits = vwplantillastructure::where('office', $officeName)
            ->orderBy('office2')
            ->orderBy('group')
            ->orderBy('division')
            ->orderBy('section')
            ->orderBy('unit')
            ->get();

        // ============================
        // OFFICE2 LEVEL
        // ============================
        foreach ($allUnits->unique('office2') as $office2) {

            $office2Name = $office2->office2;

            $office2Units = $allUnits->where('office2', $office2Name);

            $office2Data = [
                'office2' => $office2Name,
                'group' => []
            ];

            // ============================
            // GROUP LEVEL
            // ============================
            foreach ($office2Units->unique('group') as $grp) {

                $groupName = $grp->group;

                $groupUnits = $office2Units->where('group', $groupName);

                $groupData = [
                    'group' => $groupName,
                    'divisions' => [],
                    'sections_without_division' => [],
                    'units_without_division' => []
                ];

                // ============================
                // DIVISIONS
                // ============================
                foreach ($groupUnits->whereNotNull('division')->unique('division') as $division) {

                    $divisionName = $division->division;

                    $divisionUnits = $groupUnits->where('division', $divisionName);

                    $divisionData = [
                        'division' => $divisionName,
                        'sections' => [],
                        'units_without_section' => []
                    ];

                    // ----- SECTIONS UNDER THIS DIVISION -----
                    foreach ($divisionUnits->whereNotNull('section')->unique('section') as $sec) {

                        $secName = $sec->section;

                        $sectionUnits = $divisionUnits
                            ->where('section', $secName)
                            ->whereNotNull('unit')
                            ->pluck('unit')
                            ->unique()
                            ->values()
                            ->toArray();

                        $divisionData['sections'][] = [
                            'section' => $secName,
                            'units'   => $sectionUnits
                        ];
                    }

                    // ----- UNITS WITHOUT SECTION -----
                    $divisionData['units_without_section'] = $divisionUnits
                        ->whereNull('section')
                        ->whereNotNull('unit')
                        ->pluck('unit')
                        ->unique()
                        ->values()
                        ->toArray();

                    $groupData['divisions'][] = $divisionData;
                }

                // ============================
                // SECTIONS WITHOUT DIVISION
                // ============================
                foreach ($groupUnits->whereNull('division')->whereNotNull('section')->unique('section') as $section) {

                    $secName = $section->section;

                    $sectionUnits = $groupUnits
                        ->whereNull('division')
                        ->where('section', $secName)
                        ->whereNotNull('unit')
                        ->pluck('unit')
                        ->unique()
                        ->values()
                        ->toArray();

                    $groupData['sections_without_division'][] = [
                        'section' => $secName,
                        'units'   => $sectionUnits
                    ];
                }

                // ============================
                // UNITS WITHOUT DIVISION & SECTION
                // ============================
                $groupData['units_without_division'] = $groupUnits
                    ->whereNull('division')
                    ->whereNull('section')
                    ->whereNotNull('unit')
                    ->pluck('unit')
                    ->unique()
                    ->values()
                    ->toArray();

                $office2Data['group'][] = $groupData;
            }

            $officeData['office2'][] = $office2Data;
        }


        return $officeData;
    }
}
