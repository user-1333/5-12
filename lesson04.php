<?php

class Person {
    protected string $name;
    private int $age;

    public function __construct(string $name, int $age){
        $this->name = $name;
        $this->age  = $age;
    }

    public function introduction(): string {
        return "私の名前は{$this->name}です。年齢は{$this->age}才です";
    }
}
class Teacher extends Person {
    private string $subject;

    public function __construct(string $name, int $age, string $subject){
        parent::__construct($name, $age);
        $this->subject = $subject;
    }
    public function introduction(): string {
        return "私の名前は{$this->name}です。教えてる教科は{$this->subject}です";
    }
}
class Student extends Person {
    private int $id;
    public function __construct(string $name, int $age, int $id){
        parent::__construct($name,$age);
        $this->id = $id;
    }

    public function introduction(): string {
        return "私の名前は{$this->name}です。学籍番号は{$this->id}です";
    }
}

$user_p = (new Person("test",12))->introduction();
$user_t = (new Teacher("test",13,"qqqq"))->introduction();
$user_s = (new Student("test",12,23432))->introduction();
echo "{$user_p}\n{$user_t}\n{$user_s}";
