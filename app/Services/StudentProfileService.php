<?php

namespace App\Services;

use App\Models\StudentProfile;
use Illuminate\Database\Eloquent\Collection;

class StudentProfileService
{
    public function getAllProfiles(): Collection
    {
        return StudentProfile::with('student')->get();
    }

    /**
     * Store a new student profile in the database.
     *
     * @param array $data The validated data from the request.
     * @return StudentProfile
     */
    public function storeProfile(array $data): StudentProfile
    {
        return StudentProfile::create($data);
    }

    /**
     * Update an existing student profile.
     *
     * @param StudentProfile $profile The profile instance to update.
     * @param array $data The validated data from the request.
     * @return StudentProfile
     */
    public function updateProfile(StudentProfile $profile, array $data): StudentProfile
    {
        $profile->update($data);
        return $profile;
    }

    /**
     * Find a profile by its ID and eager load the student.
     *
     * @param int $id
     * @return StudentProfile|null
     */
    public function getProfileById(int $id): ?StudentProfile
    {
        return StudentProfile::with('student')->find($id);
    }

    /**
     * Delete a student profile.
     *
     * @param StudentProfile $profile The profile instance to delete.
     * @return bool|null
     */
    public function deleteProfile(StudentProfile $profile): ?bool
    {
        return $profile->delete();
    }
}