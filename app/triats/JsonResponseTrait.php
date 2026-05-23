<?php

namespace App\triats;

trait JsonResponseTrait
{

    public function successResponse(array $data = [], string $message = "success",int $codeStatus = 200){
        return response()->json([
            "data" => $data,
            "message" => $message
        ] , $codeStatus);
    }
}
