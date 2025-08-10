<?php

class KunjunganObat extends CActiveRecord
{
    public function tableName()
    {
        return 'kunjungan_obat';
    }

    public function rules()
    {
        return [
            ['kunjungan_id, obat_id, jumlah', 'required'],
            ['kunjungan_id, obat_id, jumlah', 'numerical', 'integerOnly'=>true],
            ['jumlah', 'numerical', 'min'=>1],
        ];
    }

    public function relations()
    {
        return [
            'kunjungan' => [self::BELONGS_TO, 'Kunjungan', 'kunjungan_id'],
            'obat' => [self::BELONGS_TO, 'Obat', 'obat_id'],
        ];
    }
}
