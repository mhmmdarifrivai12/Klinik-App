<?php
class Users extends CActiveRecord
{
    public $password_repeat; // only used on register
    public $raw_password; // temporary for forms

    public static function model($className = __CLASS__)
    {
        return parent::model($className);
    }

    public function tableName()
    {
        return 'users'; // nama tabel user di database
    }

    public function rules()
    {
        return [
            // register scenario
            ['username, raw_password, password_repeat, role', 'required', 'on' => 'register'],
            ['username', 'length', 'max' => 50],
            ['username', 'unique', 'message' => 'Username sudah digunakan'],
            ['raw_password', 'length', 'min' => 6, 'on' => 'register'],
            ['password_repeat', 'compare', 'compareAttribute' => 'raw_password', 'on' => 'register', 'message' => 'Ulangi password tidak sama'],
            ['role', 'in', 'range' => ['admin', 'pendaftaran', 'dokter', 'kasir']],
            // safe for other scenarios
            ['username, role', 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'username' => 'Username',
            'raw_password' => 'Password',
            'password_repeat' => 'Ulangi Password',
            'role' => 'Role'
        ];
    }

    protected function beforeSave()
    {
        if (parent::beforeSave()) {
            if ($this->isNewRecord && !empty($this->raw_password)) {
                $this->password = password_hash($this->raw_password, PASSWORD_BCRYPT);
            } elseif (!$this->isNewRecord && !empty($this->raw_password)) {
                $this->password = password_hash($this->raw_password, PASSWORD_BCRYPT);
            }
            return true;
        }
        return false;
    }

}
