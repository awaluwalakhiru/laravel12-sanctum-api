<?php

if (!function_exists('customResponse')) {
    function customResponse($parameters = [])
    {
        $status = 200;
        $message = 'Success';
        $data = [];
        $token = null;

        if (isset($parameters["status"])) {
            $status = $parameters["status"];
        }

        if (isset($parameters["body"])) {
            $data = $parameters["body"];
        }

        if (isset($parameters["message"])) {
            $message = $parameters["message"];
        }

        if (isset($parameters["token"])) {
            $token = $parameters["token"];
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'data' => $data,
            "token" => $token
        ]);
    }
}
