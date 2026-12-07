<?php

namespace App\Observers;

use Auth;

use App\Models\AuditLog;
use Illuminate\Support\Str;

class ModelObserver
{
    public $user, $user_name;

    /* --------------------------------------------------------------------------- */

    public function __construct(){

      $this->user = Auth::user();
      if($this->user){
          $this->user_name = ($this->user->name) ? $this->user->name : "Registered User";
      } else {
         $this->user_name = "System";
      }
    }

    /* --------------------------------------------------------------------------- */

    private function resource_fields($model){

        $resource_fields = [
            'batch_id' => (string) Str::orderedUuid(),
            'user_id' => ($this->user) ? $this->user->getAuthIdentifier() : 1,
            'user_name' => $this->user_name,
            'actionable_type' => $model->getMorphClass(),
            'actionable_id' => $model->getKey(),
            'target_type' => $model->getMorphClass(),
            'target_id' => $model->getKey(),
            'model_type' => $model->getMorphClass(),
            'model_id' => $model->getKey(),
            'fields' => '',
            'original' => json_encode(array_intersect_key($model->getOriginal(), $model->getDirty())),
            'changes' => json_encode($model->getDirty()),
            'status' => 'finished',
            'exception' => '',
        ];

        return $resource_fields;

    }

    /* --------------------------------------------------------------------------- */

    public function created($model)
    {
        $resource_fields = $this->resource_fields($model);
        $resource_fields['action'] = "Create";
        $resource_fields['original'] = null;

        AuditLog::create($resource_fields);
    }

    /* --------------------------------------------------------------------------- */

    public function updated($model)
    {
        $resource_fields = $this->resource_fields($model);
        $resource_fields['action'] = "Update";

        AuditLog::create($resource_fields);
    }

    /* --------------------------------------------------------------------------- */

    public function deleted($model)
    {
        $resource_fields = $this->resource_fields($model);
        $resource_fields['action'] = "Delete";

        AuditLog::create($resource_fields);
    }

    /* --------------------------------------------------------------------------- */

    public function forceDeleted($model)
    {
        //
    }

    /* --------------------------------------------------------------------------- */
}
