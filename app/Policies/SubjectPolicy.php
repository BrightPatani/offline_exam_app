<?php

namespace App\Policies;

use App\Models\Subject;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SubjectPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->role === 'teacher' || $user->role === 'admin';
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Subject $subject): bool
    {
        // Admin can view all subjects
        if ($user->role === 'admin') {
            return true;
        }
        // Teachers can view subjects. If you want to restrict teachers to only their own
        // subjects, change this to check ownership: $subject->teacher_id === $user->id
        return $user->role === 'teacher';
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->role === 'teacher' || $user->role === 'admin';
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Subject $subject): bool
    {
        // Admin can update all subjects
        if ($user->role === 'admin') {
            return true;
        }
        
        // Teachers can only update their own subjects
        return $user->role === 'teacher' && $subject->teacher_id === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Subject $subject): bool
    {
        // Admin can delete all subjects
        if ($user->role === 'admin') {
            return true;
        }
        
        // Teachers can only delete their own subjects
        return $user->role === 'teacher' && $subject->teacher_id === $user->id;
    }
}