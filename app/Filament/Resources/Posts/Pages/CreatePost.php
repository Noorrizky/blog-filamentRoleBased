<?php

namespace App\Filament\Resources\Posts\Pages;

use App\Filament\Resources\Posts\PostResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;
use Override;

class CreatePost extends CreateRecord
{
    // Tells Filament which Resource this page belongs to (in this case, PostResource)
    protected static string $resource = PostResource::class;

    // Disables the default "Create & create another" button on the form UI
    protected static bool $canCreateAnother = false;

    /**
     * Intercepts the form data right before it is saved to the database.
     * We use this to automatically grab the currently logged-in user's ID
     * and inject it into the 'user_id' array key, ensuring the post is 
     * correctly attributed to the author without them having to select it.
     */
    #[Override]
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['user_id'] = Auth::id();

        return $data;
    }

    /**
     * Determines where the user should be sent after a post is successfully created.
     * Instead of staying on the 'Create' page (or going to an 'Edit' page), 
     * this dynamically generates the URL for the main table view ('index') 
     * and redirects the user straight back to the list of posts.
     */
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}