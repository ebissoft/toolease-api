<?php

namespace App\Http\Helpers;

use Exception;
use Illuminate\Http\Exceptions\HttpResponseException;

class Message
{
    // send alert messages
    public static function sendAlert($message)
    {
        $response = [
            'status' => false,
            'msg' => $message,
        ];

        return response()->json($response);
    }

    // send error messages
    public static function sendError($message, $errors = [])
    {

        $response = [
            'status' => false,
            'msg' => $message,
        ];

        if (!empty($errors)) {
            $response['data'] = $errors;
        }

        return response()->json($response);
    }

    // send Catch Errors
    public static function sendExceptions(Exception $e)
    {
        $response = [
            'status' => false,
            'msg'   => "EXCEPTION : " . $e->getMessage(),
            'data'  => [
                'File' => $e->getFile(),
                'Line' => $e->getLine()
            ]
        ];

        return response()->json($response);
    }

    //send status message
    public static function sendSuccess($message, $data = [], $code = 200)
    {

        $response = [
            'status' => true,
            'msg' => $message,
        ];

        if (!empty($data)) {
            $response['data'] = $data;
        }

        return response()->json($response, $code);
    }

    //send record found message
    public static function recordFound($data = [], $code = 200)
    {

        $response = [
            'status' => true,
            'data' => $data,
        ];

        return response()->json($response, $code);
    }
    //send record not found message
    public static function recordNotFound()
    {

        $response = [
            'status' => false,
            'msg' => "No record found ! ",
        ];

        return response()->json($response);
    }

    /**
     * send permission error
     */
    public static function forbiddenRequest($message = 'Permission not granted', $code = 403)
    {
        $response = [
            'status' => false,
            'msg' => $message,
        ];

        return response()->json($response, $code);
    }
}
