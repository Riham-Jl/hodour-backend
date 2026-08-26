<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class MainApiController extends Controller
{
    protected function generateQueryFilters($query, $model, $request)
    {
        if ($request->search_query) {
            $this->addSearchToQuery($query, $model::getSeachableColumns(), $request, $model::getTranslateableSeachingValues());
        }
        if ($request->filters) {
            $this->addFilterToQuery($query, $model::getFilterableColumns(), $request);
        }
        if ($request->order_by) {
            $this->addOrderToQuery($query, $request);
        }
        return $query;
    }

    private function ICAR($s)
    {
        $replaceArray = [
            'أ' => 'ا',
            'ي' => 'ى',
            'إ' => 'ا',
            'ة' => 'ه',
            'ئ' => 'ى',
            'ؤ' => 'و',
            'آ' => 'ا',
        ];

        return str_replace(array_keys($replaceArray), array_values($replaceArray), $s);
    }

    private function addSearchToQuery($query, $searchColumns, $request, $TranslateableSeachingValues)
    {
        $searchWords = [$request->search_query];
        //if the search word has translation, add its translations to search
        foreach ($TranslateableSeachingValues as $k => $w) {
            //if the search word is a part of the translated word , add the translated word to the search
            if (str_contains($this->ICAR($k), $this->ICAR($request->search_query)))
                $searchWords[] = $w;
        };

        //add search conditions
        $query = $query->where(function ($query) use ($searchColumns, $searchWords) {
            foreach ($searchWords as $word) {
                foreach ($searchColumns as $col) {
                    $query = $query->orWhere(DB::raw( $col), 'like', DB::raw("'%" . $word . "%'"));
                }
            }
        });
    }


    private function addFilterToQuery($query, $filterColumns, $request)
    {
        //take only the filters that are realted to the columns that are able to be filtered
        $filters = collect($request->filters)->whereIn('field', array_keys($filterColumns));

        $filters->each(function ($filter) use (&$query, $filterColumns) {
            //choice or dropdown filters
            if ($filter["type"] == "choice") {
                //if the filter is related to a normal column in the database table
                if ($filterColumns[$filter['field']] == 'field') {
                    $query = $query->whereIn($filter["field"], $filter["values"]);
                }
                //if the filter is related to another table in the database, and the relation is many to many
                elseif ($filterColumns[$filter['field']] == 'relation-many-to-many') {
                    $query = $query->whereHas($filter['field'], function ($query) use ($filter) {
                        $query->whereIn($filter['field'] . '.id', $filter["values"]);
                    });
                }
            }
            //date or numeric filters that is a range
            elseif ($filter["type"] == "range") {
                $query = $query->where($filter["field"], $filter["operator"], $filter["value"]);
            }
        });
    }

    private function addOrderToQuery($query, $request)
    {
        // foreach (explode(',', $request->order_by) as $col) {
        //     $query = $query->orderBy($col, $request->order);
        // }

        $orderByColumns = explode(',', $request->order_by);
        $order = $request->order ?? 'asc';
    
        foreach ($orderByColumns as $orderBy) {
            // Check if the column contains a dot (indicating a relationship)
            if (str_contains($orderBy, '.')) {
                
            } else {
                // Sort by the column of the main model
                $query->orderBy($orderBy, $order);
            }
        }
    }
}
