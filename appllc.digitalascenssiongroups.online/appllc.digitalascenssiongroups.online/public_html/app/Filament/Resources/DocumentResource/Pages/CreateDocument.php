<?php

namespace App\Filament\Resources\DocumentResource\Pages;

use App\Filament\Resources\DocumentResource;
use App\Mail\NewDocumentMail;
use App\Models\Document;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class CreateDocument extends CreateRecord
{
    protected static string $resource = DocumentResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    /**
     * After the document is saved, detect file type/size and send email.
     */
    protected function afterCreate(): void
    {
        $document = $this->record;

        // Detect and store file metadata
        $fullPath = Storage::disk('public')->path($document->file_path);

        if (file_exists($fullPath)) {
            $extension = pathinfo($fullPath, PATHINFO_EXTENSION);
            $size      = filesize($fullPath);

            $document->update([
                'file_type' => strtolower($extension),
                'file_size' => $size,
            ]);
        }

        // Send email notification to the user
        $user = $document->user;

        if ($user && $user->email) {
            try {
                Mail::to($user)->send(new NewDocumentMail($user, $document->fresh()));

                Notification::make()
                    ->title('Document uploaded!')
                    ->body("Email notification sent to {$user->name}.")
                    ->success()
                    ->send();
            } catch (\Exception $e) {
                Notification::make()
                    ->title('Document uploaded, but email failed.')
                    ->body($e->getMessage())
                    ->warning()
                    ->send();
            }
        }
    }
}
