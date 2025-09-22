<?php

namespace App\Utils;

/**
 * Represents a success response object with custom parameter order.
 * Output structure: status, message, data
 */
class SuccessResponse
{
    public string $status;
    public string $message;
    public mixed $data;

    /**
     * Constructs an instance of SuccessResponse.
     *
     * @param string $status  (Optional) The status of the response. Default is "success".
     * @param string $message The message associated with the success.
     * @param mixed  $data    (Optional) Additional data associated with the success.

     */
    public function __construct(string $message, mixed $data = null, string $status = "success")
    {
        $this->status = $status;
        $this->message = $message;
        $this->data = $data;
    }

    /**
     * Converts the response object to a JSON string.
     *
     * @return string JSON representation of the response
     */
    public function toJson(): string
    {
        return json_encode([
            'status' => $this->status,
            'message' => $this->message,
            'data' => $this->data
        ]);
    }
}
