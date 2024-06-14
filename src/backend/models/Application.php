<?php
class Application {
    private string $id;
    private string $source;
    private string $name;

    // Private constructor to prevent direct object creation
    private function __construct(string $id, string $source, string $name) {
        $this->id = $id;
        $this->source = $source;
        $this->name = $name;
    }

    // Factory method to create an instance of Application
    public static function Create(string $id, string $source, string $name) : Application {
        // Validate input
        if (empty($id) || empty($source) || empty($name)) {
            throw new Exception("All fields are required");
        }

        // Validate email
        // if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        //     throw new Exception("Invalid email address");
        // }

        return new self($id, $source, $name);
    }
    
    // Getter for ID
    public function GetId() : string {
        return (string)$this->id;
    }

    public function GetSource() : string {
        return (string)$this->source;
    }

    // Getter for Name
    public function GetName() : string {
        return $this->name;
    }

}