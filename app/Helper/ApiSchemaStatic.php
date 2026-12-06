<?php

namespace App\Helpers;

class ApiSchemaStatic{
    public static function Schema(int $code , bool $status , $data = null , $erorr = null , $message = null){
        return response()->json([
            "status" => $status ,
            "message" => $message ,
            "data" => $data ,
            "errors" => $erorr ,
        ] , $code);
    }
}
