<?php

namespace App\Models;

use App\Interfaces\IndexRequestFilters;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\SoftDeletes;

class MobileApplication extends Model implements IndexRequestFilters
{
    use SoftDeletes;

    protected $guarded = [];
    protected $hidden = [
        'password',
        'created_at',
        'updated_at',
        'deleted_at'
    ];


    public static function getSeachableColumns()
    {
        return ['status','platform' , 'version'];
    }

    public static function getFilterableColumns()
    {
        return [
            'platform' => 'field',
            'status' => 'field',
        ];
    }
    public static function getTranslateableSeachingValues()
    {
        return [
            __('supported') => 'supported',
            __('optional-update') => 'optional-update',
            __('forced-update') => 'forced-update'
        ];
    }


    protected function editable(): Attribute
    {
        return Attribute::make(
            get: fn () => true,
        );
    }

    protected function deleteable(): Attribute
    {
        return Attribute::make(
            get: fn () => true,
        );
    }

    protected function editableFields(): Attribute
    {
        return Attribute::make(
            get: fn () => collect(['platform', 'status', 'version']),
        );
    }
}
