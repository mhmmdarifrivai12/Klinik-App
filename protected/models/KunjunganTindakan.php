<?php

class KunjunganTindakan extends CActiveRecord
{
    public function tableName()
    {
        return 'kunjungan_tindakan';
    }
     public static function model($className=__CLASS__)
    {
        return parent::model($className);
    }

    public function rules()
    {
        return [
            ['kunjungan_id, tindakan_id, dokter_id', 'required'],
            ['kunjungan_id, tindakan_id, dokter_id', 'numerical', 'integerOnly'=>true],
        ];
    }

    public function relations()
    {
        return [
            'kunjungan' => [self::BELONGS_TO, 'Kunjungan', 'kunjungan_id'],
            'tindakan' => [self::BELONGS_TO, 'Tindakan', 'tindakan_id'],
            'dokter' => [self::BELONGS_TO, 'Pegawai', 'dokter_id'],
        ];
    }
}
