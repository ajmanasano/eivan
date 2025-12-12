<?php
class User {
    private $file="user.json";
    private $users=[];

    public function __construct()
    {
        if(file_exists($this->file)){
            $data= json_decode(file_get_contents($this->file),true);
            $this->users=$data?$data:[];
        }
        else{
            $this->users=[];
        }
    }
    public function register($name, $username, $password)
    {
        foreach($this->users as $user) {
            if($user["username"]==$username){
                return "Username is already exists." ;
                exit();
            }
        }
        $this->users[]=[
            "name"=>$name,
            "username"=>$username,
            "password"=>password_hash($password, PASSWORD_DEFAULT)
        ];

        file_put_contents($this->file, json_encode($this->users, JSON_PRETTY_PRINT));
        return "Registration Succesfully!";
    }
    public function login($username, $password) 
    {
        foreach($this->users as $user) {
            if($user["username"]==$username){
                if(password_verify($password, $user["password"])) {
                    return "Login Succesful";
                }
                else{
                    return "Invalid Password";
                }
            }
        }
        return "Username not found!";
    }
}
?>