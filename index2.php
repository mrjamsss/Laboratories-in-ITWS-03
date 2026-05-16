<?php

// 1. Create a Class
// class Person
// {

//     // Property (data)
//     public $name;
//     public $email;
//     // private $status = "active";
//     protected $status = "active";

//     // Constructor (runs automatically when object is created)
//     public function __construct($name, $email)
//     {
//         $this->name = $name;
//         $this->email = $email;
//     }

//     // Method (behavior)
//     public function login()
//     {
//         echo $this->name . ' logged in.';
//     }

//     public function getStatus()
//     {
//         echo $this->status;
//     }

//     public function setStatus($status)
//     {
//         $this->status = $status;
//     }
// }

// class Admin extends Person
// {
//     public $level;

//     public function __construct($name, $email, $level)
//     {
//         $this->level = $level;

//         parent::__construct($name, $email);
//     }
// }

// $admin1 = new Admin('Juan', 'juan@email.com', 5);

// $admin1->getStatus();

// $admin1->login();


// // 2. Create Objects
// $person1 = new Person("Maria", "maria@example.com");
// $person2 = new Person("Juan", "juan@example.com");

// $person1->setStatus('inactive');
// $person1->getStatus();


// // 3. Access Object Methods
// echo $person1->login();
// echo "<br>";
// echo $person2->login();


// Static properties and methods
// class MathFormula
// {
//     public static $pi = 3.14;

//     public static function add(...$nums)
//     {
//         return array_sum($nums);
//     }
// }

// echo MathFormula::$pi;
// echo MathFormula::add(1, 2, 3, 4, 5);


// Abstract class is a base blueprint
// abstract class User
// {
//     protected $username;

//     public function setUsername($username)
//     {
//         $this->username = $username;
//     }

//     public function getUsername()
//     {
//         return $this->username;
//     }

//     abstract public function getRole();
// }

// class Admin extends User
// {
//     public function getRole()
//     {
//         return "Admin";
//     }
// }

// class Student extends User
// {
//     public function getRole()
//     {
//         return "Student";
//     }
// }

// $userAdmin = new Admin();
// $userAdmin->setUsername("Jorald ");

// echo $userAdmin->getUsername();


// // Interface is like a contract
// interface PaymentMethod
// {
//     public function pay($amount);
// }

// class gCash implements PaymentMethod
// {
//     public function pay($amount)
//     {
//         echo "Paid $amount using GCash.";
//     }
// }

// class card implements PaymentMethod
// {
//     public function pay($amount)
//     {
//         echo "Paid $amount using card.";
//     }
// }

// class cash implements PaymentMethod
// {
//     public function pay($amount)
//     {
//         echo "Paid $amount using cash.";
//     }
// }

// function processPayment(PaymentMethod $method, $amount)
// {
//     $method->pay($amount);
// }

// $gcash = new gCash();
// processPayment($gcash, 100);
