<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

abstract class BaseModel extends Model
{
    /**
     * Automatically validate model before saving.
     */
    protected static function booted()
    {
        static::saving(function ($model) {
            if (property_exists($model, 'rules') && !empty($model->rules)) {
                // Validate only attributes (avoid relationship / accessor data)
                $validator = Validator::make($model->getAttributes(), $model->rules);

                if ($validator->fails()) {
                    throw new ValidationException($validator);
                }
            }
        });
    }
}
