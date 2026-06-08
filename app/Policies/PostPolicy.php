<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Post;
use Illuminate\Auth\Access\HandlesAuthorization;

class PostPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Post');
    }

    public function view(AuthUser $authUser, Post $post): bool
    {
        // 1. Super Admins and Editors can view any post
        if ($authUser->hasAnyRole(['super_admin', 'editor'])) {
            return $authUser->can('View:Post');
        }

        // 2. Authors can only view their own posts
        if ($authUser->hasRole('author')) {
            return $authUser->can('View:Post') && $post->user_id === $authUser->id;
        }

        return false;
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Post');
    }

    public function update(AuthUser $authUser, Post $post): bool
    {
        // 1. SUPER ADMIN / EDITOR OVERRIDE
        // Always check highest privileges first. They can edit anything.
        if ($authUser->hasAnyRole(['super_admin', 'editor'])) {
            // NOTE: Double-check your database or Shield UI that 'Update:Post' is the exact name!
            return $authUser->can('Update:Post');
        }

        // 2. AUTHOR OWNERSHIP CHECK
        // Check if they are an author, AND if their ID matches the post's user_id.
        if ($authUser->hasRole('author') && $authUser->id === $post->user_id) {
            return $authUser->can('Update:Post');
        }

        // 3. DEFAULT DENY
        return false;
    }

    public function delete(AuthUser $authUser, Post $post): bool
    {
        // 1. Super Admins and Editors can delete any post
        if ($authUser->hasAnyRole(['super_admin', 'editor'])) {
            return $authUser->can('Delete:Post');
        }

        // 2. Authors can only delete their own posts
        if ($authUser->hasRole('author')) {
            return $authUser->can('Delete:Post') && $post->user_id === $authUser->id;
        }

        return false;
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:Post');
    }

    public function restore(AuthUser $authUser, Post $post): bool
    {
        return $authUser->can('Restore:Post');
    }

    public function forceDelete(AuthUser $authUser, Post $post): bool
    {
        return $authUser->can('ForceDelete:Post');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Post');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Post');
    }

    public function replicate(AuthUser $authUser, Post $post): bool
    {
        return $authUser->can('Replicate:Post');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Post');
    }

    public function publish(AuthUser $authUser, Post $post): bool
    {
        return $authUser->can('Publish:Post');
    }
}