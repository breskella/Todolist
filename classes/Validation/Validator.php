<?php
namespace Classes\Validation; 

interface Validator{
    public function check($key,$value);
}