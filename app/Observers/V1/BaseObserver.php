<?php

namespace App\Observers\V1;

use Illuminate\Database\Eloquent\Model;

class BaseObserver
{
    /**
     * Handle the Model "creating" event.
     */
    public function creating(Model $model): void
    {
        $model->created_by = auth()->user()?->name;
        $model->updated_by = auth()->user()?->name;
    }

    /**
     * Handle the Model "created" event.
     */
    public function created(Model $model): void
    {
        // ...
    }

    /**
     * Handle the Model "updating" event.
     */
    public function updating(Model $model): void
    {
        $model->updated_by = auth()->user()?->name;
    }

    /**
     * Handle the Model "updated" event.
     */
    public function updated(Model $model): void
    {
        // ...
    }

    /**
     * Handle the Model "deleting" event.
     */
    public function deleting(Model $model): void
    {
        $model->deleted_by = auth()->user()?->name;
        $model->saveQuietly();
    }

    /**
     * Handle the Model "deleted" event.
     */
    public function deleted(Model $model): void
    {
        // $model->deleted_by = auth()->user()?->name;
    }

    /**
     * Handle the Model "restored" event.
     */
    public function restored(Model $model): void
    {
        // ...
    }

    /**
     * Handle the Model "forceDeleted" event.
     */
    public function forceDeleted(Model $model): void
    {
        // ...
    }
}
