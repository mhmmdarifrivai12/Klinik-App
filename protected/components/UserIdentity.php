<?php
class UserIdentity extends CUserIdentity
{
    private $_id;

    public function authenticate()
    {
        $user = User::model()->findByAttributes(['username' => $this->username]);

        if ($user === null) {
            Yii::log("Login gagal: Username '{$this->username}' tidak ditemukan.", CLogger::LEVEL_WARNING);
            $this->errorCode = self::ERROR_USERNAME_INVALID;
        } else if (!password_verify($this->password, $user->password)) {
            Yii::log("Login gagal: Password salah untuk username '{$this->username}'.", CLogger::LEVEL_WARNING);
            $this->errorCode = self::ERROR_PASSWORD_INVALID;
        } else {
            $this->_id = $user->id;
            $this->setState('role', $user->role);

            // Ambil pegawai_id yang terkait dengan user ini
            $pegawai = Pegawai::model()->findByAttributes(['user_id' => $user->id]);
            if ($pegawai !== null) {
                $this->setState('pegawai_id', $pegawai->id);
            } else {
                $this->setState('pegawai_id', null);
            }

            $this->errorCode = self::ERROR_NONE;
        }

        return $this->errorCode === self::ERROR_NONE;
    }

    public function getId()
    {
        return $this->_id;
    }
}
