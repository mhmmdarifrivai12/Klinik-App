<?php
class WebUser extends CWebUser
{
    public function getRole()
    {
        return $this->getState('role');
    }

    public function getPegawai_id()
    {
        return $this->getState('pegawai_id');
    }

    public function checkAccess($operation, $params = array(), $allowCaching = true)
    {
        // Bisa juga untuk cek apakah user role termasuk array
        if (is_array($operation)) {
            return in_array($this->getRole(), $operation);
        }
        return $this->getRole() === $operation;
    }
}
