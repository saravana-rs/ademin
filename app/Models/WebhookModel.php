<?php

namespace App\Models;

use CodeIgniter\Model;

class WebhookModel extends Model
{

  protected $table = 'webhooks'; // Name of the table
  protected $primaryKey = 'id'; // Primary key column

  protected $allowedFields = ['method', 'data', 'headers', 'received_at']; // Columns that can be set

  // Optionally, you might want to set timestamps
  protected $useTimestamps = false; // Enable if you use created_at and updated_at columns
  protected $createdField = 'created_at';
  protected $updatedField = 'updated_at';
    // Define the `action` method to insert data
    public function action($data)
    {
        // Validate or preprocess data if needed

        // Insert the data into the database
        if ($this->insert($data)) {
            return true;
        } else {
            // Handle errors or validation issues
            return false;
        }
    }
}
