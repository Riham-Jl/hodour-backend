<?php

namespace App\Interfaces;

interface IndexRequestFilters
{
    public static function getFilterableColumns();
    public static function getSeachableColumns();
    public static function getTranslateableSeachingValues();
}
