<?php

class RegisterForm extends CFormModel
{
    public $username;
    public $password;
    public $password_repeat;
    public $role;

    public function rules()
    {
        return [
            ['username, password, password_repeat, role', 'required'],
            ['username', 'unique', 'className'=>'User', 'attributeName'=>'username', 'message'=>'Username sudah dipakai.'],
            ['password_repeat', 'compare', 'compareAttribute'=>'password', 'message'=>'Password harus sama.'],
            ['role', 'in', 'range'=>['admin', 'pendaftaran', 'dokter', 'kasir']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'username' => 'Username',
            'password' => 'Password',
            'password_repeat' => 'Ulangi Password',
            'role' => 'Role',
        ];
    }
}
