<?php
class User extends CActiveRecord
{
    public $password_repeat; // untuk validasi konfirmasi password (register/update)

    public static function model($className = __CLASS__)
    {
        return parent::model($className);
    }

    public function tableName()
    {
        return 'users';
    }

    public function rules()
    {
        return [
            ['username, password, password_repeat, role', 'required', 'on' => 'create'],
            ['username', 'unique'],
            ['username', 'length', 'max' => 50],
            ['password', 'length', 'min' => 6, 'max' => 255],
            ['password_repeat', 'compare', 'compareAttribute' => 'password', 'message' => "Password tidak sama."],
            ['role', 'in', 'range' => ['admin', 'pendaftaran', 'dokter', 'kasir']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'username' => 'Username',
            'password' => 'Password',
            'password_repeat' => 'Konfirmasi Password',
            'role' => 'Role',
            'created_at' => 'Created At',
        ];
    }

    public function beforeSave()
    {
        if (parent::beforeSave()) {
            // Hash password hanya saat create atau update password
            if ($this->isNewRecord || $this->isAttributeChanged('password')) {
                $this->password = password_hash($this->password, PASSWORD_DEFAULT);
            }
            return true;
        } else
            return false;
    }

    // Fungsi pencarian untuk admin
    public function search()
    {
        $criteria = new CDbCriteria;

        $criteria->compare('id', $this->id);
        $criteria->compare('username', $this->username, true);
        $criteria->compare('role', $this->role, true);

        return new CActiveDataProvider($this, [
            'criteria' => $criteria,
            'pagination' => ['pageSize' => 10],
        ]);
    }
}
