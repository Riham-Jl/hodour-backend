<?php

namespace App\Traits;

trait SessionIdsTrait
{
  public function getSessionIds($Course , $request){
    $session_ids = collect();
    $Sessions = $Course->Sessions;
        if($request->start_Session && $request->end_Session){
         $Sessions = $Sessions
         ->whereBetween('Session' ,  [$request->start_Session , $request->end_Session]);
     }
       foreach ($Sessions as $Session){
        $session_ids[]=($Session->id);
       }
       return $session_ids;
  }
}