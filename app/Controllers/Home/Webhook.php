<?php

namespace App\Controllers\Home;

use CodeIgniter\Controller;
use Config\Services;

class Webhook extends Controller
{
  public function handle()
  {
      $id = "1234";
      $url = 'https://instance-2.eturnity.io/ext_api/web_hooks/' . $id;

      // Initialize cURL
      $ch = curl_init();

      // Set cURL options
      curl_setopt($ch, CURLOPT_URL, $url);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      curl_setopt($ch, CURLOPT_HTTPHEADER, [
          'Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJ0b2tlbl90eXBlIjoiYWNjZXNzIiwiZXhwIjoxNzIxNDgwMzI0LCJqdGkiOiI0NzY1ODMxNDg5NGE0ZWI3OWU4NjlhMTE2NWQ5ZGExOCIsInVzZXJfaWQiOjY0ODgsInVzZXJuYW1lIjoiaGFzc2xlcl9leHRfYXBpX3VzZXIiLCJyZWZlcnJlcl9pZCI6Imhhc3NsZXIifQ.nzpgWRvRZ780m60xU5JO8lZcRFKIAAqUlTEBPSkcBzA',
          'Content-Type: application/json'
      ]);

      // Execute the request
      $response = curl_exec($ch);

      // Check for cURL errors
      if (curl_errno($ch)) {
          $error_msg = curl_error($ch);
          curl_close($ch);

          // Respond with an error message
          return $this->response->setStatusCode(500)->setJSON(['message' => 'Failed to get webhook data', 'error' => $error_msg]);
      }

      // Close the cURL session
      curl_close($ch);

      // Decode the JSON response
      $webhook_data = json_decode($response, true);

      // Check if the response is valid
      if (!$webhook_data) {
          // Respond with an error message
          return $this->response->setStatusCode(400)->setJSON(['message' => 'Invalid response from third-party']);
      }

      // Respond with the webhook data
      return $this->response->setJSON(['webhook_data' => $webhook_data]);
  }
}
